<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\CreateCustomerGatewayRequest;
use Aws\Services\Ec2\Output\CreateCustomerGatewayResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Provides information to Amazon Web Services about your customer gateway device. The customer gateway device is the
 * appliance at your end of the VPN connection. You must provide the IP address of the customer gateway device’s
 * external interface. The IP address must be static and can be behind a device performing network address translation
 * (NAT). For devices that use Border Gateway Protocol (BGP), you can also provide the device's BGP Autonomous System
 * Number (ASN). You can use an existing ASN assigned to your network. If you don't have an ASN already, you can use a
 * private ASN. For more information, see Customer gateway options for your Site-to-Site VPN connection in the Amazon
 * Web Services Site-to-Site VPN User Guide. To create more than one customer gateway with the same VPN type, IP
 * address, and BGP ASN, specify a unique device name for each customer gateway. An identical request returns
 * information about the existing customer gateway; it doesn't create a new customer gateway.
 */
final class CreateCustomerGatewayOperation implements OperationInterface
{
    public const NAME = 'CreateCustomerGateway';
    public const ID = 'com.amazonaws.ec2#CreateCustomerGateway';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = CreateCustomerGatewayRequest::class;
    public const OUTPUT_CLASS = CreateCustomerGatewayResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'CreateCustomerGateway';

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
            id: 'com.amazonaws.ec2#CreateCustomerGateway',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return CreateCustomerGatewayRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return CreateCustomerGatewayResult::schema();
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
        return CreateCustomerGatewayRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return CreateCustomerGatewayResult::fromMembers($members);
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
