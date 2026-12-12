<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Tools\Changelog;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Aws\Tools\Changelog\Entry;

/**
 * Cover the validation of changelog entry files.
 */
final class EntryTest extends TestCase
{
    private const KNOWN = ['core', 'http'];

    public function testReadsAValidEntry(): void
    {
        $entry = Entry::fromJson(
            '{"type":"bugfix","packages":["core","http"],"description":" Fix it. "}',
            self::KNOWN
        );

        $this->assertSame('bugfix', $entry->type);
        $this->assertSame(['core', 'http'], $entry->packages);
        $this->assertSame('Fix it.', $entry->description);
    }

    public function testAcceptsEveryType(): void
    {
        foreach (\array_keys(Entry::TYPES) as $type) {
            $entry = Entry::fromJson(
                \json_encode(['type' => $type, 'packages' => ['core'], 'description' => 'x'], \JSON_THROW_ON_ERROR),
                self::KNOWN
            );

            $this->assertSame($type, $entry->type);
        }
    }

    public function testAffectsNamedPackagesOnly(): void
    {
        $entry = Entry::fromJson('{"type":"misc","packages":["core"],"description":"x"}', self::KNOWN);

        $this->assertTrue($entry->affects('core'));
        $this->assertFalse($entry->affects('http'));
    }

    public function testAllPackagesAffectsEveryPackage(): void
    {
        $entry = Entry::fromJson('{"type":"misc","packages":["*"],"description":"x"}', self::KNOWN);

        $this->assertTrue($entry->affects('http'));
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function invalidEntries(): iterable
    {
        yield 'not json' => ['{', 'invalid JSON'];
        yield 'a list' => ['[{"type":"misc"}]', 'must be a JSON object'];
        yield 'unknown type' => ['{"type":"documentation","packages":["core"],"description":"x"}', 'type must be one of'];
        yield 'missing type' => ['{"packages":["core"],"description":"x"}', 'type must be one of'];
        yield 'no packages' => ['{"type":"misc","packages":[],"description":"x"}', 'packages must be a non-empty list'];
        yield 'unknown package' => ['{"type":"misc","packages":["nope"],"description":"x"}', 'unknown package "nope"'];
        yield 'package not a string' => ['{"type":"misc","packages":[1],"description":"x"}', 'unknown package 1'];
        yield 'blank description' => ['{"type":"misc","packages":["core"],"description":"  "}', 'description must be'];
    }

    #[DataProvider('invalidEntries')]
    public function testRejectsInvalidEntries(string $json, string $message): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage($message);

        Entry::fromJson($json, self::KNOWN);
    }

    public function testReportsEveryProblem(): void
    {
        try {
            Entry::fromJson('{"type":"x","packages":["nope"],"description":""}', self::KNOWN);
            $this->fail('Expected an exception.');
        } catch (\InvalidArgumentException $exception) {
            $this->assertSame(
                'type must be one of breaking, feature, enhancement, api-change, bugfix, docs, misc;'
                    . ' unknown package "nope"; description must be a non-empty string',
                $exception->getMessage()
            );
        }
    }
}
