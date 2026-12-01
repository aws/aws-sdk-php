<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\ModifyTransitGatewayPeeringAttachmentRequest;
use Aws\Services\Ec2\Output\ModifyTransitGatewayPeeringAttachmentResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Modifies the options for a transit gateway peering attachment. The peering attachment must be in the available state.
 * You can allow multipath resilience for your side of an inter-Region transit gateway peering attachment between
 * supported Regions. Multipath resilience isn't supported for transit gateway peering attachments in the same Region.
 * It takes effect only when both the requester and the accepter allow it. To modify the requester side, send the
 * request in the Region of the requester transit gateway. To modify the accepter side, send the request in the Region
 * of the accepter transit gateway. To check whether multipath resilience is in effect, use
 * DescribeTransitGatewayPeeringAttachments and check multipathResilienceStatus.
 */
final class ModifyTransitGatewayPeeringAttachmentOperation implements OperationInterface
{
    public const NAME = 'ModifyTransitGatewayPeeringAttachment';
    public const ID = 'com.amazonaws.ec2#ModifyTransitGatewayPeeringAttachment';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = ModifyTransitGatewayPeeringAttachmentRequest::class;
    public const OUTPUT_CLASS = ModifyTransitGatewayPeeringAttachmentResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'ModifyTransitGatewayPeeringAttachment';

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
            id: 'com.amazonaws.ec2#ModifyTransitGatewayPeeringAttachment',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return ModifyTransitGatewayPeeringAttachmentRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return ModifyTransitGatewayPeeringAttachmentResult::schema();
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
        return ModifyTransitGatewayPeeringAttachmentRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return ModifyTransitGatewayPeeringAttachmentResult::fromMembers($members);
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
