<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\LockSnapshotRequest;
use Aws\Services\Ec2\Output\LockSnapshotResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Locks an Amazon EBS snapshot in either governance or compliance mode to protect it against accidental or malicious
 * deletions for a specific duration. A locked snapshot can't be deleted. You can also use this action to modify the
 * lock settings for a snapshot that is already locked. The allowed modifications depend on the lock mode and lock
 * state: If the snapshot is locked in governance mode, you can modify the lock mode and the lock duration or lock
 * expiration date. If the snapshot is locked in compliance mode and it is in the cooling-off period, you can modify the
 * lock mode and the lock duration or lock expiration date. If the snapshot is locked in compliance mode and the
 * cooling-off period has lapsed, you can only increase the lock duration or extend the lock expiration date.
 */
final class LockSnapshotOperation implements OperationInterface
{
    public const NAME = 'LockSnapshot';
    public const ID = 'com.amazonaws.ec2#LockSnapshot';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = LockSnapshotRequest::class;
    public const OUTPUT_CLASS = LockSnapshotResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'LockSnapshot';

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
            id: 'com.amazonaws.ec2#LockSnapshot',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return LockSnapshotRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return LockSnapshotResult::schema();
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
        return LockSnapshotRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return LockSnapshotResult::fromMembers($members);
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
