<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\ModifyTransitGatewayNetworkFunctionAttachmentRequest;
use Aws\Services\Ec2\Output\ModifyTransitGatewayNetworkFunctionAttachmentResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Adds Availability Zones to or removes Availability Zones from the specified network function attachment. The
 * attachment must be in the available state. You must specify at least one Availability Zone to add or remove, and the
 * attachment must keep at least one Availability Zone. Adding an Availability Zone provisions a new Gateway Load
 * Balancer endpoint in that Availability Zone. If the endpoint service doesn't automatically accept connection
 * requests, the endpoint service owner must accept the endpoint connection for each Availability Zone that you add.
 */
final class ModifyTransitGatewayNetworkFunctionAttachmentOperation implements OperationInterface
{
    public const NAME = 'ModifyTransitGatewayNetworkFunctionAttachment';
    public const ID = 'com.amazonaws.ec2#ModifyTransitGatewayNetworkFunctionAttachment';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = ModifyTransitGatewayNetworkFunctionAttachmentRequest::class;
    public const OUTPUT_CLASS = ModifyTransitGatewayNetworkFunctionAttachmentResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'ModifyTransitGatewayNetworkFunctionAttachment';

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
            id: 'com.amazonaws.ec2#ModifyTransitGatewayNetworkFunctionAttachment',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return ModifyTransitGatewayNetworkFunctionAttachmentRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return ModifyTransitGatewayNetworkFunctionAttachmentResult::schema();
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
        return ModifyTransitGatewayNetworkFunctionAttachmentRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return ModifyTransitGatewayNetworkFunctionAttachmentResult::fromMembers($members);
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
