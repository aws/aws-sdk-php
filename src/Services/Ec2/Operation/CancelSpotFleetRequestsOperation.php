<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\CancelSpotFleetRequestsRequest;
use Aws\Services\Ec2\Output\CancelSpotFleetRequestsResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Cancels the specified Spot Fleet requests. After you cancel a Spot Fleet request, the Spot Fleet launches no new
 * instances. You must also specify whether a canceled Spot Fleet request should terminate its instances. If you choose
 * to terminate the instances, the Spot Fleet request enters the cancelled_terminating state. Otherwise, the Spot Fleet
 * request enters the cancelled_running state and the instances continue to run until they are interrupted or you
 * terminate them manually. Terminating an instance is permanent and irreversible. After you terminate an instance, you
 * can no longer connect to it, and it can't be recovered. All attached Amazon EBS volumes that are configured to be
 * deleted on termination are also permanently deleted and can't be recovered. All data stored on instance store volumes
 * is permanently lost. For more information, see How instance termination works. Before you terminate an instance,
 * ensure that you have backed up all data that you need to retain after the termination to persistent storage.
 * Restrictions You can delete up to 100 fleets in a single request. If you exceed the specified number, no fleets are
 * deleted.
 */
final class CancelSpotFleetRequestsOperation implements OperationInterface
{
    public const NAME = 'CancelSpotFleetRequests';
    public const ID = 'com.amazonaws.ec2#CancelSpotFleetRequests';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = CancelSpotFleetRequestsRequest::class;
    public const OUTPUT_CLASS = CancelSpotFleetRequestsResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'CancelSpotFleetRequests';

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
            id: 'com.amazonaws.ec2#CancelSpotFleetRequests',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return CancelSpotFleetRequestsRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return CancelSpotFleetRequestsResponse::schema();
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
        return CancelSpotFleetRequestsRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return CancelSpotFleetRequestsResponse::fromMembers($members);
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
