<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\EnableInstanceSqlHaStandbyDetectionsRequest;
use Aws\Services\Ec2\Output\EnableInstanceSqlHaStandbyDetectionsResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Enable Amazon EC2 instances running in an SQL Server High Availability cluster for SQL Server High Availability
 * instance standby detection monitoring. Once enabled, Amazon Web Services monitors the metadata for the instances to
 * determine whether they are active or standby nodes in the SQL Server High Availability cluster. If the instances are
 * determined to be standby failover nodes, Amazon Web Services automatically applies SQL Server licensing fee waiver
 * for those instances. To register an instance, it must be running a Windows SQL Server license-included AMI and have
 * the Amazon Web Services Systems Manager agent installed and running. Only Windows Server 2019 and later and SQL
 * Server (Standard and Enterprise editions) 2017 and later are supported. For more information, see Prerequisites for
 * using SQL Server High Availability instance standby detection.
 */
final class EnableInstanceSqlHaStandbyDetectionsOperation implements OperationInterface
{
    public const NAME = 'EnableInstanceSqlHaStandbyDetections';
    public const ID = 'com.amazonaws.ec2#EnableInstanceSqlHaStandbyDetections';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = EnableInstanceSqlHaStandbyDetectionsRequest::class;
    public const OUTPUT_CLASS = EnableInstanceSqlHaStandbyDetectionsResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'EnableInstanceSqlHaStandbyDetections';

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
            id: 'com.amazonaws.ec2#EnableInstanceSqlHaStandbyDetections',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return EnableInstanceSqlHaStandbyDetectionsRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return EnableInstanceSqlHaStandbyDetectionsResult::schema();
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
        return EnableInstanceSqlHaStandbyDetectionsRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return EnableInstanceSqlHaStandbyDetectionsResult::fromMembers($members);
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
