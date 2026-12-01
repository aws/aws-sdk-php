<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\EnumInterface;

final class ClientVpnAuthenticationType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#ClientVpnAuthenticationType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function certificate_authentication(): self
    {
        return self::$known['certificate-authentication'] ??= new self('certificate-authentication');
    }

    public static function directory_service_authentication(): self
    {
        return self::$known['directory-service-authentication'] ??= new self('directory-service-authentication');
    }

    public static function federated_authentication(): self
    {
        return self::$known['federated-authentication'] ??= new self('federated-authentication');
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
            'certificate-authentication' => self::$known['certificate-authentication'] ??= new self('certificate-authentication'),
            'directory-service-authentication' => self::$known['directory-service-authentication'] ??= new self('directory-service-authentication'),
            'federated-authentication' => self::$known['federated-authentication'] ??= new self('federated-authentication'),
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
        return [self::certificate_authentication(), self::directory_service_authentication(), self::federated_authentication()];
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
        return Schemas::clientVpnAuthenticationType();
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
