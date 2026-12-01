<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\DescribeNetworkInterfacesRequest;
use Aws\Services\Ec2\Output\DescribeNetworkInterfacesResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Describes the specified network interfaces or all your network interfaces. If you have a large number of network
 * interfaces, the operation fails unless you use pagination or one of the following filters: attachment.instance-id,
 * group-id, mac-address, private-dns-name, private-ip-address, subnet-id, or vpc-id. We strongly recommend using only
 * paginated requests. Unpaginated requests are susceptible to throttling and timeouts.
 */
final class DescribeNetworkInterfacesOperation implements OperationInterface
{
    public const NAME = 'DescribeNetworkInterfaces';
    public const ID = 'com.amazonaws.ec2#DescribeNetworkInterfaces';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = DescribeNetworkInterfacesRequest::class;
    public const OUTPUT_CLASS = DescribeNetworkInterfacesResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'DescribeNetworkInterfaces';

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
            id: 'com.amazonaws.ec2#DescribeNetworkInterfaces',
            type: ShapeType::Operation,
            traits: [
                Schema::T_PAGINATED => [
                    'inputToken' => 'NextToken',
                    'outputToken' => 'NextToken',
                    'items' => 'NetworkInterfaces',
                    'pageSize' => 'MaxResults'
                ],
                Schema::T_WAITABLE => [
                    'NetworkInterfaceAvailable' => [
                        'acceptors' => [
                            [
                                'state' => 'success',
                                'matcher' => [
                                    'output' => [
                                        'path' => 'NetworkInterfaces[].Status',
                                        'expected' => 'available',
                                        'comparator' => 'allStringEquals'
                                    ]
                                ]
                            ],
                            [
                                'state' => 'failure',
                                'matcher' => [
                                    'errorType' => 'InvalidNetworkInterfaceID.NotFound'
                                ]
                            ]
                        ],
                        'minDelay' => 20
                    ]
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
        return DescribeNetworkInterfacesRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return DescribeNetworkInterfacesResult::schema();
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
        return DescribeNetworkInterfacesRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return DescribeNetworkInterfacesResult::fromMembers($members);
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
