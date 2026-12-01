<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\DescribeVolumeStatusRequest;
use Aws\Services\Ec2\Output\DescribeVolumeStatusResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Describes the status of the specified volumes. Volume status provides the result of the checks performed on your
 * volumes to determine events that can impair the performance of your volumes. The performance of a volume can be
 * affected if an issue occurs on the volume's underlying host. If the volume's underlying host experiences a power
 * outage or system issue, after the system is restored, there could be data inconsistencies on the volume. Volume
 * events notify you if this occurs. Volume actions notify you if any action needs to be taken in response to the event.
 * The DescribeVolumeStatus operation provides the following information about the specified volumes: Status: Reflects
 * the current status of the volume. The possible values are ok, impaired , warning, or insufficient-data. If all checks
 * pass, the overall status of the volume is ok. If the check fails, the overall status is impaired. If the status is
 * insufficient-data, then the checks might still be taking place on your volume at the time. We recommend that you
 * retry the request. For more information about volume status, see Monitor the status of your volumes in the Amazon EBS
 * User Guide. Events: Reflect the cause of a volume status and might require you to take action. For example, if your
 * volume returns an impaired status, then the volume event might be potential-data-inconsistency. This means that your
 * volume has been affected by an issue with the underlying host, has all I/O operations disabled, and might have
 * inconsistent data. Actions: Reflect the actions you might have to take in response to an event. For example, if the
 * status of the volume is impaired and the volume event shows potential-data-inconsistency, then the action shows
 * enable-volume-io. This means that you may want to enable the I/O operations for the volume and then check the volume
 * for data consistency. For more information, see Work with an impaired EBS volume. Volume status is based on the
 * volume status checks, and does not reflect the volume state. Therefore, volume status does not indicate volumes in
 * the error state (for example, when a volume is incapable of accepting I/O.) The order of the elements in the
 * response, including those within nested structures, might vary. Applications should not assume the elements appear in
 * a particular order.
 */
final class DescribeVolumeStatusOperation implements OperationInterface
{
    public const NAME = 'DescribeVolumeStatus';
    public const ID = 'com.amazonaws.ec2#DescribeVolumeStatus';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = DescribeVolumeStatusRequest::class;
    public const OUTPUT_CLASS = DescribeVolumeStatusResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'DescribeVolumeStatus';

    private static ?self $INSTANCE = null;
    private static ?Schema $SCHEMA = null;

    public static function instance(): self
    {
        return self::$INSTANCE ??= new self();
    }

    private function __construct() {}

    public function getName(): string
    {
        return self::NAME;
    }

    public function getId(): string
    {
        return self::ID;
    }

    public function getServiceId(): string
    {
        return self::SERVICE_ID;
    }

    public function getServiceExceptionClass(): string
    {
        return Ec2Exception::class;
    }

    public function getRuntimeIdentity(): string
    {
        return self::class;
    }

    public function getEffectiveAuthSchemes(): array
    {
        return self::AUTH_SCHEMES;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        return self::$SCHEMA ??= new Schema(
            id: 'com.amazonaws.ec2#DescribeVolumeStatus',
            type: ShapeType::Operation,
            traits: [
                Schema::T_PAGINATED => [
                    'inputToken' => 'NextToken',
                    'outputToken' => 'NextToken',
                    'items' => 'VolumeStatuses',
                    'pageSize' => 'MaxResults'
                ]
            ]
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return DescribeVolumeStatusRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return DescribeVolumeStatusResult::schema();
    }

    public function getOutputSchema(): Schema
    {
        return self::outputSchema();
    }

    /**
     * @return list<Schema> Modeled error schemas.
     */
    public function getErrorSchemas(): array
    {
        return [];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return DescribeVolumeStatusRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return DescribeVolumeStatusResult::fromMembers($members);
    }

    public function getRequestTarget(): string
    {
        return self::TARGET;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return null;
    }

    public function getInputStreamMember(): ?Schema
    {
        return null;
    }

    public function getOutputStreamMember(): ?Schema
    {
        return null;
    }
}
