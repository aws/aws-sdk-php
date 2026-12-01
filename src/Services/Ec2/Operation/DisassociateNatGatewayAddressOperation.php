<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\DisassociateNatGatewayAddressRequest;
use Aws\Services\Ec2\Output\DisassociateNatGatewayAddressResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Disassociates secondary Elastic IP addresses (EIPs) from a public NAT gateway. You cannot disassociate your primary
 * EIP. For more information, see Edit secondary IP address associations in the Amazon VPC User Guide. While
 * disassociating is in progress, you cannot associate/disassociate additional EIPs while the connections are being
 * drained. You are, however, allowed to delete the NAT gateway. An EIP is released only at the end of
 * MaxDrainDurationSeconds. It stays associated and supports the existing connections but does not support any new
 * connections (new connections are distributed across the remaining associated EIPs). As the existing connections drain
 * out, the EIPs (and the corresponding private IP addresses mapped to them) are released.
 */
final class DisassociateNatGatewayAddressOperation implements OperationInterface
{
    public const NAME = 'DisassociateNatGatewayAddress';
    public const ID = 'com.amazonaws.ec2#DisassociateNatGatewayAddress';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = DisassociateNatGatewayAddressRequest::class;
    public const OUTPUT_CLASS = DisassociateNatGatewayAddressResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'DisassociateNatGatewayAddress';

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
            id: 'com.amazonaws.ec2#DisassociateNatGatewayAddress',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return DisassociateNatGatewayAddressRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return DisassociateNatGatewayAddressResult::schema();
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
        return DisassociateNatGatewayAddressRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return DisassociateNatGatewayAddressResult::fromMembers($members);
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
