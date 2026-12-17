<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

use Aws\Core\Config\ConfigFileException;
use Aws\Core\Config\ConfigFileParser;
use Aws\Fuzz\Harness\Target;

require __DIR__ . '/../../vendor/autoload.php';

// Input: one selector byte (odd for a credentials file, even for a config
// file), then the file text. Bad text must throw ConfigFileException. For
// text the parser accepts:
//   - parsing twice gives the same result,
//   - every property key is lower case and a valid identifier,
//   - writing the single-line profile properties back as a credentials file
//     and parsing that gives the same profiles.
Target::register(
    get_defined_vars(),
    static function (string $input): void {
        if ($input === '') {
            return;
        }

        $configFile = (ord($input[0]) & 1) === 0;
        $text = substr($input, 1);
        $parsed = ConfigFileParser::parse($text, 'fuzz', $configFile);
        if (ConfigFileParser::parse($text, 'fuzz', $configFile) !== $parsed) {
            throw new AssertionError('Parsing is not deterministic.');
        }

        $sections = [
            $parsed['profiles'],
            $parsed['ssoSessions'],
        ];
        foreach ($sections as $section) {
            foreach ($section as $properties) {
                foreach (array_keys($properties) as $key) {
                    $key = (string) $key;
                    if ($key !== strtolower($key)
                        || preg_match('/^[A-Za-z0-9_\-\/.%@:+]+$/', $key) !== 1
                    ) {
                        throw new AssertionError("Invalid property key {$key}.");
                    }
                }
            }
        }

        $rewritten = '';
        $expected = [];
        foreach ($parsed['profiles'] as $name => $properties) {
            $name = (string) $name;
            $simple = [];
            foreach ($properties as $key => $value) {
                if (!str_contains($value, "\n")
                    && !isset($parsed['subProperties'][$name][$key])
                    && trim($value, " \t") === $value
                ) {
                    $simple[(string) $key] = $value;
                }
            }

            if ($simple === []) {
                continue;
            }

            $rewritten .= "[{$name}]\n";
            foreach ($simple as $key => $value) {
                $rewritten .= "{$key}={$value}\n";
            }

            $expected[$name] = $simple;
        }

        $again = ConfigFileParser::parse($rewritten, 'fuzz', false)['profiles'];
        foreach ($expected as $name => $simple) {
            if (($again[$name] ?? null) !== $simple) {
                throw new AssertionError("Profile {$name} did not round trip.");
            }
        }
    },
    [ConfigFileException::class],
    maxLen: 1024
);
