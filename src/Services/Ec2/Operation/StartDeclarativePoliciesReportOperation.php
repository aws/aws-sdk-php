<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\StartDeclarativePoliciesReportRequest;
use Aws\Services\Ec2\Output\StartDeclarativePoliciesReportResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Generates an account status report. The report is generated asynchronously, and can take several hours to complete.
 * The report provides the current status of all attributes supported by declarative policies for the accounts within
 * the specified scope. The scope is determined by the specified TargetId, which can represent an individual account, or
 * all the accounts that fall under the specified organizational unit (OU) or root (the entire Amazon Web Services
 * Organization). The report is saved to your specified S3 bucket, using the following path structure (with the
 * capitalized placeholders representing your specific values):
 * s3://AMZN-S3-DEMO-BUCKET/YOUR-OPTIONAL-S3-PREFIX/ec2_TARGETID_REPORTID_YYYYMMDDTHHMMZ.csv Prerequisites for
 * generating a report The StartDeclarativePoliciesReport API can only be called by the management account or delegated
 * administrators for the organization. An S3 bucket must be available before generating the report (you can create a
 * new one or use an existing one), it must be in the same Region where the report generation request is made, and it
 * must have an appropriate bucket policy. For a sample S3 policy, see Sample Amazon S3 policy under Examples. Trusted
 * access must be enabled for the service for which the declarative policy will enforce a baseline configuration. If you
 * use the Amazon Web Services Organizations console, this is done automatically when you enable declarative policies.
 * The API uses the following service principal to identify the EC2 service: ec2.amazonaws.com. For more information on
 * how to enable trusted access with the Amazon Web Services CLI and Amazon Web Services SDKs, see Using Organizations
 * with other Amazon Web Services services in the Amazon Web Services Organizations User Guide. Only one report per
 * organization can be generated at a time. Attempting to generate a report while another is in progress will result in
 * an error. For more information, including the required IAM permissions to run this API, see Generating the account
 * status report for declarative policies in the Amazon Web Services Organizations User Guide.
 */
final class StartDeclarativePoliciesReportOperation implements OperationInterface
{
    public const NAME = 'StartDeclarativePoliciesReport';
    public const ID = 'com.amazonaws.ec2#StartDeclarativePoliciesReport';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = StartDeclarativePoliciesReportRequest::class;
    public const OUTPUT_CLASS = StartDeclarativePoliciesReportResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'StartDeclarativePoliciesReport';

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
            id: 'com.amazonaws.ec2#StartDeclarativePoliciesReport',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return StartDeclarativePoliciesReportRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return StartDeclarativePoliciesReportResult::schema();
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
        return StartDeclarativePoliciesReportRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return StartDeclarativePoliciesReportResult::fromMembers($members);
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
