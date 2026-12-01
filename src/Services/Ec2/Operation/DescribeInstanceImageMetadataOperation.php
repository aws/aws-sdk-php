<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\DescribeInstanceImageMetadataRequest;
use Aws\Services\Ec2\Output\DescribeInstanceImageMetadataResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Describes the AMI that was used to launch an instance, even if the AMI is deprecated, deregistered, made private (no
 * longer public or shared with your account), or not allowed. If you specify instance IDs, the output includes
 * information for only the specified instances. If you specify filters, the output includes information for only those
 * instances that meet the filter criteria. If you do not specify instance IDs or filters, the output includes
 * information for all instances, which can affect performance. If you specify an instance ID that is not valid, an
 * instance that doesn't exist, or an instance that you do not own, an error (InvalidInstanceID.NotFound) is returned.
 * Recently terminated instances might appear in the returned results. This interval is usually less than one hour. In
 * the rare case where an Availability Zone is experiencing a service disruption and you specify instance IDs that are
 * in the affected Availability Zone, or do not specify any instance IDs at all, the call fails. If you specify only
 * instance IDs that are in an unaffected Availability Zone, the call works normally. The order of the elements in the
 * response, including those within nested structures, might vary. Applications should not assume the elements appear in
 * a particular order.
 */
final class DescribeInstanceImageMetadataOperation implements OperationInterface
{
    public const NAME = 'DescribeInstanceImageMetadata';
    public const ID = 'com.amazonaws.ec2#DescribeInstanceImageMetadata';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = DescribeInstanceImageMetadataRequest::class;
    public const OUTPUT_CLASS = DescribeInstanceImageMetadataResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'DescribeInstanceImageMetadata';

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
            id: 'com.amazonaws.ec2#DescribeInstanceImageMetadata',
            type: ShapeType::Operation,
            traits: [
                Schema::T_PAGINATED => [
                    'inputToken' => 'NextToken',
                    'outputToken' => 'NextToken',
                    'items' => 'InstanceImageMetadata',
                    'pageSize' => 'MaxResults'
                ]
            ]
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return DescribeInstanceImageMetadataRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return DescribeInstanceImageMetadataResult::schema();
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
        return DescribeInstanceImageMetadataRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return DescribeInstanceImageMetadataResult::fromMembers($members);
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
