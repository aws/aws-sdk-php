<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\ModifyEbsDefaultKmsKeyIdRequest;
use Aws\Services\Ec2\Output\ModifyEbsDefaultKmsKeyIdResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Changes the default KMS key for EBS encryption by default for your account in this Region. Amazon Web Services
 * creates a unique Amazon Web Services managed KMS key in each Region for use with encryption by default. If you change
 * the default KMS key to a symmetric customer managed KMS key, it is used instead of the Amazon Web Services managed
 * KMS key. Amazon EBS does not support asymmetric KMS keys. If you delete or disable the customer managed KMS key that
 * you specified for use with encryption by default, your instances will fail to launch. For more information, see
 * Amazon EBS encryption in the Amazon EBS User Guide.
 */
final class ModifyEbsDefaultKmsKeyIdOperation implements OperationInterface
{
    public const NAME = 'ModifyEbsDefaultKmsKeyId';
    public const ID = 'com.amazonaws.ec2#ModifyEbsDefaultKmsKeyId';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = ModifyEbsDefaultKmsKeyIdRequest::class;
    public const OUTPUT_CLASS = ModifyEbsDefaultKmsKeyIdResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'ModifyEbsDefaultKmsKeyId';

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
            id: 'com.amazonaws.ec2#ModifyEbsDefaultKmsKeyId',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return ModifyEbsDefaultKmsKeyIdRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return ModifyEbsDefaultKmsKeyIdResult::schema();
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
        return ModifyEbsDefaultKmsKeyIdRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return ModifyEbsDefaultKmsKeyIdResult::fromMembers($members);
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
