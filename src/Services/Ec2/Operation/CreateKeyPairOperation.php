<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\CreateKeyPairRequest;
use Aws\Services\Ec2\Output\KeyPair;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Creates an ED25519 or 2048-bit RSA key pair with the specified name and in the specified format. Amazon EC2 stores
 * the public key and displays the private key for you to save to a file. The private key is returned as an unencrypted
 * PEM encoded PKCS#1 private key or an unencrypted PPK formatted private key for use with PuTTY. If a key with the
 * specified name already exists, Amazon EC2 returns an error. The key pair returned to you is available only in the
 * Amazon Web Services Region in which you create it. If you prefer, you can create your own key pair using a
 * third-party tool and upload it to any Region using ImportKeyPair. You can have up to 5,000 key pairs per Amazon Web
 * Services Region. For more information, see Amazon EC2 key pairs in the Amazon EC2 User Guide.
 */
final class CreateKeyPairOperation implements OperationInterface
{
    public const NAME = 'CreateKeyPair';
    public const ID = 'com.amazonaws.ec2#CreateKeyPair';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = CreateKeyPairRequest::class;
    public const OUTPUT_CLASS = KeyPair::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'CreateKeyPair';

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
            id: 'com.amazonaws.ec2#CreateKeyPair',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return CreateKeyPairRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return KeyPair::schema();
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
        return CreateKeyPairRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return KeyPair::fromMembers($members);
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
