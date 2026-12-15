<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Fuzz\Harness;

use PhpFuzzer\Config;

/**
 * Registers a fuzz target with php-fuzzer and replays inputs through it.
 *
 * A target file calls {@see self::register()} with `get_defined_vars()`.
 * php-fuzzer provides the `$config` variable in the scope that includes the
 * target file.
 */
final class Target
{
    private function __construct() {}

    /**
     * Register the target closure with the fuzzer.
     *
     * An input fails when the closure throws anything outside `$allowed`,
     * raises a PHP warning or notice, or runs past the fuzzer timeout.
     *
     * @param array<string, mixed> $scope Variables of the including scope.
     * @param \Closure(string): void $run Runs one input through the code.
     * @param list<class-string<\Throwable>> $allowed Exception types that
     *     the code under test documents for bad input.
     * @param int $maxLen Longest input the fuzzer generates, in bytes.
     */
    public static function register(
        array $scope,
        \Closure $run,
        array $allowed,
        int $maxLen = 4096
    ): void
    {
        $config = $scope['config'] ?? null;
        if (!$config instanceof Config) {
            throw new \LogicException(
                'A fuzz target file must be included by php-fuzzer.'
            );
        }

        $config->setTarget($run);
        $config->setAllowedExceptions($allowed);
        $config->setMaxLen($maxLen);
    }

    /**
     * Load a target file and return its configuration.
     */
    public static function load(string $file): Config
    {
        $config = new Config();
        (static function (Config $config) use ($file): void {
            require $file;
        })($config);

        return $config;
    }

    /**
     * Run one input through a loaded target.
     *
     * PHP warnings and notices become `\Error`, as they do under php-fuzzer.
     *
     * @return \Throwable|null The failure, or null when the input passes.
     */
    public static function replay(Config $config, string $input): ?\Throwable
    {
        $reporting = error_reporting(E_ALL);
        set_error_handler(
            static function (
                int $level,
                string $message,
                string $file,
                int $line
            ): bool {
                if ((error_reporting() & $level) === 0) {
                    return true;
                }

                throw new \Error("[{$level}] {$message} in {$file}:{$line}");
            }
        );

        try {
            ($config->target)($input);
        } catch (\Throwable $e) {
            foreach ($config->allowedExceptions as $allowed) {
                if ($e instanceof $allowed) {
                    return null;
                }
            }

            return $e;
        } finally {
            restore_error_handler();
            error_reporting($reporting);
        }

        return null;
    }
}
