<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Operation;

use Aws\Services\Iam\Exception\CredentialReportExpiredException;
use Aws\Services\Iam\Exception\CredentialReportNotPresentException;
use Aws\Services\Iam\Exception\CredentialReportNotReadyException;
use Aws\Services\Iam\Exception\IamException;
use Aws\Services\Iam\Exception\ServiceFailureException;
use Aws\Services\Iam\Output\GetCredentialReportResponse;
use Aws\Services\Iam\Shape\Unit;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Retrieves a credential report for the Amazon Web Services account. For more information about the credential report,
 * see Getting credential reports in the IAM User Guide.
 */
final class GetCredentialReportOperation implements OperationInterface
{
    public const NAME = 'GetCredentialReport';
    public const ID = 'com.amazonaws.iam#GetCredentialReport';
    public const SERVICE_ID = 'com.amazonaws.iam#AWSIdentityManagementV20100508';
    public const INPUT_CLASS = Unit::class;
    public const OUTPUT_CLASS = GetCredentialReportResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.iam#CredentialReportExpiredException' => 'com.amazonaws.iam#CredentialReportExpiredException',
        'CredentialReportExpiredException' => 'com.amazonaws.iam#CredentialReportExpiredException',
        'ReportExpired' => 'com.amazonaws.iam#CredentialReportExpiredException',
        'com.amazonaws.iam#CredentialReportNotPresentException' => 'com.amazonaws.iam#CredentialReportNotPresentException',
        'CredentialReportNotPresentException' => 'com.amazonaws.iam#CredentialReportNotPresentException',
        'ReportNotPresent' => 'com.amazonaws.iam#CredentialReportNotPresentException',
        'com.amazonaws.iam#CredentialReportNotReadyException' => 'com.amazonaws.iam#CredentialReportNotReadyException',
        'CredentialReportNotReadyException' => 'com.amazonaws.iam#CredentialReportNotReadyException',
        'ReportInProgress' => 'com.amazonaws.iam#CredentialReportNotReadyException',
        'com.amazonaws.iam#ServiceFailureException' => 'com.amazonaws.iam#ServiceFailureException',
        'ServiceFailureException' => 'com.amazonaws.iam#ServiceFailureException',
        'ServiceFailure' => 'com.amazonaws.iam#ServiceFailureException'
    ];
    public const TARGET = 'GetCredentialReport';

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
        return IamException::class;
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
            id: 'com.amazonaws.iam#GetCredentialReport',
            type: ShapeType::Operation,
            traits: [
                Schema::T_ERRORS => self::ERRORS
            ]
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return Unit::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return GetCredentialReportResponse::schema();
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
        return [
            CredentialReportExpiredException::schema(),
            CredentialReportNotPresentException::schema(),
            CredentialReportNotReadyException::schema(),
            ServiceFailureException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return Unit::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return GetCredentialReportResponse::fromMembers($members);
    }

    public function getRequestTarget(): string
    {
        return self::TARGET;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
            'com.amazonaws.iam#CredentialReportExpiredException' => CredentialReportExpiredException::schema(),
            'CredentialReportExpiredException' => CredentialReportExpiredException::schema(),
            'ReportExpired' => CredentialReportExpiredException::schema(),
            'com.amazonaws.iam#CredentialReportNotPresentException' => CredentialReportNotPresentException::schema(),
            'CredentialReportNotPresentException' => CredentialReportNotPresentException::schema(),
            'ReportNotPresent' => CredentialReportNotPresentException::schema(),
            'com.amazonaws.iam#CredentialReportNotReadyException' => CredentialReportNotReadyException::schema(),
            'CredentialReportNotReadyException' => CredentialReportNotReadyException::schema(),
            'ReportInProgress' => CredentialReportNotReadyException::schema(),
            'com.amazonaws.iam#ServiceFailureException' => ServiceFailureException::schema(),
            'ServiceFailureException' => ServiceFailureException::schema(),
            'ServiceFailure' => ServiceFailureException::schema(),
            default => null
        };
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
