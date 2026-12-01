<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\DescribeImagesRequest;
use Aws\Services\Ec2\Output\DescribeImagesResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Describes the specified images (AMIs, AKIs, and ARIs) available to you or all of the images available to you. The
 * images available to you include public images, private images that you own, and private images owned by other Amazon
 * Web Services accounts for which you have explicit launch permissions. Recently deregistered images appear in the
 * returned results for a short interval and then return empty results. After all instances that reference a
 * deregistered AMI are terminated, specifying the ID of the image will eventually return an error indicating that the
 * AMI ID cannot be found. When Allowed AMIs is set to enabled, only allowed images are returned in the results, with
 * the imageAllowed field set to true for each image. In audit-mode, the imageAllowed field is set to true for images
 * that meet the account's Allowed AMIs criteria, and false for images that don't meet the criteria. For more
 * information, see Allowed AMIs. The Amazon EC2 API follows an eventual consistency model. This means that the result
 * of an API command you run that creates or modifies resources might not be immediately available to all subsequent
 * commands you run. For guidance on how to manage eventual consistency, see Eventual consistency in the Amazon EC2 API
 * in the Amazon EC2 Developer Guide. We strongly recommend using only paginated requests. Unpaginated requests are
 * susceptible to throttling and timeouts. The order of the elements in the response, including those within nested
 * structures, might vary. Applications should not assume the elements appear in a particular order.
 */
final class DescribeImagesOperation implements OperationInterface
{
    public const NAME = 'DescribeImages';
    public const ID = 'com.amazonaws.ec2#DescribeImages';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = DescribeImagesRequest::class;
    public const OUTPUT_CLASS = DescribeImagesResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'DescribeImages';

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
            id: 'com.amazonaws.ec2#DescribeImages',
            type: ShapeType::Operation,
            traits: [
                Schema::T_PAGINATED => [
                    'inputToken' => 'NextToken',
                    'outputToken' => 'NextToken',
                    'items' => 'Images',
                    'pageSize' => 'MaxResults'
                ],
                Schema::T_WAITABLE => [
                    'ImageAvailable' => [
                        'acceptors' => [
                            [
                                'state' => 'success',
                                'matcher' => [
                                    'output' => [
                                        'path' => 'Images[].State',
                                        'expected' => 'available',
                                        'comparator' => 'allStringEquals'
                                    ]
                                ]
                            ],
                            [
                                'state' => 'failure',
                                'matcher' => [
                                    'output' => [
                                        'path' => 'Images[].State',
                                        'expected' => 'failed',
                                        'comparator' => 'anyStringEquals'
                                    ]
                                ]
                            ]
                        ],
                        'minDelay' => 15
                    ],
                    'ImageExists' => [
                        'acceptors' => [
                            [
                                'state' => 'success',
                                'matcher' => [
                                    'output' => [
                                        'path' => 'length(Images[]) > `0`',
                                        'expected' => 'true',
                                        'comparator' => 'booleanEquals'
                                    ]
                                ]
                            ],
                            [
                                'state' => 'retry',
                                'matcher' => [
                                    'errorType' => 'InvalidAMIID.NotFound'
                                ]
                            ]
                        ],
                        'minDelay' => 15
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
        return DescribeImagesRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return DescribeImagesResult::schema();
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
        return DescribeImagesRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return DescribeImagesResult::fromMembers($members);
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
