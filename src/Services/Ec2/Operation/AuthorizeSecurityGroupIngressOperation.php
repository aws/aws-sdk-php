<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\AuthorizeSecurityGroupIngressRequest;
use Aws\Services\Ec2\Output\AuthorizeSecurityGroupIngressResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Adds the specified inbound (ingress) rules to a security group. An inbound rule permits instances to receive traffic
 * from the specified IPv4 or IPv6 address range, the IP address ranges that are specified by a prefix list, or the
 * instances that are associated with a destination security group. For more information, see Security group rules. You
 * must specify exactly one of the following sources: an IPv4 or IPv6 address range, a prefix list, or a security group.
 * You must specify a protocol for each rule (for example, TCP). If the protocol is TCP or UDP, you must also specify a
 * port or port range. If the protocol is ICMP or ICMPv6, you must also specify the ICMP/ICMPv6 type and code. Rule
 * changes are propagated to instances associated with the security group as quickly as possible. However, a small delay
 * might occur. For examples of rules that you can add to security groups for specific access scenarios, see Security
 * group rules for different use cases in the Amazon EC2 User Guide. For more information about security group quotas,
 * see Amazon VPC quotas in the Amazon VPC User Guide.
 */
final class AuthorizeSecurityGroupIngressOperation implements OperationInterface
{
    public const NAME = 'AuthorizeSecurityGroupIngress';
    public const ID = 'com.amazonaws.ec2#AuthorizeSecurityGroupIngress';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = AuthorizeSecurityGroupIngressRequest::class;
    public const OUTPUT_CLASS = AuthorizeSecurityGroupIngressResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'AuthorizeSecurityGroupIngress';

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
            id: 'com.amazonaws.ec2#AuthorizeSecurityGroupIngress',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return AuthorizeSecurityGroupIngressRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return AuthorizeSecurityGroupIngressResult::schema();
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
        return AuthorizeSecurityGroupIngressRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return AuthorizeSecurityGroupIngressResult::fromMembers($members);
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
