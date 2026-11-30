<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Operation;

use Aws\Services\Lambda\Exception\CodeArtifactUserDeletedException;
use Aws\Services\Lambda\Exception\CodeArtifactUserFailedException;
use Aws\Services\Lambda\Exception\CodeArtifactUserPendingException;
use Aws\Services\Lambda\Exception\EC2AccessDeniedException;
use Aws\Services\Lambda\Exception\EC2ThrottledException;
use Aws\Services\Lambda\Exception\EC2UnexpectedException;
use Aws\Services\Lambda\Exception\EFSIOException;
use Aws\Services\Lambda\Exception\EFSMountConnectivityException;
use Aws\Services\Lambda\Exception\EFSMountFailureException;
use Aws\Services\Lambda\Exception\EFSMountTimeoutException;
use Aws\Services\Lambda\Exception\ENILimitReachedException;
use Aws\Services\Lambda\Exception\InvalidParameterValueException;
use Aws\Services\Lambda\Exception\InvalidRequestContentException;
use Aws\Services\Lambda\Exception\InvalidRuntimeException;
use Aws\Services\Lambda\Exception\InvalidSecurityGroupIDException;
use Aws\Services\Lambda\Exception\InvalidSubnetIDException;
use Aws\Services\Lambda\Exception\InvalidZipFileException;
use Aws\Services\Lambda\Exception\KMSAccessDeniedException;
use Aws\Services\Lambda\Exception\KMSDisabledException;
use Aws\Services\Lambda\Exception\KMSInvalidStateException;
use Aws\Services\Lambda\Exception\KMSNotFoundException;
use Aws\Services\Lambda\Exception\LambdaException;
use Aws\Services\Lambda\Exception\NoPublishedVersionException;
use Aws\Services\Lambda\Exception\RecursiveInvocationException;
use Aws\Services\Lambda\Exception\RequestTooLargeException;
use Aws\Services\Lambda\Exception\ResourceConflictException;
use Aws\Services\Lambda\Exception\ResourceNotFoundException;
use Aws\Services\Lambda\Exception\ResourceNotReadyException;
use Aws\Services\Lambda\Exception\RuntimeAliasDeletedException;
use Aws\Services\Lambda\Exception\RuntimeVersionDeletedException;
use Aws\Services\Lambda\Exception\S3FilesMountConnectivityException;
use Aws\Services\Lambda\Exception\S3FilesMountFailureException;
use Aws\Services\Lambda\Exception\S3FilesMountTimeoutException;
use Aws\Services\Lambda\Exception\SerializedRequestEntityTooLargeException;
use Aws\Services\Lambda\Exception\ServiceException;
use Aws\Services\Lambda\Exception\ServiceQuotaExceededException;
use Aws\Services\Lambda\Exception\SnapStartException;
use Aws\Services\Lambda\Exception\SnapStartNotReadyException;
use Aws\Services\Lambda\Exception\SnapStartRegenerationFailureException;
use Aws\Services\Lambda\Exception\SnapStartTimeoutException;
use Aws\Services\Lambda\Exception\SubnetIPAddressLimitReachedException;
use Aws\Services\Lambda\Exception\TooManyRequestsException;
use Aws\Services\Lambda\Exception\UnsupportedMediaTypeException;
use Aws\Services\Lambda\Input\InvokeWithResponseStreamRequest;
use Aws\Services\Lambda\Output\InvokeWithResponseStreamResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Configure your Lambda Event Functions to stream response payloads back to clients. For more information, see
 * Configuring a Lambda function to stream responses. This operation requires permission for the lambda:InvokeFunction
 * action. For details on how to set up permissions for cross-account invocations, see Granting function access to other
 * accounts.
 */
final class InvokeWithResponseStreamOperation implements OperationInterface
{
    public const NAME = 'InvokeWithResponseStream';
    public const ID = 'com.amazonaws.lambda#InvokeWithResponseStream';
    public const SERVICE_ID = 'com.amazonaws.lambda#AWSGirApiService';
    public const INPUT_CLASS = InvokeWithResponseStreamRequest::class;
    public const OUTPUT_CLASS = InvokeWithResponseStreamResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.lambda#CodeArtifactUserDeletedException' => 'com.amazonaws.lambda#CodeArtifactUserDeletedException',
        'CodeArtifactUserDeletedException' => 'com.amazonaws.lambda#CodeArtifactUserDeletedException',
        'com.amazonaws.lambda#CodeArtifactUserFailedException' => 'com.amazonaws.lambda#CodeArtifactUserFailedException',
        'CodeArtifactUserFailedException' => 'com.amazonaws.lambda#CodeArtifactUserFailedException',
        'com.amazonaws.lambda#CodeArtifactUserPendingException' => 'com.amazonaws.lambda#CodeArtifactUserPendingException',
        'CodeArtifactUserPendingException' => 'com.amazonaws.lambda#CodeArtifactUserPendingException',
        'com.amazonaws.lambda#EC2AccessDeniedException' => 'com.amazonaws.lambda#EC2AccessDeniedException',
        'EC2AccessDeniedException' => 'com.amazonaws.lambda#EC2AccessDeniedException',
        'com.amazonaws.lambda#EC2ThrottledException' => 'com.amazonaws.lambda#EC2ThrottledException',
        'EC2ThrottledException' => 'com.amazonaws.lambda#EC2ThrottledException',
        'com.amazonaws.lambda#EC2UnexpectedException' => 'com.amazonaws.lambda#EC2UnexpectedException',
        'EC2UnexpectedException' => 'com.amazonaws.lambda#EC2UnexpectedException',
        'com.amazonaws.lambda#EFSIOException' => 'com.amazonaws.lambda#EFSIOException',
        'EFSIOException' => 'com.amazonaws.lambda#EFSIOException',
        'com.amazonaws.lambda#EFSMountConnectivityException' => 'com.amazonaws.lambda#EFSMountConnectivityException',
        'EFSMountConnectivityException' => 'com.amazonaws.lambda#EFSMountConnectivityException',
        'com.amazonaws.lambda#EFSMountFailureException' => 'com.amazonaws.lambda#EFSMountFailureException',
        'EFSMountFailureException' => 'com.amazonaws.lambda#EFSMountFailureException',
        'com.amazonaws.lambda#EFSMountTimeoutException' => 'com.amazonaws.lambda#EFSMountTimeoutException',
        'EFSMountTimeoutException' => 'com.amazonaws.lambda#EFSMountTimeoutException',
        'com.amazonaws.lambda#ENILimitReachedException' => 'com.amazonaws.lambda#ENILimitReachedException',
        'ENILimitReachedException' => 'com.amazonaws.lambda#ENILimitReachedException',
        'com.amazonaws.lambda#InvalidParameterValueException' => 'com.amazonaws.lambda#InvalidParameterValueException',
        'InvalidParameterValueException' => 'com.amazonaws.lambda#InvalidParameterValueException',
        'com.amazonaws.lambda#InvalidRequestContentException' => 'com.amazonaws.lambda#InvalidRequestContentException',
        'InvalidRequestContentException' => 'com.amazonaws.lambda#InvalidRequestContentException',
        'com.amazonaws.lambda#InvalidRuntimeException' => 'com.amazonaws.lambda#InvalidRuntimeException',
        'InvalidRuntimeException' => 'com.amazonaws.lambda#InvalidRuntimeException',
        'com.amazonaws.lambda#InvalidSecurityGroupIDException' => 'com.amazonaws.lambda#InvalidSecurityGroupIDException',
        'InvalidSecurityGroupIDException' => 'com.amazonaws.lambda#InvalidSecurityGroupIDException',
        'com.amazonaws.lambda#InvalidSubnetIDException' => 'com.amazonaws.lambda#InvalidSubnetIDException',
        'InvalidSubnetIDException' => 'com.amazonaws.lambda#InvalidSubnetIDException',
        'com.amazonaws.lambda#InvalidZipFileException' => 'com.amazonaws.lambda#InvalidZipFileException',
        'InvalidZipFileException' => 'com.amazonaws.lambda#InvalidZipFileException',
        'com.amazonaws.lambda#KMSAccessDeniedException' => 'com.amazonaws.lambda#KMSAccessDeniedException',
        'KMSAccessDeniedException' => 'com.amazonaws.lambda#KMSAccessDeniedException',
        'com.amazonaws.lambda#KMSDisabledException' => 'com.amazonaws.lambda#KMSDisabledException',
        'KMSDisabledException' => 'com.amazonaws.lambda#KMSDisabledException',
        'com.amazonaws.lambda#KMSInvalidStateException' => 'com.amazonaws.lambda#KMSInvalidStateException',
        'KMSInvalidStateException' => 'com.amazonaws.lambda#KMSInvalidStateException',
        'com.amazonaws.lambda#KMSNotFoundException' => 'com.amazonaws.lambda#KMSNotFoundException',
        'KMSNotFoundException' => 'com.amazonaws.lambda#KMSNotFoundException',
        'com.amazonaws.lambda#NoPublishedVersionException' => 'com.amazonaws.lambda#NoPublishedVersionException',
        'NoPublishedVersionException' => 'com.amazonaws.lambda#NoPublishedVersionException',
        'com.amazonaws.lambda#RecursiveInvocationException' => 'com.amazonaws.lambda#RecursiveInvocationException',
        'RecursiveInvocationException' => 'com.amazonaws.lambda#RecursiveInvocationException',
        'com.amazonaws.lambda#RequestTooLargeException' => 'com.amazonaws.lambda#RequestTooLargeException',
        'RequestTooLargeException' => 'com.amazonaws.lambda#RequestTooLargeException',
        'com.amazonaws.lambda#ResourceConflictException' => 'com.amazonaws.lambda#ResourceConflictException',
        'ResourceConflictException' => 'com.amazonaws.lambda#ResourceConflictException',
        'com.amazonaws.lambda#ResourceNotFoundException' => 'com.amazonaws.lambda#ResourceNotFoundException',
        'ResourceNotFoundException' => 'com.amazonaws.lambda#ResourceNotFoundException',
        'com.amazonaws.lambda#ResourceNotReadyException' => 'com.amazonaws.lambda#ResourceNotReadyException',
        'ResourceNotReadyException' => 'com.amazonaws.lambda#ResourceNotReadyException',
        'com.amazonaws.lambda#RuntimeAliasDeletedException' => 'com.amazonaws.lambda#RuntimeAliasDeletedException',
        'RuntimeAliasDeletedException' => 'com.amazonaws.lambda#RuntimeAliasDeletedException',
        'com.amazonaws.lambda#RuntimeVersionDeletedException' => 'com.amazonaws.lambda#RuntimeVersionDeletedException',
        'RuntimeVersionDeletedException' => 'com.amazonaws.lambda#RuntimeVersionDeletedException',
        'com.amazonaws.lambda#S3FilesMountConnectivityException' => 'com.amazonaws.lambda#S3FilesMountConnectivityException',
        'S3FilesMountConnectivityException' => 'com.amazonaws.lambda#S3FilesMountConnectivityException',
        'com.amazonaws.lambda#S3FilesMountFailureException' => 'com.amazonaws.lambda#S3FilesMountFailureException',
        'S3FilesMountFailureException' => 'com.amazonaws.lambda#S3FilesMountFailureException',
        'com.amazonaws.lambda#S3FilesMountTimeoutException' => 'com.amazonaws.lambda#S3FilesMountTimeoutException',
        'S3FilesMountTimeoutException' => 'com.amazonaws.lambda#S3FilesMountTimeoutException',
        'com.amazonaws.lambda#SerializedRequestEntityTooLargeException' => 'com.amazonaws.lambda#SerializedRequestEntityTooLargeException',
        'SerializedRequestEntityTooLargeException' => 'com.amazonaws.lambda#SerializedRequestEntityTooLargeException',
        'com.amazonaws.lambda#ServiceException' => 'com.amazonaws.lambda#ServiceException',
        'ServiceException' => 'com.amazonaws.lambda#ServiceException',
        'com.amazonaws.lambda#ServiceQuotaExceededException' => 'com.amazonaws.lambda#ServiceQuotaExceededException',
        'ServiceQuotaExceededException' => 'com.amazonaws.lambda#ServiceQuotaExceededException',
        'com.amazonaws.lambda#SnapStartException' => 'com.amazonaws.lambda#SnapStartException',
        'SnapStartException' => 'com.amazonaws.lambda#SnapStartException',
        'com.amazonaws.lambda#SnapStartNotReadyException' => 'com.amazonaws.lambda#SnapStartNotReadyException',
        'SnapStartNotReadyException' => 'com.amazonaws.lambda#SnapStartNotReadyException',
        'com.amazonaws.lambda#SnapStartRegenerationFailureException' => 'com.amazonaws.lambda#SnapStartRegenerationFailureException',
        'SnapStartRegenerationFailureException' => 'com.amazonaws.lambda#SnapStartRegenerationFailureException',
        'com.amazonaws.lambda#SnapStartTimeoutException' => 'com.amazonaws.lambda#SnapStartTimeoutException',
        'SnapStartTimeoutException' => 'com.amazonaws.lambda#SnapStartTimeoutException',
        'com.amazonaws.lambda#SubnetIPAddressLimitReachedException' => 'com.amazonaws.lambda#SubnetIPAddressLimitReachedException',
        'SubnetIPAddressLimitReachedException' => 'com.amazonaws.lambda#SubnetIPAddressLimitReachedException',
        'com.amazonaws.lambda#TooManyRequestsException' => 'com.amazonaws.lambda#TooManyRequestsException',
        'TooManyRequestsException' => 'com.amazonaws.lambda#TooManyRequestsException',
        'com.amazonaws.lambda#UnsupportedMediaTypeException' => 'com.amazonaws.lambda#UnsupportedMediaTypeException',
        'UnsupportedMediaTypeException' => 'com.amazonaws.lambda#UnsupportedMediaTypeException'
    ];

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
        return LambdaException::class;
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
            id: 'com.amazonaws.lambda#InvokeWithResponseStream',
            type: ShapeType::Operation,
            traits: [
                Schema::T_HTTP => [
                    'method' => 'POST',
                    'uri' => '/2021-11-15/functions/{FunctionName}/response-streaming-invocations',
                    'code' => 200,
                    'pathSegments' => [['/2021-11-15/functions/', null, false], [null, 0, false], ['/response-streaming-invocations', null, false]]
                ],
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
        return InvokeWithResponseStreamRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return InvokeWithResponseStreamResponse::schema();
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
            CodeArtifactUserDeletedException::schema(),
            CodeArtifactUserFailedException::schema(),
            CodeArtifactUserPendingException::schema(),
            EC2AccessDeniedException::schema(),
            EC2ThrottledException::schema(),
            EC2UnexpectedException::schema(),
            EFSIOException::schema(),
            EFSMountConnectivityException::schema(),
            EFSMountFailureException::schema(),
            EFSMountTimeoutException::schema(),
            ENILimitReachedException::schema(),
            InvalidParameterValueException::schema(),
            InvalidRequestContentException::schema(),
            InvalidRuntimeException::schema(),
            InvalidSecurityGroupIDException::schema(),
            InvalidSubnetIDException::schema(),
            InvalidZipFileException::schema(),
            KMSAccessDeniedException::schema(),
            KMSDisabledException::schema(),
            KMSInvalidStateException::schema(),
            KMSNotFoundException::schema(),
            NoPublishedVersionException::schema(),
            RecursiveInvocationException::schema(),
            RequestTooLargeException::schema(),
            ResourceConflictException::schema(),
            ResourceNotFoundException::schema(),
            ResourceNotReadyException::schema(),
            RuntimeAliasDeletedException::schema(),
            RuntimeVersionDeletedException::schema(),
            S3FilesMountConnectivityException::schema(),
            S3FilesMountFailureException::schema(),
            S3FilesMountTimeoutException::schema(),
            SerializedRequestEntityTooLargeException::schema(),
            ServiceException::schema(),
            ServiceQuotaExceededException::schema(),
            SnapStartException::schema(),
            SnapStartNotReadyException::schema(),
            SnapStartRegenerationFailureException::schema(),
            SnapStartTimeoutException::schema(),
            SubnetIPAddressLimitReachedException::schema(),
            TooManyRequestsException::schema(),
            UnsupportedMediaTypeException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return InvokeWithResponseStreamRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return InvokeWithResponseStreamResponse::fromMembers($members);
    }

    public function getRequestTarget(): ?string
    {
        return null;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
            'com.amazonaws.lambda#CodeArtifactUserDeletedException' => CodeArtifactUserDeletedException::schema(),
            'CodeArtifactUserDeletedException' => CodeArtifactUserDeletedException::schema(),
            'com.amazonaws.lambda#CodeArtifactUserFailedException' => CodeArtifactUserFailedException::schema(),
            'CodeArtifactUserFailedException' => CodeArtifactUserFailedException::schema(),
            'com.amazonaws.lambda#CodeArtifactUserPendingException' => CodeArtifactUserPendingException::schema(),
            'CodeArtifactUserPendingException' => CodeArtifactUserPendingException::schema(),
            'com.amazonaws.lambda#EC2AccessDeniedException' => EC2AccessDeniedException::schema(),
            'EC2AccessDeniedException' => EC2AccessDeniedException::schema(),
            'com.amazonaws.lambda#EC2ThrottledException' => EC2ThrottledException::schema(),
            'EC2ThrottledException' => EC2ThrottledException::schema(),
            'com.amazonaws.lambda#EC2UnexpectedException' => EC2UnexpectedException::schema(),
            'EC2UnexpectedException' => EC2UnexpectedException::schema(),
            'com.amazonaws.lambda#EFSIOException' => EFSIOException::schema(),
            'EFSIOException' => EFSIOException::schema(),
            'com.amazonaws.lambda#EFSMountConnectivityException' => EFSMountConnectivityException::schema(),
            'EFSMountConnectivityException' => EFSMountConnectivityException::schema(),
            'com.amazonaws.lambda#EFSMountFailureException' => EFSMountFailureException::schema(),
            'EFSMountFailureException' => EFSMountFailureException::schema(),
            'com.amazonaws.lambda#EFSMountTimeoutException' => EFSMountTimeoutException::schema(),
            'EFSMountTimeoutException' => EFSMountTimeoutException::schema(),
            'com.amazonaws.lambda#ENILimitReachedException' => ENILimitReachedException::schema(),
            'ENILimitReachedException' => ENILimitReachedException::schema(),
            'com.amazonaws.lambda#InvalidParameterValueException' => InvalidParameterValueException::schema(),
            'InvalidParameterValueException' => InvalidParameterValueException::schema(),
            'com.amazonaws.lambda#InvalidRequestContentException' => InvalidRequestContentException::schema(),
            'InvalidRequestContentException' => InvalidRequestContentException::schema(),
            'com.amazonaws.lambda#InvalidRuntimeException' => InvalidRuntimeException::schema(),
            'InvalidRuntimeException' => InvalidRuntimeException::schema(),
            'com.amazonaws.lambda#InvalidSecurityGroupIDException' => InvalidSecurityGroupIDException::schema(),
            'InvalidSecurityGroupIDException' => InvalidSecurityGroupIDException::schema(),
            'com.amazonaws.lambda#InvalidSubnetIDException' => InvalidSubnetIDException::schema(),
            'InvalidSubnetIDException' => InvalidSubnetIDException::schema(),
            'com.amazonaws.lambda#InvalidZipFileException' => InvalidZipFileException::schema(),
            'InvalidZipFileException' => InvalidZipFileException::schema(),
            'com.amazonaws.lambda#KMSAccessDeniedException' => KMSAccessDeniedException::schema(),
            'KMSAccessDeniedException' => KMSAccessDeniedException::schema(),
            'com.amazonaws.lambda#KMSDisabledException' => KMSDisabledException::schema(),
            'KMSDisabledException' => KMSDisabledException::schema(),
            'com.amazonaws.lambda#KMSInvalidStateException' => KMSInvalidStateException::schema(),
            'KMSInvalidStateException' => KMSInvalidStateException::schema(),
            'com.amazonaws.lambda#KMSNotFoundException' => KMSNotFoundException::schema(),
            'KMSNotFoundException' => KMSNotFoundException::schema(),
            'com.amazonaws.lambda#NoPublishedVersionException' => NoPublishedVersionException::schema(),
            'NoPublishedVersionException' => NoPublishedVersionException::schema(),
            'com.amazonaws.lambda#RecursiveInvocationException' => RecursiveInvocationException::schema(),
            'RecursiveInvocationException' => RecursiveInvocationException::schema(),
            'com.amazonaws.lambda#RequestTooLargeException' => RequestTooLargeException::schema(),
            'RequestTooLargeException' => RequestTooLargeException::schema(),
            'com.amazonaws.lambda#ResourceConflictException' => ResourceConflictException::schema(),
            'ResourceConflictException' => ResourceConflictException::schema(),
            'com.amazonaws.lambda#ResourceNotFoundException' => ResourceNotFoundException::schema(),
            'ResourceNotFoundException' => ResourceNotFoundException::schema(),
            'com.amazonaws.lambda#ResourceNotReadyException' => ResourceNotReadyException::schema(),
            'ResourceNotReadyException' => ResourceNotReadyException::schema(),
            'com.amazonaws.lambda#RuntimeAliasDeletedException' => RuntimeAliasDeletedException::schema(),
            'RuntimeAliasDeletedException' => RuntimeAliasDeletedException::schema(),
            'com.amazonaws.lambda#RuntimeVersionDeletedException' => RuntimeVersionDeletedException::schema(),
            'RuntimeVersionDeletedException' => RuntimeVersionDeletedException::schema(),
            'com.amazonaws.lambda#S3FilesMountConnectivityException' => S3FilesMountConnectivityException::schema(),
            'S3FilesMountConnectivityException' => S3FilesMountConnectivityException::schema(),
            'com.amazonaws.lambda#S3FilesMountFailureException' => S3FilesMountFailureException::schema(),
            'S3FilesMountFailureException' => S3FilesMountFailureException::schema(),
            'com.amazonaws.lambda#S3FilesMountTimeoutException' => S3FilesMountTimeoutException::schema(),
            'S3FilesMountTimeoutException' => S3FilesMountTimeoutException::schema(),
            'com.amazonaws.lambda#SerializedRequestEntityTooLargeException' => SerializedRequestEntityTooLargeException::schema(),
            'SerializedRequestEntityTooLargeException' => SerializedRequestEntityTooLargeException::schema(),
            'com.amazonaws.lambda#ServiceException' => ServiceException::schema(),
            'ServiceException' => ServiceException::schema(),
            'com.amazonaws.lambda#ServiceQuotaExceededException' => ServiceQuotaExceededException::schema(),
            'ServiceQuotaExceededException' => ServiceQuotaExceededException::schema(),
            'com.amazonaws.lambda#SnapStartException' => SnapStartException::schema(),
            'SnapStartException' => SnapStartException::schema(),
            'com.amazonaws.lambda#SnapStartNotReadyException' => SnapStartNotReadyException::schema(),
            'SnapStartNotReadyException' => SnapStartNotReadyException::schema(),
            'com.amazonaws.lambda#SnapStartRegenerationFailureException' => SnapStartRegenerationFailureException::schema(),
            'SnapStartRegenerationFailureException' => SnapStartRegenerationFailureException::schema(),
            'com.amazonaws.lambda#SnapStartTimeoutException' => SnapStartTimeoutException::schema(),
            'SnapStartTimeoutException' => SnapStartTimeoutException::schema(),
            'com.amazonaws.lambda#SubnetIPAddressLimitReachedException' => SubnetIPAddressLimitReachedException::schema(),
            'SubnetIPAddressLimitReachedException' => SubnetIPAddressLimitReachedException::schema(),
            'com.amazonaws.lambda#TooManyRequestsException' => TooManyRequestsException::schema(),
            'TooManyRequestsException' => TooManyRequestsException::schema(),
            'com.amazonaws.lambda#UnsupportedMediaTypeException' => UnsupportedMediaTypeException::schema(),
            'UnsupportedMediaTypeException' => UnsupportedMediaTypeException::schema(),
            default => null
        };
    }

    public function getInputStreamMember(): ?Schema
    {
        return null;
    }

    public function getOutputStreamMember(): Schema
    {
        return InvokeWithResponseStreamResponse::schema()->getMembersByIndex()[2];
    }
}
