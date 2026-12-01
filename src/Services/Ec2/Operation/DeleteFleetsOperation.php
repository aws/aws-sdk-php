<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\DeleteFleetsRequest;
use Aws\Services\Ec2\Output\DeleteFleetsResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Deletes the specified EC2 Fleet request. After you delete an EC2 Fleet request, it launches no new instances. You
 * must also specify whether a deleted EC2 Fleet request should terminate its instances. If you choose to terminate the
 * instances, the EC2 Fleet request enters the deleted_terminating state. Otherwise, it enters the deleted_running
 * state, and the instances continue to run until they are interrupted or you terminate them manually. A deleted instant
 * fleet with running instances is not supported. When you delete an instant fleet, Amazon EC2 automatically terminates
 * all its instances. For fleets with more than 1000 instances, the deletion request might fail. If your fleet has more
 * than 1000 instances, first terminate most of the instances manually, leaving 1000 or fewer. Then delete the fleet,
 * and the remaining instances will be terminated automatically. Terminating an instance is permanent and irreversible.
 * After you terminate an instance, you can no longer connect to it, and it can't be recovered. All attached Amazon EBS
 * volumes that are configured to be deleted on termination are also permanently deleted and can't be recovered. All
 * data stored on instance store volumes is permanently lost. For more information, see How instance termination works.
 * Before you terminate an instance, ensure that you have backed up all data that you need to retain after the
 * termination to persistent storage. Restrictions You can delete up to 25 fleets of type instant in a single request.
 * You can delete up to 100 fleets of type maintain or request in a single request. You can delete up to 125 fleets in a
 * single request, provided you do not exceed the quota for each fleet type, as specified above. If you exceed the
 * specified number of fleets to delete, no fleets are deleted. For more information, see Delete an EC2 Fleet request
 * and the instances in the fleet in the Amazon EC2 User Guide.
 */
final class DeleteFleetsOperation implements OperationInterface
{
    public const NAME = 'DeleteFleets';
    public const ID = 'com.amazonaws.ec2#DeleteFleets';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = DeleteFleetsRequest::class;
    public const OUTPUT_CLASS = DeleteFleetsResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'DeleteFleets';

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
            id: 'com.amazonaws.ec2#DeleteFleets',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return DeleteFleetsRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return DeleteFleetsResult::schema();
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
        return DeleteFleetsRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return DeleteFleetsResult::fromMembers($members);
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
