<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\CreateSnapshotRequest;
use Aws\Services\Ec2\Output\Snapshot;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Creates a snapshot of an EBS volume and stores it in Amazon S3. You can use snapshots for backups, to make copies of
 * EBS volumes, and to save data before shutting down an instance. The location of the source EBS volume determines
 * where you can create the snapshot. If the source volume is in a Region, you must create the snapshot in the same
 * Region as the volume. If the source volume is in a Local Zone, you can create the snapshot in the same Local Zone or
 * in its parent Amazon Web Services Region. If the source volume is on an Outpost, you can create the snapshot on the
 * same Outpost or in its parent Amazon Web Services Region. When a snapshot is created, any Amazon Web Services
 * Marketplace product codes that are associated with the source volume are propagated to the snapshot. You can take a
 * snapshot of an attached volume that is in use. However, snapshots only capture data that has been written to your
 * Amazon EBS volume at the time the snapshot command is issued; this might exclude any data that has been cached by any
 * applications or the operating system. If you can pause any file systems on the volume long enough to take a snapshot,
 * your snapshot should be complete. However, if you cannot pause all file writes to the volume, you should unmount the
 * volume from within the instance, issue the snapshot command, and then remount the volume to ensure a consistent and
 * complete snapshot. You may remount and use your volume while the snapshot status is pending. When you create a
 * snapshot for an EBS volume that serves as a root device, we recommend that you stop the instance before taking the
 * snapshot. Snapshots that are taken from encrypted volumes are automatically encrypted. Volumes that are created from
 * encrypted snapshots are also automatically encrypted. Your encrypted volumes and any associated snapshots always
 * remain protected. For more information, see Amazon EBS encryption in the Amazon EBS User Guide.
 */
final class CreateSnapshotOperation implements OperationInterface
{
    public const NAME = 'CreateSnapshot';
    public const ID = 'com.amazonaws.ec2#CreateSnapshot';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = CreateSnapshotRequest::class;
    public const OUTPUT_CLASS = Snapshot::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'CreateSnapshot';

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
            id: 'com.amazonaws.ec2#CreateSnapshot',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return CreateSnapshotRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return Snapshot::schema();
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
        return CreateSnapshotRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return Snapshot::fromMembers($members);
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
