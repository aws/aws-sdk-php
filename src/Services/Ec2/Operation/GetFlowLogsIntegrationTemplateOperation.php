<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\GetFlowLogsIntegrationTemplateRequest;
use Aws\Services\Ec2\Output\GetFlowLogsIntegrationTemplateResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Generates a CloudFormation template that streamlines and automates the integration of VPC flow logs with Amazon
 * Athena. This make it easier for you to query and gain insights from VPC flow logs data. Based on the information that
 * you provide, we configure resources in the template to do the following: Create a table in Athena that maps fields to
 * a custom log format Create a Lambda function that updates the table with new partitions on a daily, weekly, or
 * monthly basis Create a table partitioned between two timestamps in the past Create a set of named queries in Athena
 * that you can use to get started quickly GetFlowLogsIntegrationTemplate does not support integration between Amazon
 * Web Services Transit Gateway Flow Logs or Amazon Web Services Cloud WAN Flow Logs and Amazon Athena.
 */
final class GetFlowLogsIntegrationTemplateOperation implements OperationInterface
{
    public const NAME = 'GetFlowLogsIntegrationTemplate';
    public const ID = 'com.amazonaws.ec2#GetFlowLogsIntegrationTemplate';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = GetFlowLogsIntegrationTemplateRequest::class;
    public const OUTPUT_CLASS = GetFlowLogsIntegrationTemplateResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'GetFlowLogsIntegrationTemplate';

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
            id: 'com.amazonaws.ec2#GetFlowLogsIntegrationTemplate',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return GetFlowLogsIntegrationTemplateRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return GetFlowLogsIntegrationTemplateResult::schema();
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
        return GetFlowLogsIntegrationTemplateRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return GetFlowLogsIntegrationTemplateResult::fromMembers($members);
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
