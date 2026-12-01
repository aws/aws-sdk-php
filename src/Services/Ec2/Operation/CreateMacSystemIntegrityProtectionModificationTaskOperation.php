<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\CreateMacSystemIntegrityProtectionModificationTaskRequest;
use Aws\Services\Ec2\Output\CreateMacSystemIntegrityProtectionModificationTaskResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Creates a System Integrity Protection (SIP) modification task to configure the SIP settings for an x86 Mac instance
 * or Apple silicon Mac instance. For more information, see Configure SIP for Amazon EC2 instances in the Amazon EC2
 * User Guide. When you configure the SIP settings for your instance, you can either enable or disable all SIP settings,
 * or you can specify a custom SIP configuration that selectively enables or disables specific SIP settings. If you
 * implement a custom configuration, connect to the instance and verify the settings to ensure that your requirements
 * are properly implemented and functioning as intended. SIP configurations might change with macOS updates. We
 * recommend that you review custom SIP settings after any macOS version upgrade to ensure continued compatibility and
 * proper functionality of your security configurations. To enable or disable all SIP settings, use the
 * MacSystemIntegrityProtectionStatus parameter only. For example, to enable all SIP settings, specify the following:
 * MacSystemIntegrityProtectionStatus=enabled To specify a custom configuration that selectively enables or disables
 * specific SIP settings, use the MacSystemIntegrityProtectionStatus parameter to enable or disable all SIP settings,
 * and then use the MacSystemIntegrityProtectionConfiguration parameter to specify exceptions. In this case, the
 * exceptions you specify for MacSystemIntegrityProtectionConfiguration override the value you specify for
 * MacSystemIntegrityProtectionStatus. For example, to enable all SIP settings, except NvramProtections, specify the
 * following: MacSystemIntegrityProtectionStatus=enabled MacSystemIntegrityProtectionConfigurationRequest
 * "NvramProtections=disabled"
 */
final class CreateMacSystemIntegrityProtectionModificationTaskOperation implements OperationInterface
{
    public const NAME = 'CreateMacSystemIntegrityProtectionModificationTask';
    public const ID = 'com.amazonaws.ec2#CreateMacSystemIntegrityProtectionModificationTask';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = CreateMacSystemIntegrityProtectionModificationTaskRequest::class;
    public const OUTPUT_CLASS = CreateMacSystemIntegrityProtectionModificationTaskResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'CreateMacSystemIntegrityProtectionModificationTask';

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
            id: 'com.amazonaws.ec2#CreateMacSystemIntegrityProtectionModificationTask',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return CreateMacSystemIntegrityProtectionModificationTaskRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return CreateMacSystemIntegrityProtectionModificationTaskResult::schema();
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
        return CreateMacSystemIntegrityProtectionModificationTaskRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return CreateMacSystemIntegrityProtectionModificationTaskResult::fromMembers($members);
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
