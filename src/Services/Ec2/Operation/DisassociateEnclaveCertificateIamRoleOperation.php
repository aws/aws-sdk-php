<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\DisassociateEnclaveCertificateIamRoleRequest;
use Aws\Services\Ec2\Output\DisassociateEnclaveCertificateIamRoleResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Disassociates an IAM role from an Certificate Manager (ACM) certificate. Disassociating an IAM role from an ACM
 * certificate removes the Amazon S3 object that contains the certificate, certificate chain, and encrypted private key
 * from the Amazon S3 bucket. It also revokes the IAM role's permission to use the KMS key used to encrypt the private
 * key. This effectively revokes the role's permission to use the certificate.
 */
final class DisassociateEnclaveCertificateIamRoleOperation implements OperationInterface
{
    public const NAME = 'DisassociateEnclaveCertificateIamRole';
    public const ID = 'com.amazonaws.ec2#DisassociateEnclaveCertificateIamRole';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = DisassociateEnclaveCertificateIamRoleRequest::class;
    public const OUTPUT_CLASS = DisassociateEnclaveCertificateIamRoleResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'DisassociateEnclaveCertificateIamRole';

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
            id: 'com.amazonaws.ec2#DisassociateEnclaveCertificateIamRole',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return DisassociateEnclaveCertificateIamRoleRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return DisassociateEnclaveCertificateIamRoleResult::schema();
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
        return DisassociateEnclaveCertificateIamRoleRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return DisassociateEnclaveCertificateIamRoleResult::fromMembers($members);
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
