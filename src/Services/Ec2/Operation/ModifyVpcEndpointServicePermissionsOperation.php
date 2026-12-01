<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\ModifyVpcEndpointServicePermissionsRequest;
use Aws\Services\Ec2\Output\ModifyVpcEndpointServicePermissionsResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Modifies the permissions for your VPC endpoint service. You can add or remove permissions for service consumers
 * (Amazon Web Services accounts, users, and IAM roles) to connect to your endpoint service. Principal ARNs with path
 * components aren't supported. If you grant permissions to all principals, the service is public. Any users who know
 * the name of a public service can send a request to attach an endpoint. If the service does not require manual
 * approval, attachments are automatically approved. By default, principals that you grant permissions to can create VPC
 * endpoints that connect to your endpoint service. For Gateway Load Balancer endpoint services, you can instead grant
 * permissions so that principals can create transit gateway attachments that connect to your endpoint service. To do
 * so, specify transit-gateway-attachment for PermissionType. The two permission types are independent. A principal can
 * have either or both.
 */
final class ModifyVpcEndpointServicePermissionsOperation implements OperationInterface
{
    public const NAME = 'ModifyVpcEndpointServicePermissions';
    public const ID = 'com.amazonaws.ec2#ModifyVpcEndpointServicePermissions';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = ModifyVpcEndpointServicePermissionsRequest::class;
    public const OUTPUT_CLASS = ModifyVpcEndpointServicePermissionsResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'ModifyVpcEndpointServicePermissions';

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
            id: 'com.amazonaws.ec2#ModifyVpcEndpointServicePermissions',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return ModifyVpcEndpointServicePermissionsRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return ModifyVpcEndpointServicePermissionsResult::schema();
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
        return ModifyVpcEndpointServicePermissionsRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return ModifyVpcEndpointServicePermissionsResult::fromMembers($members);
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
