<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\CreateInstanceEventWindowRequest;
use Aws\Services\Ec2\Output\CreateInstanceEventWindowResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Creates an event window in which scheduled events for the associated Amazon EC2 instances can run. You can define
 * either a set of time ranges or a cron expression when creating the event window, but not both. All event window times
 * are in UTC. You can create up to 200 event windows per Amazon Web Services Region. When you create the event window,
 * targets (instance IDs, Dedicated Host IDs, or tags) are not yet associated with it. To ensure that the event window
 * can be used, you must associate one or more targets with it by using the AssociateInstanceEventWindow API. Event
 * windows are applicable only for scheduled events that stop, reboot, or terminate instances. Event windows are not
 * applicable for: Expedited scheduled events and network maintenance events. Unscheduled maintenance such as
 * AutoRecovery and unplanned reboots. For more information, see Define event windows for scheduled events in the Amazon
 * EC2 User Guide.
 */
final class CreateInstanceEventWindowOperation implements OperationInterface
{
    public const NAME = 'CreateInstanceEventWindow';
    public const ID = 'com.amazonaws.ec2#CreateInstanceEventWindow';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = CreateInstanceEventWindowRequest::class;
    public const OUTPUT_CLASS = CreateInstanceEventWindowResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'CreateInstanceEventWindow';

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
            id: 'com.amazonaws.ec2#CreateInstanceEventWindow',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return CreateInstanceEventWindowRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return CreateInstanceEventWindowResult::schema();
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
        return CreateInstanceEventWindowRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return CreateInstanceEventWindowResult::fromMembers($members);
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
