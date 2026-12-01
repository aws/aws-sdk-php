<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\ReplaceImageCriteriaInAllowedImagesSettingsRequest;
use Aws\Services\Ec2\Output\ReplaceImageCriteriaInAllowedImagesSettingsResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Sets or replaces the criteria for Allowed AMIs. The ImageCriteria can include up to: 10 ImageCriterion The Allowed
 * AMIs feature does not restrict the AMIs owned by your account. Regardless of the criteria you set, the AMIs created
 * by your account will always be discoverable and usable by users in your account. For more information, see Control
 * the discovery and use of AMIs in Amazon EC2 with Allowed AMIs in Amazon EC2 User Guide.
 */
final class ReplaceImageCriteriaInAllowedImagesSettingsOperation implements OperationInterface
{
    public const NAME = 'ReplaceImageCriteriaInAllowedImagesSettings';
    public const ID = 'com.amazonaws.ec2#ReplaceImageCriteriaInAllowedImagesSettings';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = ReplaceImageCriteriaInAllowedImagesSettingsRequest::class;
    public const OUTPUT_CLASS = ReplaceImageCriteriaInAllowedImagesSettingsResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'ReplaceImageCriteriaInAllowedImagesSettings';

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
            id: 'com.amazonaws.ec2#ReplaceImageCriteriaInAllowedImagesSettings',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return ReplaceImageCriteriaInAllowedImagesSettingsRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return ReplaceImageCriteriaInAllowedImagesSettingsResult::schema();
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
        return ReplaceImageCriteriaInAllowedImagesSettingsRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return ReplaceImageCriteriaInAllowedImagesSettingsResult::fromMembers($members);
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
