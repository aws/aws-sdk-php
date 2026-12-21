<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Operation;

use Aws\Services\Iam\Exception\ConcurrentModificationException;
use Aws\Services\Iam\Exception\EntityAlreadyExistsException;
use Aws\Services\Iam\Exception\IamException;
use Aws\Services\Iam\Exception\InvalidInputException;
use Aws\Services\Iam\Exception\LimitExceededException;
use Aws\Services\Iam\Exception\MalformedPolicyDocumentException;
use Aws\Services\Iam\Exception\NameConflictException;
use Aws\Services\Iam\Exception\NoSuchEntityException;
use Aws\Services\Iam\Exception\RoleModifiedException;
use Aws\Services\Iam\Exception\RoleTemplateDisabledException;
use Aws\Services\Iam\Exception\ServiceFailureException;
use Aws\Services\Iam\Input\AcquireRoleRequest;
use Aws\Services\Iam\Output\AcquireRoleResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Acquires an IAM role from the specified role template, creating the role if it does not already exist in the account.
 * The role takes its configuration—including its name, path, trust policy, inline and managed policies, permissions
 * boundary, tags, and maximum session duration—from the role template version that you specify. For more information
 * about roles, see IAM roles in the IAM User Guide. If the template version defines parameters, use the
 * ReplacementValues parameter to supply the values that the service substitutes into the role during creation.
 */
final class AcquireRoleOperation implements OperationInterface
{
    public const NAME = 'AcquireRole';
    public const ID = 'com.amazonaws.iam#AcquireRole';
    public const SERVICE_ID = 'com.amazonaws.iam#AWSIdentityManagementV20100508';
    public const INPUT_CLASS = AcquireRoleRequest::class;
    public const OUTPUT_CLASS = AcquireRoleResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.iam#ConcurrentModificationException' => 'com.amazonaws.iam#ConcurrentModificationException',
        'ConcurrentModificationException' => 'com.amazonaws.iam#ConcurrentModificationException',
        'ConcurrentModification' => 'com.amazonaws.iam#ConcurrentModificationException',
        'com.amazonaws.iam#EntityAlreadyExistsException' => 'com.amazonaws.iam#EntityAlreadyExistsException',
        'EntityAlreadyExistsException' => 'com.amazonaws.iam#EntityAlreadyExistsException',
        'EntityAlreadyExists' => 'com.amazonaws.iam#EntityAlreadyExistsException',
        'com.amazonaws.iam#InvalidInputException' => 'com.amazonaws.iam#InvalidInputException',
        'InvalidInputException' => 'com.amazonaws.iam#InvalidInputException',
        'InvalidInput' => 'com.amazonaws.iam#InvalidInputException',
        'com.amazonaws.iam#LimitExceededException' => 'com.amazonaws.iam#LimitExceededException',
        'LimitExceededException' => 'com.amazonaws.iam#LimitExceededException',
        'LimitExceeded' => 'com.amazonaws.iam#LimitExceededException',
        'com.amazonaws.iam#MalformedPolicyDocumentException' => 'com.amazonaws.iam#MalformedPolicyDocumentException',
        'MalformedPolicyDocumentException' => 'com.amazonaws.iam#MalformedPolicyDocumentException',
        'MalformedPolicyDocument' => 'com.amazonaws.iam#MalformedPolicyDocumentException',
        'com.amazonaws.iam#NameConflictException' => 'com.amazonaws.iam#NameConflictException',
        'NameConflictException' => 'com.amazonaws.iam#NameConflictException',
        'NameConflict' => 'com.amazonaws.iam#NameConflictException',
        'com.amazonaws.iam#NoSuchEntityException' => 'com.amazonaws.iam#NoSuchEntityException',
        'NoSuchEntityException' => 'com.amazonaws.iam#NoSuchEntityException',
        'NoSuchEntity' => 'com.amazonaws.iam#NoSuchEntityException',
        'com.amazonaws.iam#RoleModifiedException' => 'com.amazonaws.iam#RoleModifiedException',
        'RoleModifiedException' => 'com.amazonaws.iam#RoleModifiedException',
        'RoleModified' => 'com.amazonaws.iam#RoleModifiedException',
        'com.amazonaws.iam#RoleTemplateDisabledException' => 'com.amazonaws.iam#RoleTemplateDisabledException',
        'RoleTemplateDisabledException' => 'com.amazonaws.iam#RoleTemplateDisabledException',
        'RoleTemplateDisabled' => 'com.amazonaws.iam#RoleTemplateDisabledException',
        'com.amazonaws.iam#ServiceFailureException' => 'com.amazonaws.iam#ServiceFailureException',
        'ServiceFailureException' => 'com.amazonaws.iam#ServiceFailureException',
        'ServiceFailure' => 'com.amazonaws.iam#ServiceFailureException'
    ];
    public const TARGET = 'AcquireRole';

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
            id: 'com.amazonaws.iam#AcquireRole',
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
        return AcquireRoleRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return AcquireRoleResponse::schema();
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
            EntityAlreadyExistsException::schema(),
            InvalidInputException::schema(),
            LimitExceededException::schema(),
            MalformedPolicyDocumentException::schema(),
            NameConflictException::schema(),
            NoSuchEntityException::schema(),
            RoleModifiedException::schema(),
            RoleTemplateDisabledException::schema(),
            ServiceFailureException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return AcquireRoleRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return AcquireRoleResponse::fromMembers($members);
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
            'com.amazonaws.iam#EntityAlreadyExistsException' => EntityAlreadyExistsException::schema(),
            'EntityAlreadyExistsException' => EntityAlreadyExistsException::schema(),
            'EntityAlreadyExists' => EntityAlreadyExistsException::schema(),
            'com.amazonaws.iam#InvalidInputException' => InvalidInputException::schema(),
            'InvalidInputException' => InvalidInputException::schema(),
            'InvalidInput' => InvalidInputException::schema(),
            'com.amazonaws.iam#LimitExceededException' => LimitExceededException::schema(),
            'LimitExceededException' => LimitExceededException::schema(),
            'LimitExceeded' => LimitExceededException::schema(),
            'com.amazonaws.iam#MalformedPolicyDocumentException' => MalformedPolicyDocumentException::schema(),
            'MalformedPolicyDocumentException' => MalformedPolicyDocumentException::schema(),
            'MalformedPolicyDocument' => MalformedPolicyDocumentException::schema(),
            'com.amazonaws.iam#NameConflictException' => NameConflictException::schema(),
            'NameConflictException' => NameConflictException::schema(),
            'NameConflict' => NameConflictException::schema(),
            'com.amazonaws.iam#NoSuchEntityException' => NoSuchEntityException::schema(),
            'NoSuchEntityException' => NoSuchEntityException::schema(),
            'NoSuchEntity' => NoSuchEntityException::schema(),
            'com.amazonaws.iam#RoleModifiedException' => RoleModifiedException::schema(),
            'RoleModifiedException' => RoleModifiedException::schema(),
            'RoleModified' => RoleModifiedException::schema(),
            'com.amazonaws.iam#RoleTemplateDisabledException' => RoleTemplateDisabledException::schema(),
            'RoleTemplateDisabledException' => RoleTemplateDisabledException::schema(),
            'RoleTemplateDisabled' => RoleTemplateDisabledException::schema(),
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
