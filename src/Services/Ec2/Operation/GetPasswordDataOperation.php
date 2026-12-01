<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\GetPasswordDataRequest;
use Aws\Services\Ec2\Output\GetPasswordDataResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Retrieves the encrypted administrator password for a running Windows instance. The Windows password is generated at
 * boot by the EC2Config service or EC2Launch scripts (Windows Server 2016 and later). This usually only happens the
 * first time an instance is launched. For more information, see EC2Config and EC2Launch in the Amazon EC2 User Guide.
 * For the EC2Config service, the password is not generated for rebundled AMIs unless Ec2SetPassword is enabled before
 * bundling. The password is encrypted using the key pair that you specified when you launched the instance. You must
 * provide the corresponding key pair file. When you launch an instance, password generation and encryption may take a
 * few minutes. If you try to retrieve the password before it's available, the output returns an empty string. We
 * recommend that you wait up to 15 minutes after launching an instance before trying to retrieve the generated
 * password.
 */
final class GetPasswordDataOperation implements OperationInterface
{
    public const NAME = 'GetPasswordData';
    public const ID = 'com.amazonaws.ec2#GetPasswordData';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = GetPasswordDataRequest::class;
    public const OUTPUT_CLASS = GetPasswordDataResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'GetPasswordData';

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
            id: 'com.amazonaws.ec2#GetPasswordData',
            type: ShapeType::Operation,
            traits: [
                Schema::T_WAITABLE => [
                    'PasswordDataAvailable' => [
                        'acceptors' => [
                            [
                                'state' => 'success',
                                'matcher' => [
                                    'output' => [
                                        'path' => 'length(PasswordData) > `0`',
                                        'expected' => 'true',
                                        'comparator' => 'booleanEquals'
                                    ]
                                ]
                            ]
                        ],
                        'minDelay' => 15
                    ]
                ]
            ]
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return GetPasswordDataRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return GetPasswordDataResult::schema();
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
        return GetPasswordDataRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return GetPasswordDataResult::fromMembers($members);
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
