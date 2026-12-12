<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Tools\Changelog;

use PHPUnit\Framework\TestCase;
use Aws\Tools\Changelog\Entries;
use Aws\Tools\Changelog\Entry;
use Aws\Tools\Changelog\Packages;

/**
 * Cover loading entry files and naming new ones.
 */
final class EntriesTest extends TestCase
{
    private string $directory;

    protected function setUp(): void
    {
        $this->directory = \sys_get_temp_dir() . '/changelog-' . \bin2hex(\random_bytes(4));
        \mkdir($this->directory);
    }

    protected function tearDown(): void
    {
        foreach (\array_diff(\scandir($this->directory) ?: [], ['.', '..']) as $file) {
            \unlink($this->directory . '/' . $file);
        }

        \rmdir($this->directory);
    }

    public function testLoadsValidFilesAndReportsInvalidOnes(): void
    {
        \file_put_contents($this->directory . '/a.json', '{"type":"misc","packages":["core"],"description":"A"}');
        \file_put_contents($this->directory . '/b.json', '{"type":"misc","packages":["nope"],"description":"B"}');
        \file_put_contents($this->directory . '/.gitkeep', '');

        $loaded = Entries::load($this->directory, Packages::fromMap("Core smithy/core x\n"));

        $this->assertSame(['a.json'], \array_keys($loaded['entries']));
        $this->assertSame(['b.json: unknown package "nope"'], $loaded['errors']);
    }

    public function testFileNameComesFromTheBranch(): void
    {
        $this->assertSame('feat-changelog-entries.json', Entries::fileName('feat/changelog-entries'));
        $this->assertSame('change.json', Entries::fileName('///'));
    }

    public function testEncodeWritesReadableJson(): void
    {
        $this->assertSame(
            "{\n    \"type\": \"misc\",\n    \"packages\": [\n        \"core\"\n    ],\n"
                . "    \"description\": \"A/B\"\n}\n",
            Entries::encode('misc', ['core'], 'A/B')
        );
    }

    public function testAMissingDirectoryHasNoEntries(): void
    {
        $loaded = Entries::load($this->directory . '/nextrelease', Packages::fromMap("Core smithy/core x\n"));

        $this->assertSame([], $loaded['entries']);
        $this->assertSame([], $loaded['errors']);
    }

    public function testEncodeReleaseWritesTheEntriesAsAnArray(): void
    {
        $known = ['core', 'http'];
        $entries = [
            Entry::fromJson('{"type":"bugfix","packages":["core"],"description":"A/B"}', $known),
            Entry::fromJson('{"type":"misc","packages":["*"],"description":"C"}', $known)
        ];
        $json = Entries::encodeRelease($entries);

        $this->assertStringStartsWith("[\n    {\n        \"type\": \"bugfix\",\n", $json);
        $this->assertStringEndsWith("}\n]\n", $json);
        $this->assertSame(
            [
                ['type' => 'bugfix', 'packages' => ['core'], 'description' => 'A/B'],
                ['type' => 'misc', 'packages' => ['*'], 'description' => 'C']
            ],
            \json_decode($json, true)
        );
    }
}
