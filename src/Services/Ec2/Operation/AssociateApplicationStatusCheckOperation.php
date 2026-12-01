<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\AssociateApplicationStatusCheckRequest;
use Aws\Services\Ec2\Output\AssociateApplicationStatusCheckResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Associates an application status check with instances or tags. Once you create an association, health monitoring
 * automatically begins for the specified instances or for instances that match the specified tags. The following rules
 * apply: You must specify either TargetTagAssociations or InstanceIds, but not both. Specifying both results in an
 * InvalidParameterCombination error. You must own the application status check. The check must already exist in your
 * account. You must not leave tag keys blank. You can create a maximum of 50 tag associations for each application
 * status check. You can use DisassociateApplicationStatusCheck to remove associations. You can associate tags so that
 * the application status check automatically monitors all current and future instances that have the specified tags.
 */
final class AssociateApplicationStatusCheckOperation implements OperationInterface
{
    public const NAME = 'AssociateApplicationStatusCheck';
    public const ID = 'com.amazonaws.ec2#AssociateApplicationStatusCheck';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = AssociateApplicationStatusCheckRequest::class;
    public const OUTPUT_CLASS = AssociateApplicationStatusCheckResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'AssociateApplicationStatusCheck';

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
            id: 'com.amazonaws.ec2#AssociateApplicationStatusCheck',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return AssociateApplicationStatusCheckRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return AssociateApplicationStatusCheckResult::schema();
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
        return AssociateApplicationStatusCheckRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return AssociateApplicationStatusCheckResult::fromMembers($members);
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
