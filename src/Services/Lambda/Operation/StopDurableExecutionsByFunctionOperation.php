<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Operation;

use Aws\Services\Lambda\Exception\InvalidParameterValueException;
use Aws\Services\Lambda\Exception\LambdaException;
use Aws\Services\Lambda\Exception\ResourceConflictException;
use Aws\Services\Lambda\Exception\ResourceNotFoundException;
use Aws\Services\Lambda\Exception\ServiceException;
use Aws\Services\Lambda\Exception\TooManyRequestsException;
use Aws\Services\Lambda\Input\StopDurableExecutionsByFunctionRequest;
use Aws\Services\Lambda\Output\StopDurableExecutionsByFunctionResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Starts a durable execution job that stops the durable executions of a Lambda durable function that match the filters.
 * Stopped executions change to STOPPED and can't be resumed. You get a job ID back right away. To track the job, call
 * GetDurableExecutionJob, and to stop it, call CancelDurableExecutionJob. To use this operation, you must also have
 * permission for lambda:StopDurableExecution on the function's durable executions, because the job stops each execution
 * by calling StopDurableExecution as you. If a stop request is denied or fails with an error that can't be retried, the
 * job fails, and FailureReason says why. Executions that the job already stopped stay stopped. For more information,
 * see Permissions for durable execution jobs. The job can miss an execution that changes status while the job runs, or
 * one that started shortly before the job and isn't listed yet. If matching executions remain after the job finishes,
 * start another job. A function version can have one active job (status IN_PROGRESS or CANCELLING), and a job that
 * covers all versions blocks every other job for the function. A conflicting request returns a
 * ResourceConflictException. An account can have up to 5 active jobs in each Amazon Web Services Region. Beyond that,
 * this operation returns a TooManyRequestsException with the reason ConcurrentJobLimitExceeded. Wait for a job to
 * finish, or cancel one, before you start another. For more information, see Stop job limits. For more information, see
 * Stopping executions in bulk.
 */
final class StopDurableExecutionsByFunctionOperation implements OperationInterface
{
    public const NAME = 'StopDurableExecutionsByFunction';
    public const ID = 'com.amazonaws.lambda#StopDurableExecutionsByFunction';
    public const SERVICE_ID = 'com.amazonaws.lambda#AWSGirApiService';
    public const INPUT_CLASS = StopDurableExecutionsByFunctionRequest::class;
    public const OUTPUT_CLASS = StopDurableExecutionsByFunctionResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.lambda#InvalidParameterValueException' => 'com.amazonaws.lambda#InvalidParameterValueException',
        'InvalidParameterValueException' => 'com.amazonaws.lambda#InvalidParameterValueException',
        'com.amazonaws.lambda#ResourceConflictException' => 'com.amazonaws.lambda#ResourceConflictException',
        'ResourceConflictException' => 'com.amazonaws.lambda#ResourceConflictException',
        'com.amazonaws.lambda#ResourceNotFoundException' => 'com.amazonaws.lambda#ResourceNotFoundException',
        'ResourceNotFoundException' => 'com.amazonaws.lambda#ResourceNotFoundException',
        'com.amazonaws.lambda#ServiceException' => 'com.amazonaws.lambda#ServiceException',
        'ServiceException' => 'com.amazonaws.lambda#ServiceException',
        'com.amazonaws.lambda#TooManyRequestsException' => 'com.amazonaws.lambda#TooManyRequestsException',
        'TooManyRequestsException' => 'com.amazonaws.lambda#TooManyRequestsException'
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
            id: 'com.amazonaws.lambda#StopDurableExecutionsByFunction',
            type: ShapeType::Operation,
            traits: [
                Schema::T_HTTP => [
                    'method' => 'POST',
                    'uri' => '/2025-12-01/functions/{FunctionName}/durable-executions/stop',
                    'code' => 200,
                    'pathSegments' => [['/2025-12-01/functions/', null, false], [null, 0, false], ['/durable-executions/stop', null, false]]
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
        return StopDurableExecutionsByFunctionRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return StopDurableExecutionsByFunctionResponse::schema();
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
            InvalidParameterValueException::schema(),
            ResourceConflictException::schema(),
            ResourceNotFoundException::schema(),
            ServiceException::schema(),
            TooManyRequestsException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return StopDurableExecutionsByFunctionRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return StopDurableExecutionsByFunctionResponse::fromMembers($members);
    }

    public function getRequestTarget(): ?string
    {
        return null;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
            'com.amazonaws.lambda#InvalidParameterValueException' => InvalidParameterValueException::schema(),
            'InvalidParameterValueException' => InvalidParameterValueException::schema(),
            'com.amazonaws.lambda#ResourceConflictException' => ResourceConflictException::schema(),
            'ResourceConflictException' => ResourceConflictException::schema(),
            'com.amazonaws.lambda#ResourceNotFoundException' => ResourceNotFoundException::schema(),
            'ResourceNotFoundException' => ResourceNotFoundException::schema(),
            'com.amazonaws.lambda#ServiceException' => ServiceException::schema(),
            'ServiceException' => ServiceException::schema(),
            'com.amazonaws.lambda#TooManyRequestsException' => TooManyRequestsException::schema(),
            'TooManyRequestsException' => TooManyRequestsException::schema(),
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
