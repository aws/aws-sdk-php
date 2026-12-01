<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\CopySnapshotRequest;
use Aws\Services\Ec2\Output\CopySnapshotResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Creates an exact copy of an Amazon EBS snapshot. The location of the source snapshot determines whether you can copy
 * it or not, and the allowed destinations for the snapshot copy. If the source snapshot is in a Region, you can copy it
 * within that Region, to another Region, to an Outpost associated with that Region, or to a Local Zone in that Region.
 * If the source snapshot is in a Local Zone, you can copy it within that Local Zone, to another Local Zone in the same
 * zone group, or to the parent Region of the Local Zone. If the source snapshot is on an Outpost, you can't copy it.
 * When copying snapshots to a Region, the encryption outcome for the snapshot copy depends on the Amazon EBS encryption
 * by default setting for the destination Region, the encryption status of the source snapshot, and the encryption
 * parameters you specify in the request. For more information, see Encryption and snapshot copying. Snapshots copied to
 * an Outpost must be encrypted. Unencrypted snapshots are not supported on Outposts. For more information, Amazon EBS
 * local snapshots on Outposts. Snapshots copies have an arbitrary source volume ID. Do not use this volume ID for any
 * purpose. For more information, see Copy an Amazon EBS snapshot in the Amazon EBS User Guide.
 */
final class CopySnapshotOperation implements OperationInterface
{
    public const NAME = 'CopySnapshot';
    public const ID = 'com.amazonaws.ec2#CopySnapshot';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = CopySnapshotRequest::class;
    public const OUTPUT_CLASS = CopySnapshotResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'CopySnapshot';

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
            id: 'com.amazonaws.ec2#CopySnapshot',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return CopySnapshotRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return CopySnapshotResult::schema();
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
        return CopySnapshotRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return CopySnapshotResult::fromMembers($members);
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
