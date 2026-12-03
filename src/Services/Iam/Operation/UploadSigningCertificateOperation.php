<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Operation;

use Aws\Services\Iam\Exception\ConcurrentModificationException;
use Aws\Services\Iam\Exception\DuplicateCertificateException;
use Aws\Services\Iam\Exception\EntityAlreadyExistsException;
use Aws\Services\Iam\Exception\IamException;
use Aws\Services\Iam\Exception\InvalidCertificateException;
use Aws\Services\Iam\Exception\LimitExceededException;
use Aws\Services\Iam\Exception\MalformedCertificateException;
use Aws\Services\Iam\Exception\NoSuchEntityException;
use Aws\Services\Iam\Exception\ServiceFailureException;
use Aws\Services\Iam\Input\UploadSigningCertificateRequest;
use Aws\Services\Iam\Output\UploadSigningCertificateResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Uploads an X.509 signing certificate and associates it with the specified IAM user. Some Amazon Web Services services
 * require you to use certificates to validate requests that are signed with a corresponding private key. When you
 * upload the certificate, its default status is Active. For information about when you would use an X.509 signing
 * certificate, see Managing server certificates in IAM in the IAM User Guide. If the UserName is not specified, the IAM
 * user name is determined implicitly based on the Amazon Web Services access key ID used to sign the request. This
 * operation works for access keys under the Amazon Web Services account. Consequently, you can use this operation to
 * manage Amazon Web Services account root user credentials even if the Amazon Web Services account has no associated
 * users. Because the body of an X.509 certificate can be large, you should use POST rather than GET when calling
 * UploadSigningCertificate. For information about setting up signatures and authorization through the API, see Signing
 * Amazon Web Services API requests in the Amazon Web Services General Reference. For general information about using
 * the Query API with IAM, see Making query requests in the IAM User Guide.
 */
final class UploadSigningCertificateOperation implements OperationInterface
{
    public const NAME = 'UploadSigningCertificate';
    public const ID = 'com.amazonaws.iam#UploadSigningCertificate';
    public const SERVICE_ID = 'com.amazonaws.iam#AWSIdentityManagementV20100508';
    public const INPUT_CLASS = UploadSigningCertificateRequest::class;
    public const OUTPUT_CLASS = UploadSigningCertificateResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.iam#ConcurrentModificationException' => 'com.amazonaws.iam#ConcurrentModificationException',
        'ConcurrentModificationException' => 'com.amazonaws.iam#ConcurrentModificationException',
        'ConcurrentModification' => 'com.amazonaws.iam#ConcurrentModificationException',
        'com.amazonaws.iam#DuplicateCertificateException' => 'com.amazonaws.iam#DuplicateCertificateException',
        'DuplicateCertificateException' => 'com.amazonaws.iam#DuplicateCertificateException',
        'DuplicateCertificate' => 'com.amazonaws.iam#DuplicateCertificateException',
        'com.amazonaws.iam#EntityAlreadyExistsException' => 'com.amazonaws.iam#EntityAlreadyExistsException',
        'EntityAlreadyExistsException' => 'com.amazonaws.iam#EntityAlreadyExistsException',
        'EntityAlreadyExists' => 'com.amazonaws.iam#EntityAlreadyExistsException',
        'com.amazonaws.iam#InvalidCertificateException' => 'com.amazonaws.iam#InvalidCertificateException',
        'InvalidCertificateException' => 'com.amazonaws.iam#InvalidCertificateException',
        'InvalidCertificate' => 'com.amazonaws.iam#InvalidCertificateException',
        'com.amazonaws.iam#LimitExceededException' => 'com.amazonaws.iam#LimitExceededException',
        'LimitExceededException' => 'com.amazonaws.iam#LimitExceededException',
        'LimitExceeded' => 'com.amazonaws.iam#LimitExceededException',
        'com.amazonaws.iam#MalformedCertificateException' => 'com.amazonaws.iam#MalformedCertificateException',
        'MalformedCertificateException' => 'com.amazonaws.iam#MalformedCertificateException',
        'MalformedCertificate' => 'com.amazonaws.iam#MalformedCertificateException',
        'com.amazonaws.iam#NoSuchEntityException' => 'com.amazonaws.iam#NoSuchEntityException',
        'NoSuchEntityException' => 'com.amazonaws.iam#NoSuchEntityException',
        'NoSuchEntity' => 'com.amazonaws.iam#NoSuchEntityException',
        'com.amazonaws.iam#ServiceFailureException' => 'com.amazonaws.iam#ServiceFailureException',
        'ServiceFailureException' => 'com.amazonaws.iam#ServiceFailureException',
        'ServiceFailure' => 'com.amazonaws.iam#ServiceFailureException'
    ];
    public const TARGET = 'UploadSigningCertificate';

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
            id: 'com.amazonaws.iam#UploadSigningCertificate',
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
        return UploadSigningCertificateRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return UploadSigningCertificateResponse::schema();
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
            ConcurrentModificationException::schema(),
            DuplicateCertificateException::schema(),
            EntityAlreadyExistsException::schema(),
            InvalidCertificateException::schema(),
            LimitExceededException::schema(),
            MalformedCertificateException::schema(),
            NoSuchEntityException::schema(),
            ServiceFailureException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return UploadSigningCertificateRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return UploadSigningCertificateResponse::fromMembers($members);
    }

    public function getRequestTarget(): string
    {
        return self::TARGET;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
            'com.amazonaws.iam#ConcurrentModificationException' => ConcurrentModificationException::schema(),
            'ConcurrentModificationException' => ConcurrentModificationException::schema(),
            'ConcurrentModification' => ConcurrentModificationException::schema(),
            'com.amazonaws.iam#DuplicateCertificateException' => DuplicateCertificateException::schema(),
            'DuplicateCertificateException' => DuplicateCertificateException::schema(),
            'DuplicateCertificate' => DuplicateCertificateException::schema(),
            'com.amazonaws.iam#EntityAlreadyExistsException' => EntityAlreadyExistsException::schema(),
            'EntityAlreadyExistsException' => EntityAlreadyExistsException::schema(),
            'EntityAlreadyExists' => EntityAlreadyExistsException::schema(),
            'com.amazonaws.iam#InvalidCertificateException' => InvalidCertificateException::schema(),
            'InvalidCertificateException' => InvalidCertificateException::schema(),
            'InvalidCertificate' => InvalidCertificateException::schema(),
            'com.amazonaws.iam#LimitExceededException' => LimitExceededException::schema(),
            'LimitExceededException' => LimitExceededException::schema(),
            'LimitExceeded' => LimitExceededException::schema(),
            'com.amazonaws.iam#MalformedCertificateException' => MalformedCertificateException::schema(),
            'MalformedCertificateException' => MalformedCertificateException::schema(),
            'MalformedCertificate' => MalformedCertificateException::schema(),
            'com.amazonaws.iam#NoSuchEntityException' => NoSuchEntityException::schema(),
            'NoSuchEntityException' => NoSuchEntityException::schema(),
            'NoSuchEntity' => NoSuchEntityException::schema(),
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
