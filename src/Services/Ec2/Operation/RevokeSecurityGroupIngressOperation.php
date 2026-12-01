<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\RevokeSecurityGroupIngressRequest;
use Aws\Services\Ec2\Output\RevokeSecurityGroupIngressResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Removes the specified inbound (ingress) rules from a security group. You can specify rules using either rule IDs or
 * security group rule properties. If you use rule properties, the values that you specify (for example, ports) must
 * match the existing rule's values exactly. Each rule has a protocol, from and to ports, and source (CIDR range,
 * security group, or prefix list). For the TCP and UDP protocols, you must also specify the destination port or range
 * of ports. For the ICMP protocol, you must also specify the ICMP type and code. If the security group rule has a
 * description, you do not need to specify the description to revoke the rule. For a default VPC, if the values you
 * specify do not match the existing rule's values, no error is returned, and the output describes the security group
 * rules that were not revoked. For a non-default VPC, if the values you specify do not match the existing rule's
 * values, an InvalidPermission.NotFound client error is returned, and no rules are revoked. Amazon Web Services
 * recommends that you describe the security group to verify that the rules were removed. Rule changes are propagated to
 * instances within the security group as quickly as possible. However, a small delay might occur.
 */
final class RevokeSecurityGroupIngressOperation implements OperationInterface
{
    public const NAME = 'RevokeSecurityGroupIngress';
    public const ID = 'com.amazonaws.ec2#RevokeSecurityGroupIngress';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = RevokeSecurityGroupIngressRequest::class;
    public const OUTPUT_CLASS = RevokeSecurityGroupIngressResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'RevokeSecurityGroupIngress';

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
            id: 'com.amazonaws.ec2#RevokeSecurityGroupIngress',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return RevokeSecurityGroupIngressRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return RevokeSecurityGroupIngressResult::schema();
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
        return RevokeSecurityGroupIngressRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return RevokeSecurityGroupIngressResult::fromMembers($members);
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
