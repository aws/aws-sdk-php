<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\UnassignPrivateNatGatewayAddressRequest;
use Aws\Services\Ec2\Output\UnassignPrivateNatGatewayAddressResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Unassigns secondary private IPv4 addresses from a private NAT gateway. You cannot unassign your primary private IP.
 * For more information, see Edit secondary IP address associations in the Amazon VPC User Guide. While unassigning is
 * in progress, you cannot assign/unassign additional IP addresses while the connections are being drained. You are,
 * however, allowed to delete the NAT gateway. A private IP address will only be released at the end of
 * MaxDrainDurationSeconds. The private IP addresses stay associated and support the existing connections, but do not
 * support any new connections (new connections are distributed across the remaining assigned private IP address). After
 * the existing connections drain out, the private IP addresses are released.
 */
final class UnassignPrivateNatGatewayAddressOperation implements OperationInterface
{
    public const NAME = 'UnassignPrivateNatGatewayAddress';
    public const ID = 'com.amazonaws.ec2#UnassignPrivateNatGatewayAddress';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = UnassignPrivateNatGatewayAddressRequest::class;
    public const OUTPUT_CLASS = UnassignPrivateNatGatewayAddressResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'UnassignPrivateNatGatewayAddress';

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
            id: 'com.amazonaws.ec2#UnassignPrivateNatGatewayAddress',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return UnassignPrivateNatGatewayAddressRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return UnassignPrivateNatGatewayAddressResult::schema();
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
        return UnassignPrivateNatGatewayAddressRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return UnassignPrivateNatGatewayAddressResult::fromMembers($members);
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
