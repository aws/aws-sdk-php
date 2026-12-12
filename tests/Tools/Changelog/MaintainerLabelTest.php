<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Tools\Changelog;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Aws\Tools\Changelog\MaintainerLabel;

/**
 * Cover the check that a label came from a maintainer.
 */
final class MaintainerLabelTest extends TestCase
{
    /**
     * @param list<array<string, mixed>> $events
     * @param array<string, mixed> $permissions Permission response by user.
     */
    private static function check(array $events, array $permissions): bool
    {
        $get = static function (string $path) use ($events, $permissions): mixed {
            if (\preg_match('#/issues/7/events\?per_page=100&page=(\d+)$#', $path, $m) === 1) {
                return \array_slice($events, ((int) $m[1] - 1) * 100, 100);
            }

            if (\preg_match('#/collaborators/([^/]+)/permission$#', $path, $m) === 1) {
                return $permissions[$m[1]] ?? throw new \RuntimeException('404');
            }

            throw new \RuntimeException("Unexpected {$path}");
        };

        return (new MaintainerLabel($get))->isAppliedByMaintainer('o/r', 7, 'no-changelog');
    }

    /**
     * @return array<string, mixed>
     */
    private static function labeled(string $user, string $label = 'no-changelog'): array
    {
        return ['event' => 'labeled', 'label' => ['name' => $label], 'actor' => ['login' => $user]];
    }

    /**
     * @return iterable<string, array{string, bool}>
     */
    public static function roles(): iterable
    {
        yield 'admin' => ['admin', true];
        yield 'maintain' => ['maintain', true];
        yield 'write' => ['write', true];
        yield 'triage' => ['triage', false];
        yield 'read' => ['read', false];
    }

    #[DataProvider('roles')]
    public function testDependsOnTheActorRole(string $role, bool $expected): void
    {
        $this->assertSame($expected, self::check([self::labeled('amy')], ['amy' => ['role_name' => $role]]));
    }

    public function testFallsBackToThePermissionField(): void
    {
        $this->assertTrue(self::check([self::labeled('amy')], ['amy' => ['permission' => 'write']]));
    }

    public function testUsesTheLatestLabeling(): void
    {
        $events = [self::labeled('amy'), self::labeled('bob')];
        $permissions = ['amy' => ['role_name' => 'admin'], 'bob' => ['role_name' => 'read']];

        $this->assertFalse(self::check($events, $permissions));
    }

    public function testIgnoresOtherLabels(): void
    {
        $this->assertFalse(self::check([self::labeled('amy', 'bug')], ['amy' => ['role_name' => 'admin']]));
    }

    public function testAnUnlabeledLabelHasNoActor(): void
    {
        $events = [self::labeled('amy'), ['event' => 'unlabeled', 'label' => ['name' => 'no-changelog']]];

        $this->assertFalse(self::check($events, ['amy' => ['role_name' => 'admin']]));
    }

    public function testReadsLaterPages(): void
    {
        $events = \array_fill(0, 100, ['event' => 'commented']);
        $events[] = self::labeled('amy');

        $this->assertTrue(self::check($events, ['amy' => ['role_name' => 'write']]));
    }

    public function testFailsClosedWhenARequestFails(): void
    {
        $this->assertFalse(self::check([self::labeled('ghost')], []));
    }
}
