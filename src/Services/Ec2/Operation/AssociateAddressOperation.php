<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\AssociateAddressRequest;
use Aws\Services\Ec2\Output\AssociateAddressResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Associates an Elastic IP address, or carrier IP address (for instances that are in subnets in Wavelength Zones) with
 * an instance or a network interface. Before you can use an Elastic IP address, you must allocate it to your account.
 * If the Elastic IP address is already associated with a different instance, it is disassociated from that instance and
 * associated with the specified instance. If you associate an Elastic IP address with an instance that has an existing
 * Elastic IP address, the existing address is disassociated from the instance, but remains allocated to your account.
 * [Subnets in Wavelength Zones] You can associate an IP address from the telecommunication carrier to the instance or
 * network interface. You cannot associate an Elastic IP address with an interface in a different network border group.
 * This is an idempotent operation. If you perform the operation more than once, Amazon EC2 doesn't return an error, and
 * you may be charged for each time the Elastic IP address is remapped to the same instance. For more information, see
 * the Elastic IP Addresses section of Amazon EC2 Pricing.
 */
final class AssociateAddressOperation implements OperationInterface
{
    public const NAME = 'AssociateAddress';
    public const ID = 'com.amazonaws.ec2#AssociateAddress';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = AssociateAddressRequest::class;
    public const OUTPUT_CLASS = AssociateAddressResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'AssociateAddress';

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
            id: 'com.amazonaws.ec2#AssociateAddress',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return AssociateAddressRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return AssociateAddressResult::schema();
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
        return AssociateAddressRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return AssociateAddressResult::fromMembers($members);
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
