<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Fuzz\Harness;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Aws\Fuzz\Harness\Target;

/**
 * Cover target registration and replay, and replay every committed target
 * against its seed corpus and crash fixtures.
 */
final class TargetTest extends TestCase
{
    private const SAMPLE = __DIR__ . '/Fixtures/sample-target.php';

    public function testRegisterRejectsAScopeWithoutConfig(): void
    {
        $this->expectException(\LogicException::class);

        Target::register([], static function (string $input): void {}, []);
    }

    public function testLoadReadsTargetSettings(): void
    {
        $config = Target::load(self::SAMPLE);

        self::assertSame(64, $config->maxLen);
        self::assertSame([\RuntimeException::class], $config->allowedExceptions);
    }

    public function testReplayPassesCleanAndDocumentedFailures(): void
    {
        $config = Target::load(self::SAMPLE);

        self::assertNull(Target::replay($config, ''));
        self::assertNull(Target::replay($config, 'allowed'));
    }

    public function testReplayReturnsUndocumentedFailures(): void
    {
        $config = Target::load(self::SAMPLE);

        self::assertInstanceOf(
            \LogicException::class,
            Target::replay($config, 'bad')
        );
    }

    public function testReplayTurnsWarningsIntoErrors(): void
    {
        $config = Target::load(self::SAMPLE);

        self::assertInstanceOf(\Error::class, Target::replay($config, 'warn'));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function targetProvider(): iterable
    {
        foreach (glob(__DIR__ . '/../../../fuzz/targets/*.php') ?: [] as $file) {
            yield basename($file, '.php') => [$file];
        }
    }

    #[DataProvider('targetProvider')]
    public function testCommittedInputsPassEveryTarget(string $file): void
    {
        $name = basename($file, '.php');
        $inputs = array_merge(
            glob(__DIR__ . "/../../../fuzz/corpus/{$name}/*") ?: [],
            glob(__DIR__ . "/../../../fuzz/crashes/{$name}/*") ?: []
        );
        self::assertNotSame([], $inputs, "No inputs committed for {$name}.");

        $config = Target::load($file);
        foreach ($inputs as $input) {
            $failure = Target::replay($config, (string) file_get_contents($input));
            self::assertNull(
                $failure,
                basename($input) . ': ' . ($failure?->getMessage() ?? '')
            );
        }
    }
}
