<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\StartVpcEndpointServicePrivateDnsVerificationRequest;
use Aws\Services\Ec2\Output\StartVpcEndpointServicePrivateDnsVerificationResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Initiates the verification process to prove that the service provider owns the private DNS name domain for the
 * endpoint service. The service provider must successfully perform the verification before the consumer can use the
 * name to access the service. Before the service provider runs this command, they must add a record to the DNS server.
 */
final class StartVpcEndpointServicePrivateDnsVerificationOperation implements OperationInterface
{
    public const NAME = 'StartVpcEndpointServicePrivateDnsVerification';
    public const ID = 'com.amazonaws.ec2#StartVpcEndpointServicePrivateDnsVerification';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = StartVpcEndpointServicePrivateDnsVerificationRequest::class;
    public const OUTPUT_CLASS = StartVpcEndpointServicePrivateDnsVerificationResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'StartVpcEndpointServicePrivateDnsVerification';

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
            id: 'com.amazonaws.ec2#StartVpcEndpointServicePrivateDnsVerification',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return StartVpcEndpointServicePrivateDnsVerificationRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return StartVpcEndpointServicePrivateDnsVerificationResult::schema();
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
        return StartVpcEndpointServicePrivateDnsVerificationRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return StartVpcEndpointServicePrivateDnsVerificationResult::fromMembers($members);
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
