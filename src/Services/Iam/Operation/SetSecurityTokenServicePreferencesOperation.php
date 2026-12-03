<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Operation;

use Aws\Services\Iam\Exception\IamException;
use Aws\Services\Iam\Exception\ServiceFailureException;
use Aws\Services\Iam\Input\SetSecurityTokenServicePreferencesRequest;
use Aws\Services\Iam\Shape\Unit;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Sets the specified version of the global endpoint token as the token version used for the Amazon Web Services
 * account. By default, Security Token Service (STS) is available as a global service, and all STS requests go to a
 * single endpoint at https://sts.amazonaws.com. Amazon Web Services recommends using Regional STS endpoints to reduce
 * latency, build in redundancy, and increase session token availability. For information about Regional endpoints for
 * STS, see Security Token Service endpoints and quotas in the Amazon Web Services General Reference. If you make an STS
 * call to the global endpoint, the resulting session tokens might be valid in some Regions but not others. It depends
 * on the version that is set in this operation. Version 1 tokens are valid only in Amazon Web Services Regions that are
 * available by default. These tokens do not work in manually enabled Regions, such as Asia Pacific (Hong Kong). Version
 * 2 tokens are valid in all Regions. However, version 2 tokens are longer and might affect systems where you
 * temporarily store tokens. For information, see Activating and deactivating STS in an Amazon Web Services Region in
 * the IAM User Guide. To view the current session token version, see the GlobalEndpointTokenVersion entry in the
 * response of the GetAccountSummary operation.
 */
final class SetSecurityTokenServicePreferencesOperation implements OperationInterface
{
    public const NAME = 'SetSecurityTokenServicePreferences';
    public const ID = 'com.amazonaws.iam#SetSecurityTokenServicePreferences';
    public const SERVICE_ID = 'com.amazonaws.iam#AWSIdentityManagementV20100508';
    public const INPUT_CLASS = SetSecurityTokenServicePreferencesRequest::class;
    public const OUTPUT_CLASS = Unit::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.iam#ServiceFailureException' => 'com.amazonaws.iam#ServiceFailureException',
        'ServiceFailureException' => 'com.amazonaws.iam#ServiceFailureException',
        'ServiceFailure' => 'com.amazonaws.iam#ServiceFailureException'
    ];
    public const TARGET = 'SetSecurityTokenServicePreferences';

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
            id: 'com.amazonaws.iam#SetSecurityTokenServicePreferences',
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
        return SetSecurityTokenServicePreferencesRequest::schema();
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
            ServiceFailureException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return SetSecurityTokenServicePreferencesRequest::fromMembers($members);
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
