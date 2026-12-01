<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\AssociateEnclaveCertificateIamRoleRequest;
use Aws\Services\Ec2\Output\AssociateEnclaveCertificateIamRoleResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Associates an Identity and Access Management (IAM) role with an Certificate Manager (ACM) certificate. This enables
 * the certificate to be used by the ACM for Nitro Enclaves application inside an enclave. For more information, see
 * Certificate Manager for Nitro Enclaves in the Amazon Web Services Nitro Enclaves User Guide. When the IAM role is
 * associated with the ACM certificate, the certificate, certificate chain, and encrypted private key are placed in an
 * Amazon S3 location that only the associated IAM role can access. The private key of the certificate is encrypted with
 * an Amazon Web Services managed key that has an attached attestation-based key policy. To enable the IAM role to
 * access the Amazon S3 object, you must grant it permission to call s3:GetObject on the Amazon S3 bucket returned by
 * the command. To enable the IAM role to access the KMS key, you must grant it permission to call kms:Decrypt on the
 * KMS key returned by the command. For more information, see Grant the role permission to access the certificate and
 * encryption key in the Amazon Web Services Nitro Enclaves User Guide.
 */
final class AssociateEnclaveCertificateIamRoleOperation implements OperationInterface
{
    public const NAME = 'AssociateEnclaveCertificateIamRole';
    public const ID = 'com.amazonaws.ec2#AssociateEnclaveCertificateIamRole';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = AssociateEnclaveCertificateIamRoleRequest::class;
    public const OUTPUT_CLASS = AssociateEnclaveCertificateIamRoleResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'AssociateEnclaveCertificateIamRole';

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
            id: 'com.amazonaws.ec2#AssociateEnclaveCertificateIamRole',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return AssociateEnclaveCertificateIamRoleRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return AssociateEnclaveCertificateIamRoleResult::schema();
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
        return AssociateEnclaveCertificateIamRoleRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return AssociateEnclaveCertificateIamRoleResult::fromMembers($members);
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
