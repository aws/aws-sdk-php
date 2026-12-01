<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\AdvertiseByoipCidrRequest;
use Aws\Services\Ec2\Output\AdvertiseByoipCidrResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Advertises an IPv4 or IPv6 address range that is provisioned for use with your Amazon Web Services resources through
 * bring your own IP addresses (BYOIP). You can perform this operation at most once every 10 seconds, even if you
 * specify different address ranges each time. We recommend that you stop advertising the BYOIP CIDR from other
 * locations when you advertise it from Amazon Web Services. To minimize down time, you can configure your Amazon Web
 * Services resources to use an address from a BYOIP CIDR before it is advertised, and then simultaneously stop
 * advertising it from the current location and start advertising it through Amazon Web Services. It can take a few
 * minutes before traffic to the specified addresses starts routing to Amazon Web Services because of BGP propagation
 * delays.
 */
final class AdvertiseByoipCidrOperation implements OperationInterface
{
    public const NAME = 'AdvertiseByoipCidr';
    public const ID = 'com.amazonaws.ec2#AdvertiseByoipCidr';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = AdvertiseByoipCidrRequest::class;
    public const OUTPUT_CLASS = AdvertiseByoipCidrResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'AdvertiseByoipCidr';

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
            id: 'com.amazonaws.ec2#AdvertiseByoipCidr',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return AdvertiseByoipCidrRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return AdvertiseByoipCidrResult::schema();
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
        return AdvertiseByoipCidrRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return AdvertiseByoipCidrResult::fromMembers($members);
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
