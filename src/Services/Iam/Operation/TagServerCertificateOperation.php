<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Operation;

use Aws\Services\Iam\Exception\ConcurrentModificationException;
use Aws\Services\Iam\Exception\IamException;
use Aws\Services\Iam\Exception\InvalidInputException;
use Aws\Services\Iam\Exception\LimitExceededException;
use Aws\Services\Iam\Exception\NoSuchEntityException;
use Aws\Services\Iam\Exception\ServiceFailureException;
use Aws\Services\Iam\Input\TagServerCertificateRequest;
use Aws\Services\Iam\Shape\Unit;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Adds one or more tags to an IAM server certificate. If a tag with the same key name already exists, then that tag is
 * overwritten with the new value. For certificates in a Region supported by Certificate Manager (ACM), we recommend
 * that you don't use IAM server certificates. Instead, use ACM to provision, manage, and deploy your server
 * certificates. For more information about IAM server certificates, Working with server certificates in the IAM User
 * Guide. A tag consists of a key name and an associated value. By assigning tags to your resources, you can do the
 * following: Administrative grouping and discovery - Attach tags to resources to aid in organization and search. For
 * example, you could search for all resources with the key name Project and the value MyImportantProject. Or search for
 * all resources with the key name Cost Center and the value 41200. Access control - Include tags in IAM user-based and
 * resource-based policies. You can use tags to restrict access to only a server certificate that has a specified tag
 * attached. For examples of policies that show how to use tags to control access, see Control access using IAM tags in
 * the IAM User Guide. Cost allocation - Use tags to help track which individuals and teams are using which Amazon Web
 * Services resources. If any one of the tags is invalid or if you exceed the allowed maximum number of tags, then the
 * entire request fails and the resource is not created. For more information about tagging, see Tagging IAM resources
 * in the IAM User Guide. Amazon Web Services always interprets the tag Value as a single string. If you need to store
 * an array, you can store comma-separated values in the string. However, you must interpret the value in your code.
 */
final class TagServerCertificateOperation implements OperationInterface
{
    public const NAME = 'TagServerCertificate';
    public const ID = 'com.amazonaws.iam#TagServerCertificate';
    public const SERVICE_ID = 'com.amazonaws.iam#AWSIdentityManagementV20100508';
    public const INPUT_CLASS = TagServerCertificateRequest::class;
    public const OUTPUT_CLASS = Unit::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.iam#ConcurrentModificationException' => 'com.amazonaws.iam#ConcurrentModificationException',
        'ConcurrentModificationException' => 'com.amazonaws.iam#ConcurrentModificationException',
        'ConcurrentModification' => 'com.amazonaws.iam#ConcurrentModificationException',
        'com.amazonaws.iam#InvalidInputException' => 'com.amazonaws.iam#InvalidInputException',
        'InvalidInputException' => 'com.amazonaws.iam#InvalidInputException',
        'InvalidInput' => 'com.amazonaws.iam#InvalidInputException',
        'com.amazonaws.iam#LimitExceededException' => 'com.amazonaws.iam#LimitExceededException',
        'LimitExceededException' => 'com.amazonaws.iam#LimitExceededException',
        'LimitExceeded' => 'com.amazonaws.iam#LimitExceededException',
        'com.amazonaws.iam#NoSuchEntityException' => 'com.amazonaws.iam#NoSuchEntityException',
        'NoSuchEntityException' => 'com.amazonaws.iam#NoSuchEntityException',
        'NoSuchEntity' => 'com.amazonaws.iam#NoSuchEntityException',
        'com.amazonaws.iam#ServiceFailureException' => 'com.amazonaws.iam#ServiceFailureException',
        'ServiceFailureException' => 'com.amazonaws.iam#ServiceFailureException',
        'ServiceFailure' => 'com.amazonaws.iam#ServiceFailureException'
    ];
    public const TARGET = 'TagServerCertificate';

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
            id: 'com.amazonaws.iam#TagServerCertificate',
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
        return TagServerCertificateRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return Unit::schema();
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
            InvalidInputException::schema(),
            LimitExceededException::schema(),
            NoSuchEntityException::schema(),
            ServiceFailureException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return TagServerCertificateRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return Unit::fromMembers($members);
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
            'com.amazonaws.iam#InvalidInputException' => InvalidInputException::schema(),
            'InvalidInputException' => InvalidInputException::schema(),
            'InvalidInput' => InvalidInputException::schema(),
            'com.amazonaws.iam#LimitExceededException' => LimitExceededException::schema(),
            'LimitExceededException' => LimitExceededException::schema(),
            'LimitExceeded' => LimitExceededException::schema(),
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
