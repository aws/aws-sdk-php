<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Tools\Changelog;

use PHPUnit\Framework\TestCase;
use Aws\Tests\Tools\Changelog\Utils\FakeGitHub;
use Aws\Tools\Changelog\PullRequestLabels;

/**
 * Cover the lookup of the labels a pull request has now.
 */
final class PullRequestLabelsTest extends TestCase
{
    private const FIRST = '/repos/o/r/issues/7/labels?per_page=100&page=1';
    private const SECOND = '/repos/o/r/issues/7/labels?per_page=100&page=2';

    private static function has(FakeGitHub $github): bool
    {
        return (new PullRequestLabels($github(...)))->has('o/r', 7, 'no-changelog');
    }

    public function testFindsThePresentLabel(): void
    {
        $github = new FakeGitHub([self::FIRST => [['name' => 'bug'], ['name' => 'no-changelog']]]);

        $this->assertTrue(self::has($github));
        $this->assertSame([self::FIRST], $github->requests);
    }

    public function testAbsentLabelIsFalse(): void
    {
        $this->assertFalse(self::has(new FakeGitHub([self::FIRST => [['name' => 'bug']]])));
    }

    public function testReadsLaterPages(): void
    {
        $page = \array_fill(0, 100, ['name' => 'bug']);

        $this->assertTrue(self::has(new FakeGitHub([self::FIRST => $page, self::SECOND => [['name' => 'no-changelog']]])));
    }

    public function testFailedRequestIsFalse(): void
    {
        $this->assertFalse(self::has(new FakeGitHub([self::FIRST => new \RuntimeException('500')])));
    }

    public function testMalformedResponseIsFalse(): void
    {
        $this->assertFalse(self::has(new FakeGitHub([self::FIRST => 'nope'])));
    }
}
