<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\ModifyDefaultCreditSpecificationRequest;
use Aws\Services\Ec2\Output\ModifyDefaultCreditSpecificationResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Modifies the default credit option for CPU usage of burstable performance instances. The default credit option is set
 * at the account level per Amazon Web Services Region, and is specified per instance family. All new burstable
 * performance instances in the account launch using the default credit option. ModifyDefaultCreditSpecification is an
 * asynchronous operation, which works at an Amazon Web Services Region level and modifies the credit option for each
 * Availability Zone. All zones in a Region are updated within five minutes. But if instances are launched during this
 * operation, they might not get the new credit option until the zone is updated. To verify whether the update has
 * occurred, you can call GetDefaultCreditSpecification and check DefaultCreditSpecification for updates. For more
 * information, see Burstable performance instances in the Amazon EC2 User Guide.
 */
final class ModifyDefaultCreditSpecificationOperation implements OperationInterface
{
    public const NAME = 'ModifyDefaultCreditSpecification';
    public const ID = 'com.amazonaws.ec2#ModifyDefaultCreditSpecification';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = ModifyDefaultCreditSpecificationRequest::class;
    public const OUTPUT_CLASS = ModifyDefaultCreditSpecificationResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'ModifyDefaultCreditSpecification';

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
            id: 'com.amazonaws.ec2#ModifyDefaultCreditSpecification',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return ModifyDefaultCreditSpecificationRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return ModifyDefaultCreditSpecificationResult::schema();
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
        return ModifyDefaultCreditSpecificationRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return ModifyDefaultCreditSpecificationResult::fromMembers($members);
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
