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
        $this->remove($this->directory);
    }

    private function remove(string $path): void
    {
        if (\is_dir($path) && !\is_link($path)) {
            foreach (\array_diff(\scandir($path) ?: [], ['.', '..']) as $name) {
                $this->remove($path . '/' . $name);
            }

            \rmdir($path);
        } else {
            \unlink($path);
        }
    }

    private function git(string ...$arguments): void
    {
        \exec(
            'git -C ' . \escapeshellarg($this->directory) . ' '
                . \implode(' ', \array_map('escapeshellarg', $arguments)) . ' 2>&1',
            $output,
            $status
        );
        $this->assertSame(0, $status, \implode("\n", $output));
    }

    public function testLoadsValidFilesAndReportsInvalidOnes(): void
    {
        \file_put_contents($this->directory . '/a.json', '{"type":"misc","packages":["core"],"description":"A"}');
        \file_put_contents($this->directory . '/b.json', '{"type":"misc","packages":["nope"],"description":"B"}');

        $loaded = Entries::load($this->directory, Packages::fromMap("Core smithy/core x\n"));

        $this->assertSame(['a.json'], \array_keys($loaded['entries']));
        $this->assertSame(['b.json: unknown package "nope"'], $loaded['errors']);
    }

    public function testRejectsFilesThatAreNotJsonEntries(): void
    {
        \file_put_contents($this->directory . '/x.txt', 'notes');
        \file_put_contents($this->directory . '/.gitkeep', '');

        $loaded = Entries::load($this->directory, Packages::fromMap("Core smithy/core x\n"));

        $this->assertSame([], $loaded['entries']);
        $this->assertSame(
            [
                '.changes/nextrelease/.gitkeep: only .json entry files are allowed',
                '.changes/nextrelease/x.txt: only .json entry files are allowed'
            ],
            $loaded['errors']
        );
    }

    public function testRejectsSubdirectories(): void
    {
        \mkdir($this->directory . '/nested.json');
        \mkdir($this->directory . '/sub');
        \file_put_contents($this->directory . '/sub/a.json', '{"type":"misc","packages":["core"],"description":"A"}');

        $loaded = Entries::load($this->directory, Packages::fromMap("Core smithy/core x\n"));

        $this->assertSame([], $loaded['entries']);
        $this->assertSame(
            [
                '.changes/nextrelease/nested.json: subdirectories are not allowed',
                '.changes/nextrelease/sub: subdirectories are not allowed'
            ],
            $loaded['errors']
        );

        \unlink($this->directory . '/sub/a.json');
        \rmdir($this->directory . '/sub');
        \rmdir($this->directory . '/nested.json');
    }

    public function testRejectsAnEmptyJsonFile(): void
    {
        \file_put_contents($this->directory . '/empty.json', '');

        $loaded = Entries::load($this->directory, Packages::fromMap("Core smithy/core x\n"));

        $this->assertSame([], $loaded['entries']);
        $this->assertCount(1, $loaded['errors']);
        $this->assertStringStartsWith('empty.json: invalid JSON', $loaded['errors'][0]);
    }

    public function testListsOnlyTheEntryFilesABranchAdds(): void
    {
        $entry = '{"type":"misc","packages":["core"],"description":"A"}';
        $nextrelease = $this->directory . '/.changes/nextrelease';
        \mkdir($nextrelease, 0777, true);
        \file_put_contents($nextrelease . '/old.json', $entry);
        $this->git('init', '-q', '-b', 'main');
        $this->git('add', '-A');
        $this->git('-c', 'commit.gpgsign=false', '-c', 'user.name=t', '-c', 'user.email=t@example.com', 'commit', '-q', '-m', 'base');
        $this->git('checkout', '-q', '-b', 'topic');

        \file_put_contents($nextrelease . '/old.json', \str_replace('"A"', '"B"', $entry));
        $this->git('-c', 'commit.gpgsign=false', '-c', 'user.name=t', '-c', 'user.email=t@example.com', 'commit', '-q', '-am', 'modify');
        $this->assertSame([], Entries::added($this->directory, 'main'));

        \file_put_contents($nextrelease . '/new.json', $entry);
        $this->git('add', '-A');
        $this->git('-c', 'commit.gpgsign=false', '-c', 'user.name=t', '-c', 'user.email=t@example.com', 'commit', '-q', '-m', 'add');
        $this->assertSame(['.changes/nextrelease/new.json'], Entries::added($this->directory, 'main'));
    }

    public function testAddedIsNullWhenGitCannotListFiles(): void
    {
        $this->assertNull(Entries::added($this->directory, 'no-such-ref'));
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
