<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Tools\Changelog;

use PHPUnit\Framework\TestCase;
use Aws\Tools\Changelog\Packages;

/**
 * Cover reading the split map.
 */
final class PackagesTest extends TestCase
{
    private const MAP = "# comment\n\nCore smithy/core smithy-php-core\nProtocolAws smithy/protocol-aws smithy-php-protocol-aws\n";

    public function testNamesDropTheVendor(): void
    {
        $this->assertSame(['core', 'protocol-aws'], Packages::fromMap(self::MAP)->names());
    }

    public function testDirectoryIsUnderSrc(): void
    {
        $this->assertSame('src/ProtocolAws', Packages::fromMap(self::MAP)->directory('protocol-aws'));
    }

    public function testUnknownPackageHasNoDirectory(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        Packages::fromMap(self::MAP)->directory('nope');
    }

    public function testRejectsARowWithoutAComposerName(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        Packages::fromMap("Core core\n");
    }
}
