<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Core\Endpoint;

use Aws\Core\Endpoint\Partitions;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Verify region-to-partition resolution against the values in the
 * published `partitions.json`.
 */
final class PartitionsTest extends TestCase
{
    /**
     * @return iterable<string, array{string, array{
     *     name: string,
     *     dnsSuffix: string,
     *     dualStackDnsSuffix: string,
     *     supportsFIPS: bool,
     *     supportsDualStack: bool,
     *     implicitGlobalRegion: string,
     * }}>
     */
    public static function regionProvider(): iterable
    {
        $aws = self::outputs('aws', 'amazonaws.com', 'api.aws', 'us-east-1');
        $eusc = self::outputs('aws-eusc', 'amazonaws.eu', 'api.amazonwebservices.eu', 'eusc-de-east-1');
        $isoE = self::outputs('aws-iso-e', 'cloud.adc-e.uk', 'api.cloud-aws.adc-e.uk', 'eu-isoe-west-1');
        $isoF = self::outputs('aws-iso-f', 'csp.hci.ic.gov', 'api.aws.hci.ic.gov', 'us-isof-south-1');
        $iso = self::outputs('aws-iso', 'c2s.ic.gov', 'api.aws.ic.gov', 'us-iso-east-1');
        $isoB = self::outputs('aws-iso-b', 'sc2s.sgov.gov', 'api.aws.scloud', 'us-isob-east-1');

        yield 'aws region' => ['us-west-2', $aws];
        yield 'unknown region falls back to aws' => ['moon-base-1', $aws];
        yield 'aws-eusc region' => ['eusc-de-east-1', $eusc];
        yield 'aws-eusc region by pattern' => ['eusc-de-west-2', $eusc];
        yield 'aws-iso-e region' => ['eu-isoe-west-1', $isoE];
        yield 'aws-iso-e global region' => ['aws-iso-e-global', $isoE];
        yield 'aws-iso-e region by pattern' => ['eu-isoe-north-2', $isoE];
        yield 'aws-iso-f south region' => ['us-isof-south-1', $isoF];
        yield 'aws-iso-f east region' => ['us-isof-east-1', $isoF];
        yield 'aws-iso-f global region' => ['aws-iso-f-global', $isoF];
        yield 'aws-iso-f region by pattern' => ['us-isof-west-3', $isoF];
        yield 'aws-iso region' => ['us-iso-east-1', $iso];
        yield 'aws-iso-b region' => ['us-isob-east-1', $isoB];
    }

    /**
     * @param array{
     *     name: string,
     *     dnsSuffix: string,
     *     dualStackDnsSuffix: string,
     *     supportsFIPS: bool,
     *     supportsDualStack: bool,
     *     implicitGlobalRegion: string,
     * } $expected
     */
    #[DataProvider('regionProvider')]
    public function testResolveReturnsThePartitionOutputs(string $region, array $expected): void
    {
        self::assertSame($expected, Partitions::resolve($region));
    }

    /**
     * @return array{
     *     name: string,
     *     dnsSuffix: string,
     *     dualStackDnsSuffix: string,
     *     supportsFIPS: bool,
     *     supportsDualStack: bool,
     *     implicitGlobalRegion: string,
     * }
     */
    private static function outputs(
        string $name,
        string $dnsSuffix,
        string $dualStackDnsSuffix,
        string $implicitGlobalRegion
    ): array
    {
        return [
            'name' => $name,
            'dnsSuffix' => $dnsSuffix,
            'dualStackDnsSuffix' => $dualStackDnsSuffix,
            'supportsFIPS' => true,
            'supportsDualStack' => true,
            'implicitGlobalRegion' => $implicitGlobalRegion,
        ];
    }
}
