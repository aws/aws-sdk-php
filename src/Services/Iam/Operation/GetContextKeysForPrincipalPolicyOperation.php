<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Operation;

use Aws\Services\Iam\Exception\IamException;
use Aws\Services\Iam\Exception\InvalidInputException;
use Aws\Services\Iam\Exception\NoSuchEntityException;
use Aws\Services\Iam\Input\GetContextKeysForPrincipalPolicyRequest;
use Aws\Services\Iam\Output\GetContextKeysForPolicyResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Gets a list of all of the context keys referenced in all the IAM policies that are attached to the specified IAM
 * entity. The entity can be an IAM user, group, or role. If you specify a user, then the request also includes all of
 * the policies attached to groups that the user is a member of. You can optionally include a list of one or more
 * additional policies, specified as strings. If you want to include only a list of policies by string, use
 * GetContextKeysForCustomPolicy instead. Note: This operation discloses information about the permissions granted to
 * other users. If you do not want users to see other user's permissions, then consider allowing them to use
 * GetContextKeysForCustomPolicy instead. Context keys are variables maintained by Amazon Web Services and its services
 * that provide details about the context of an API query request. Context keys can be evaluated by testing against a
 * value in an IAM policy. Use GetContextKeysForPrincipalPolicy to understand what key names and values you must supply
 * when you call SimulatePrincipalPolicy. This operation doesn't return context keys referenced by service control
 * policies (SCPs). Only context keys referenced by the identity-based policies attached to the specified entity, and
 * any additional policies that you provide, are included.
 */
final class GetContextKeysForPrincipalPolicyOperation implements OperationInterface
{
    public const NAME = 'GetContextKeysForPrincipalPolicy';
    public const ID = 'com.amazonaws.iam#GetContextKeysForPrincipalPolicy';
    public const SERVICE_ID = 'com.amazonaws.iam#AWSIdentityManagementV20100508';
    public const INPUT_CLASS = GetContextKeysForPrincipalPolicyRequest::class;
    public const OUTPUT_CLASS = GetContextKeysForPolicyResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.iam#InvalidInputException' => 'com.amazonaws.iam#InvalidInputException',
        'InvalidInputException' => 'com.amazonaws.iam#InvalidInputException',
        'InvalidInput' => 'com.amazonaws.iam#InvalidInputException',
        'com.amazonaws.iam#NoSuchEntityException' => 'com.amazonaws.iam#NoSuchEntityException',
        'NoSuchEntityException' => 'com.amazonaws.iam#NoSuchEntityException',
        'NoSuchEntity' => 'com.amazonaws.iam#NoSuchEntityException'
    ];
    public const TARGET = 'GetContextKeysForPrincipalPolicy';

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
            id: 'com.amazonaws.iam#GetContextKeysForPrincipalPolicy',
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
        return GetContextKeysForPrincipalPolicyRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return GetContextKeysForPolicyResponse::schema();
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
            InvalidInputException::schema(),
            NoSuchEntityException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return GetContextKeysForPrincipalPolicyRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return GetContextKeysForPolicyResponse::fromMembers($members);
    }

    public function getRequestTarget(): string
    {
        return self::TARGET;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
            'com.amazonaws.iam#InvalidInputException' => InvalidInputException::schema(),
            'InvalidInputException' => InvalidInputException::schema(),
            'InvalidInput' => InvalidInputException::schema(),
            'com.amazonaws.iam#NoSuchEntityException' => NoSuchEntityException::schema(),
            'NoSuchEntityException' => NoSuchEntityException::schema(),
            'NoSuchEntity' => NoSuchEntityException::schema(),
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
