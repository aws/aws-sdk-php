<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\EnableSnapshotBlockPublicAccessRequest;
use Aws\Services\Ec2\Output\EnableSnapshotBlockPublicAccessResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Enables or modifies the block public access for snapshots setting at the account level for the specified Amazon Web
 * Services Region. After you enable block public access for snapshots in a Region, users can no longer request public
 * sharing for snapshots in that Region. Snapshots that are already publicly shared are either treated as private or
 * they remain publicly shared, depending on the State that you specify. Enabling block public access for snapshots in
 * block all sharing mode does not change the permissions for snapshots that are already publicly shared. Instead, it
 * prevents these snapshots from be publicly visible and publicly accessible. Therefore, the attributes for these
 * snapshots still indicate that they are publicly shared, even though they are not publicly available. If you later
 * disable block public access or change the mode to block new sharing, these snapshots will become publicly available
 * again. For more information, see Block public access for snapshots in the Amazon EBS User Guide.
 */
final class EnableSnapshotBlockPublicAccessOperation implements OperationInterface
{
    public const NAME = 'EnableSnapshotBlockPublicAccess';
    public const ID = 'com.amazonaws.ec2#EnableSnapshotBlockPublicAccess';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = EnableSnapshotBlockPublicAccessRequest::class;
    public const OUTPUT_CLASS = EnableSnapshotBlockPublicAccessResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'EnableSnapshotBlockPublicAccess';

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
            id: 'com.amazonaws.ec2#EnableSnapshotBlockPublicAccess',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return EnableSnapshotBlockPublicAccessRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return EnableSnapshotBlockPublicAccessResult::schema();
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
        return EnableSnapshotBlockPublicAccessRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return EnableSnapshotBlockPublicAccessResult::fromMembers($members);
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
