<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\FailoverVolumesRequest;
use Aws\Services\Ec2\Output\FailoverVolumesResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Initiates a failover for a single Multi-Availability Zone (Multi-AZ) EBS volume, or fails over all Multi-AZ volumes
 * that are attached to an instance and have their active replica in the instance's Availability Zone. During a
 * failover, EBS promotes the standby replica to the active replica. After the failover, the volume's active and standby
 * Availability Zones are swapped. Specify either a VolumeId or an InstanceId: VolumeId: Fails over the specified
 * volume. InstanceId: Fails over all Multi-AZ volumes that are attached to the instance and have their active replica
 * in the instance's Availability Zone. The following attached volumes are not failed over: Volumes that are not
 * Multi-AZ volumes. Multi-AZ volumes whose standby replica is in the instance's Availability Zone. When you specify
 * InstanceId, all of the volumes fail over together, and the failover is crash-consistent across all of the volumes.
 * The failover is atomic: either all of the volumes fail over, or none of them do.
 */
final class FailoverVolumesOperation implements OperationInterface
{
    public const NAME = 'FailoverVolumes';
    public const ID = 'com.amazonaws.ec2#FailoverVolumes';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = FailoverVolumesRequest::class;
    public const OUTPUT_CLASS = FailoverVolumesResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'FailoverVolumes';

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
            id: 'com.amazonaws.ec2#FailoverVolumes',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return FailoverVolumesRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return FailoverVolumesResult::schema();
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
        return FailoverVolumesRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return FailoverVolumesResult::fromMembers($members);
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
