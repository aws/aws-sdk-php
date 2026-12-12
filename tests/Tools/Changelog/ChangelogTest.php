<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Tools\Changelog;

use PHPUnit\Framework\TestCase;
use Aws\Tools\Changelog\Changelog;
use Aws\Tools\Changelog\Entry;

/**
 * Cover rendering release sections and prepending them.
 */
final class ChangelogTest extends TestCase
{
    /**
     * @return list<Entry>
     */
    private static function entries(): array
    {
        $known = ['core', 'http'];

        return [
            Entry::fromJson('{"type":"bugfix","packages":["http"],"description":"Fix H."}', $known),
            Entry::fromJson('{"type":"breaking","packages":["core","http"],"description":"Drop X."}', $known),
            Entry::fromJson('{"type":"misc","packages":["*"],"description":"Tidy."}', $known)
        ];
    }

    public function testRootSectionGroupsByTypeAndLabelsPackages(): void
    {
        $this->assertSame(
            "## 0.1.0-RC.9 - 2026-12-12\n"
                . "\n### Breaking changes\n\n- **core, http**: Drop X.\n"
                . "\n### Bug fixes\n\n- **http**: Fix H.\n"
                . "\n### Miscellaneous\n\n- **all packages**: Tidy.\n",
            Changelog::section('0.1.0-RC.9', '2026-12-12', self::entries())
        );
    }

    public function testPackageSectionKeepsOnlyItsEntries(): void
    {
        $this->assertSame(
            "## 1.0.0 - 2026-12-12\n"
                . "\n### Breaking changes\n\n- Drop X.\n"
                . "\n### Miscellaneous\n\n- Tidy.\n",
            Changelog::section('1.0.0', '2026-12-12', self::entries(), 'core')
        );
    }

    public function testPrependCreatesTheTitle(): void
    {
        $this->assertSame("# Changelog\n\n## 1.0.0 - d\n", Changelog::prepend('', "## 1.0.0 - d\n"));
    }

    public function testPrependPutsTheNewSectionFirst(): void
    {
        $first = Changelog::prepend('', "## 1.0.0 - d\n\n### Features\n\n- A\n");
        $second = Changelog::prepend($first, "## 1.1.0 - e\n");

        $this->assertSame(
            "# Changelog\n\n## 1.1.0 - e\n\n## 1.0.0 - d\n\n### Features\n\n- A\n",
            $second
        );
    }

    public function testFindsAnExistingVersion(): void
    {
        $text = "# Changelog\n\n## 0.1.0-RC.9 - d\n";

        $this->assertTrue(Changelog::hasVersion($text, '0.1.0-RC.9'));
        $this->assertFalse(Changelog::hasVersion($text, '0.1.0-RC.1'));
    }
}
