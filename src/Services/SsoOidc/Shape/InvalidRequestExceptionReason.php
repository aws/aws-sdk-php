<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\SsoOidc\Shape;

use Aws\Services\SsoOidc\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\EnumInterface;

final class InvalidRequestExceptionReason implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ssooidc#InvalidRequestExceptionReason';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function kmsKeyNotFound(): self
    {
        return self::$known['KMS_NotFoundException'] ??= new self('KMS_NotFoundException');
    }

    public static function kmsInvalidKeyUsage(): self
    {
        return self::$known['KMS_InvalidKeyUsageException'] ??= new self('KMS_InvalidKeyUsageException');
    }

    public static function kmsInvalidState(): self
    {
        return self::$known['KMS_InvalidStateException'] ??= new self('KMS_InvalidStateException');
    }

    public static function kmsDisabledKey(): self
    {
        return self::$known['KMS_DisabledException'] ??= new self('KMS_DisabledException');
    }

    /**
     * Create an instance from a string value.
     *
     * Known values are cached as singletons.
     * Unknown values create a fresh instance
     * for forward-compatibility with newer service versions.
     *
     * @param string $value
     * @return self
     */
    public static function fromValue(string $value): self
    {
        return match ($value) {
            'KMS_NotFoundException' => self::$known['KMS_NotFoundException'] ??= new self('KMS_NotFoundException'),
            'KMS_InvalidKeyUsageException' => self::$known['KMS_InvalidKeyUsageException'] ??= new self('KMS_InvalidKeyUsageException'),
            'KMS_InvalidStateException' => self::$known['KMS_InvalidStateException'] ??= new self('KMS_InvalidStateException'),
            'KMS_DisabledException' => self::$known['KMS_DisabledException'] ??= new self('KMS_DisabledException'),
            default => new self($value),
        };
    }

    /**
     * Returns all known enum values.
     *
     * @return list<self>
     */
    public static function cases(): array
    {
        return [self::kmsKeyNotFound(), self::kmsInvalidKeyUsage(), self::kmsInvalidState(), self::kmsDisabledKey()];
    }

    public function getValue(): string
    {
        return $this->value;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        return Schemas::invalidRequestExceptionReason();
    }

    /**
     * Get the shape schema for this instance.
     */
    public function getSchema(): Schema
    {
        return self::schema();
    }

    /**
     * Serialize the shape to the desired wire format.
     *
     * @return void
     */
    public function serialize(ShapeSerializerInterface $serializer, int $idx): void
    {
        $serializer->serializeString(self::schema(), $this->value, $idx);
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
