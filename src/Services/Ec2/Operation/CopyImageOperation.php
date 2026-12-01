<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\CopyImageRequest;
use Aws\Services\Ec2\Output\CopyImageResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Initiates an AMI copy operation. You must specify the source AMI ID and both the source and destination locations.
 * The copy operation must be initiated in the destination Region. CopyImage supports the following source to
 * destination copies: Region to Region Region to Outpost Parent Region to Local Zone Local Zone to parent Region
 * Between Local Zones with the same parent Region (only supported for certain Local Zones) CopyImage does not support
 * the following source to destination copies: Local Zone to non-parent Regions Between Local Zones with different
 * parent Regions Local Zone to Outpost Outpost to Local Zone Outpost to Region Between Outposts Within same Outpost
 * Cross-partition copies (use CreateStoreImageTask instead) Destination specification Region to Region: The destination
 * Region is the Region in which you initiate the copy operation. Region to Outpost: Specify the destination using the
 * DestinationOutpostArn parameter (the ARN of the Outpost) Region to Local Zone, and Local Zone to Local Zone copies:
 * Specify the destination using the DestinationAvailabilityZone parameter (the name of the destination Local Zone) or
 * DestinationAvailabilityZoneId parameter (the ID of the destination Local Zone). Snapshot encryption Region to
 * Outpost: Backing snapshots copied to an Outpost are encrypted by default using the default encryption key for the
 * Region or the key that you specify. Outposts do not support unencrypted snapshots. Region to Local Zone, and Local
 * Zone to Local Zone: Not all Local Zones require encrypted snapshots. In Local Zones that require encrypted snapshots,
 * backing snapshots are automatically encrypted during copy. In Local Zones where encryption is not required, snapshots
 * retain their original encryption state (encrypted or unencrypted) by default. For more information, including the
 * required permissions for copying an AMI, see Copy an Amazon EC2 AMI in the Amazon EC2 User Guide.
 */
final class CopyImageOperation implements OperationInterface
{
    public const NAME = 'CopyImage';
    public const ID = 'com.amazonaws.ec2#CopyImage';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = CopyImageRequest::class;
    public const OUTPUT_CLASS = CopyImageResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'CopyImage';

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
            id: 'com.amazonaws.ec2#CopyImage',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return CopyImageRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return CopyImageResult::schema();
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
        return CopyImageRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return CopyImageResult::fromMembers($members);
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
