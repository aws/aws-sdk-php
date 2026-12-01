<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\DescribeVpcsRequest;
use Aws\Services\Ec2\Output\DescribeVpcsResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Describes your VPCs. The default is to describe all your VPCs. Alternatively, you can specify specific VPC IDs or
 * filter the results to include only the VPCs that match specific criteria.
 */
final class DescribeVpcsOperation implements OperationInterface
{
    public const NAME = 'DescribeVpcs';
    public const ID = 'com.amazonaws.ec2#DescribeVpcs';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = DescribeVpcsRequest::class;
    public const OUTPUT_CLASS = DescribeVpcsResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'DescribeVpcs';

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
            id: 'com.amazonaws.ec2#DescribeVpcs',
            type: ShapeType::Operation,
            traits: [
                Schema::T_PAGINATED => [
                    'inputToken' => 'NextToken',
                    'outputToken' => 'NextToken',
                    'items' => 'Vpcs',
                    'pageSize' => 'MaxResults'
                ],
                Schema::T_WAITABLE => [
                    'VpcAvailable' => [
                        'acceptors' => [
                            [
                                'state' => 'success',
                                'matcher' => [
                                    'output' => [
                                        'path' => 'Vpcs[].State',
                                        'expected' => 'available',
                                        'comparator' => 'allStringEquals'
                                    ]
                                ]
                            ]
                        ],
                        'minDelay' => 15
                    ],
                    'VpcExists' => [
                        'acceptors' => [
                            [
                                'state' => 'success',
                                'matcher' => [
                                    'success' => true
                                ]
                            ],
                            [
                                'state' => 'retry',
                                'matcher' => [
                                    'errorType' => 'InvalidVpcID.NotFound'
                                ]
                            ]
                        ],
                        'minDelay' => 1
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
        return DescribeVpcsRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return DescribeVpcsResult::schema();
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
        return DescribeVpcsRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return DescribeVpcsResult::fromMembers($members);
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
