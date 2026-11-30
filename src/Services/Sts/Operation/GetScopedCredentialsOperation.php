<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Operation;

use Aws\Services\Sts\Exception\InsufficientSessionLifetimeException;
use Aws\Services\Sts\Exception\InvalidSubjectCredentialsException;
use Aws\Services\Sts\Exception\MalformedPolicyDocumentException;
use Aws\Services\Sts\Exception\PackedPolicyTooLargeException;
use Aws\Services\Sts\Exception\StsException;
use Aws\Services\Sts\Input\GetScopedCredentialsRequest;
use Aws\Services\Sts\Output\GetScopedCredentialsResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Returns a set of temporary security credentials that are scoped down from the caller's existing temporary security
 * credentials. GetScopedCredentials preserves the caller's identity while narrowing the permissions and optionally
 * shortening the session lifetime. For a comparison of GetScopedCredentials with the other API operations that produce
 * temporary security credentials, see Requesting Temporary Security Credentials and Compare STS credentials in the IAM
 * User Guide. Credential requirements You can only call GetScopedCredentials with temporary security credentials, for
 * example, credentials from an assumed role or a federated session. You cannot call it with IAM user credentials or
 * root credentials. If you want to scope down IAM user credentials, first call GetSessionToken to get temporary
 * security credentials, and then call GetScopedCredentials with those credentials. The GetScopedCredentials API is not
 * available on the STS Global endpoint.
 */
final class GetScopedCredentialsOperation implements OperationInterface
{
    public const NAME = 'GetScopedCredentials';
    public const ID = 'com.amazonaws.sts#GetScopedCredentials';
    public const SERVICE_ID = 'com.amazonaws.sts#AWSSecurityTokenServiceV20110615';
    public const INPUT_CLASS = GetScopedCredentialsRequest::class;
    public const OUTPUT_CLASS = GetScopedCredentialsResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4',
        'aws.auth#sigv4a'
    ];
    public const ERRORS = [
        'com.amazonaws.sts#InsufficientSessionLifetimeException' => 'com.amazonaws.sts#InsufficientSessionLifetimeException',
        'InsufficientSessionLifetimeException' => 'com.amazonaws.sts#InsufficientSessionLifetimeException',
        'InsufficientSessionLifetime' => 'com.amazonaws.sts#InsufficientSessionLifetimeException',
        'com.amazonaws.sts#InvalidSubjectCredentialsException' => 'com.amazonaws.sts#InvalidSubjectCredentialsException',
        'InvalidSubjectCredentialsException' => 'com.amazonaws.sts#InvalidSubjectCredentialsException',
        'InvalidSubjectCredentials' => 'com.amazonaws.sts#InvalidSubjectCredentialsException',
        'com.amazonaws.sts#MalformedPolicyDocumentException' => 'com.amazonaws.sts#MalformedPolicyDocumentException',
        'MalformedPolicyDocumentException' => 'com.amazonaws.sts#MalformedPolicyDocumentException',
        'MalformedPolicyDocument' => 'com.amazonaws.sts#MalformedPolicyDocumentException',
        'com.amazonaws.sts#PackedPolicyTooLargeException' => 'com.amazonaws.sts#PackedPolicyTooLargeException',
        'PackedPolicyTooLargeException' => 'com.amazonaws.sts#PackedPolicyTooLargeException',
        'PackedPolicyTooLarge' => 'com.amazonaws.sts#PackedPolicyTooLargeException'
    ];
    public const TARGET = 'GetScopedCredentials';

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
        return StsException::class;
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
            id: 'com.amazonaws.sts#GetScopedCredentials',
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
        return GetScopedCredentialsRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return GetScopedCredentialsResponse::schema();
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
            InsufficientSessionLifetimeException::schema(),
            InvalidSubjectCredentialsException::schema(),
            MalformedPolicyDocumentException::schema(),
            PackedPolicyTooLargeException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return GetScopedCredentialsRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return GetScopedCredentialsResponse::fromMembers($members);
    }

    public function getRequestTarget(): string
    {
        return self::TARGET;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
            'com.amazonaws.sts#InsufficientSessionLifetimeException' => InsufficientSessionLifetimeException::schema(),
            'InsufficientSessionLifetimeException' => InsufficientSessionLifetimeException::schema(),
            'InsufficientSessionLifetime' => InsufficientSessionLifetimeException::schema(),
            'com.amazonaws.sts#InvalidSubjectCredentialsException' => InvalidSubjectCredentialsException::schema(),
            'InvalidSubjectCredentialsException' => InvalidSubjectCredentialsException::schema(),
            'InvalidSubjectCredentials' => InvalidSubjectCredentialsException::schema(),
            'com.amazonaws.sts#MalformedPolicyDocumentException' => MalformedPolicyDocumentException::schema(),
            'MalformedPolicyDocumentException' => MalformedPolicyDocumentException::schema(),
            'MalformedPolicyDocument' => MalformedPolicyDocumentException::schema(),
            'com.amazonaws.sts#PackedPolicyTooLargeException' => PackedPolicyTooLargeException::schema(),
            'PackedPolicyTooLargeException' => PackedPolicyTooLargeException::schema(),
            'PackedPolicyTooLarge' => PackedPolicyTooLargeException::schema(),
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
