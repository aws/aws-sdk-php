<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\DescribeSnapshotsRequest;
use Aws\Services\Ec2\Output\DescribeSnapshotsResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Describes the specified EBS snapshots available to you or all of the EBS snapshots available to you. The snapshots
 * available to you include public snapshots, private snapshots that you own, and private snapshots owned by other
 * Amazon Web Services accounts for which you have explicit create volume permissions. The create volume permissions
 * fall into the following categories: public: The owner of the snapshot granted create volume permissions for the
 * snapshot to the all group. All Amazon Web Services accounts have create volume permissions for these snapshots.
 * explicit: The owner of the snapshot granted create volume permissions to a specific Amazon Web Services account.
 * implicit: An Amazon Web Services account has implicit create volume permissions for all snapshots it owns. The list
 * of snapshots returned can be filtered by specifying snapshot IDs, snapshot owners, or Amazon Web Services accounts
 * with create volume permissions. If no options are specified, Amazon EC2 returns all snapshots for which you have
 * create volume permissions. If you specify one or more snapshot IDs, only snapshots that have the specified IDs are
 * returned. If you specify an invalid snapshot ID, an error is returned. If you specify a snapshot ID for which you do
 * not have access, it is not included in the returned results. If you specify one or more snapshot owners using the
 * OwnerIds option, only snapshots from the specified owners and for which you have access are returned. The results can
 * include the Amazon Web Services account IDs of the specified owners, amazon for snapshots owned by Amazon, or self
 * for snapshots that you own. If you specify a list of restorable users, only snapshots with create snapshot
 * permissions for those users are returned. You can specify Amazon Web Services account IDs (if you own the snapshots),
 * self for snapshots for which you own or have explicit permissions, or all for public snapshots. If you are describing
 * a long list of snapshots, we recommend that you paginate the output to make the list more manageable. For more
 * information, see Pagination. For more information about EBS snapshots, see Amazon EBS snapshots in the Amazon EBS
 * User Guide. We strongly recommend using only paginated requests. Unpaginated requests are susceptible to throttling
 * and timeouts.
 */
final class DescribeSnapshotsOperation implements OperationInterface
{
    public const NAME = 'DescribeSnapshots';
    public const ID = 'com.amazonaws.ec2#DescribeSnapshots';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = DescribeSnapshotsRequest::class;
    public const OUTPUT_CLASS = DescribeSnapshotsResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'DescribeSnapshots';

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
            id: 'com.amazonaws.ec2#DescribeSnapshots',
            type: ShapeType::Operation,
            traits: [
                Schema::T_PAGINATED => [
                    'inputToken' => 'NextToken',
                    'outputToken' => 'NextToken',
                    'items' => 'Snapshots',
                    'pageSize' => 'MaxResults'
                ],
                Schema::T_WAITABLE => [
                    'SnapshotCompleted' => [
                        'acceptors' => [
                            [
                                'state' => 'success',
                                'matcher' => [
                                    'output' => [
                                        'path' => 'Snapshots[].State',
                                        'expected' => 'completed',
                                        'comparator' => 'allStringEquals'
                                    ]
                                ]
                            ],
                            [
                                'state' => 'failure',
                                'matcher' => [
                                    'output' => [
                                        'path' => 'Snapshots[].State',
                                        'expected' => 'error',
                                        'comparator' => 'anyStringEquals'
                                    ]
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
        return DescribeSnapshotsRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return DescribeSnapshotsResult::schema();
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
        return DescribeSnapshotsRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return DescribeSnapshotsResult::fromMembers($members);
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
