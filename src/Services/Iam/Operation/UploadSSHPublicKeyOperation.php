<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Operation;

use Aws\Services\Iam\Exception\DuplicateSSHPublicKeyException;
use Aws\Services\Iam\Exception\IamException;
use Aws\Services\Iam\Exception\InvalidPublicKeyException;
use Aws\Services\Iam\Exception\LimitExceededException;
use Aws\Services\Iam\Exception\NoSuchEntityException;
use Aws\Services\Iam\Exception\UnrecognizedPublicKeyEncodingException;
use Aws\Services\Iam\Input\UploadSSHPublicKeyRequest;
use Aws\Services\Iam\Output\UploadSSHPublicKeyResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Uploads an SSH public key and associates it with the specified IAM user. The SSH public key uploaded by this
 * operation can be used only for authenticating the associated IAM user to an CodeCommit repository. For more
 * information about using SSH keys to authenticate to an CodeCommit repository, see Set up CodeCommit for SSH
 * connections in the CodeCommit User Guide.
 */
final class UploadSSHPublicKeyOperation implements OperationInterface
{
    public const NAME = 'UploadSSHPublicKey';
    public const ID = 'com.amazonaws.iam#UploadSSHPublicKey';
    public const SERVICE_ID = 'com.amazonaws.iam#AWSIdentityManagementV20100508';
    public const INPUT_CLASS = UploadSSHPublicKeyRequest::class;
    public const OUTPUT_CLASS = UploadSSHPublicKeyResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.iam#DuplicateSSHPublicKeyException' => 'com.amazonaws.iam#DuplicateSSHPublicKeyException',
        'DuplicateSSHPublicKeyException' => 'com.amazonaws.iam#DuplicateSSHPublicKeyException',
        'DuplicateSSHPublicKey' => 'com.amazonaws.iam#DuplicateSSHPublicKeyException',
        'com.amazonaws.iam#InvalidPublicKeyException' => 'com.amazonaws.iam#InvalidPublicKeyException',
        'InvalidPublicKeyException' => 'com.amazonaws.iam#InvalidPublicKeyException',
        'InvalidPublicKey' => 'com.amazonaws.iam#InvalidPublicKeyException',
        'com.amazonaws.iam#LimitExceededException' => 'com.amazonaws.iam#LimitExceededException',
        'LimitExceededException' => 'com.amazonaws.iam#LimitExceededException',
        'LimitExceeded' => 'com.amazonaws.iam#LimitExceededException',
        'com.amazonaws.iam#NoSuchEntityException' => 'com.amazonaws.iam#NoSuchEntityException',
        'NoSuchEntityException' => 'com.amazonaws.iam#NoSuchEntityException',
        'NoSuchEntity' => 'com.amazonaws.iam#NoSuchEntityException',
        'com.amazonaws.iam#UnrecognizedPublicKeyEncodingException' => 'com.amazonaws.iam#UnrecognizedPublicKeyEncodingException',
        'UnrecognizedPublicKeyEncodingException' => 'com.amazonaws.iam#UnrecognizedPublicKeyEncodingException',
        'UnrecognizedPublicKeyEncoding' => 'com.amazonaws.iam#UnrecognizedPublicKeyEncodingException'
    ];
    public const TARGET = 'UploadSSHPublicKey';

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
            id: 'com.amazonaws.iam#UploadSSHPublicKey',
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
        return UploadSSHPublicKeyRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return UploadSSHPublicKeyResponse::schema();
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
            DuplicateSSHPublicKeyException::schema(),
            InvalidPublicKeyException::schema(),
            LimitExceededException::schema(),
            NoSuchEntityException::schema(),
            UnrecognizedPublicKeyEncodingException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return UploadSSHPublicKeyRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return UploadSSHPublicKeyResponse::fromMembers($members);
    }

    public function getRequestTarget(): string
    {
        return self::TARGET;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
            'com.amazonaws.iam#DuplicateSSHPublicKeyException' => DuplicateSSHPublicKeyException::schema(),
            'DuplicateSSHPublicKeyException' => DuplicateSSHPublicKeyException::schema(),
            'DuplicateSSHPublicKey' => DuplicateSSHPublicKeyException::schema(),
            'com.amazonaws.iam#InvalidPublicKeyException' => InvalidPublicKeyException::schema(),
            'InvalidPublicKeyException' => InvalidPublicKeyException::schema(),
            'InvalidPublicKey' => InvalidPublicKeyException::schema(),
            'com.amazonaws.iam#LimitExceededException' => LimitExceededException::schema(),
            'LimitExceededException' => LimitExceededException::schema(),
            'LimitExceeded' => LimitExceededException::schema(),
            'com.amazonaws.iam#NoSuchEntityException' => NoSuchEntityException::schema(),
            'NoSuchEntityException' => NoSuchEntityException::schema(),
            'NoSuchEntity' => NoSuchEntityException::schema(),
            'com.amazonaws.iam#UnrecognizedPublicKeyEncodingException' => UnrecognizedPublicKeyEncodingException::schema(),
            'UnrecognizedPublicKeyEncodingException' => UnrecognizedPublicKeyEncodingException::schema(),
            'UnrecognizedPublicKeyEncoding' => UnrecognizedPublicKeyEncodingException::schema(),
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
