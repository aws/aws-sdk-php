<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\EnumInterface;

/**
 * <p>The method Lambda uses to store a function's deployment package — either by copying the package into
 * Lambda-managed storage (<code>COPY</code>) or by referencing it directly from the source Amazon S3 bucket
 * (<code>REFERENCE</code>).</p>
 */
final class S3ObjectStorageMode implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.lambda#S3ObjectStorageMode';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    /**
     * The default storage mode. Uploads a copy of your deployment package to Lambda.
     */
    public static function copy(): self
    {
        return self::$known['COPY'] ??= new self('COPY');
    }

    /**
     * The reference storage mode. Lambda references the deployment package from the specified Amazon S3 bucket without
     * uploading a copy.
     */
    public static function reference(): self
    {
        return self::$known['REFERENCE'] ??= new self('REFERENCE');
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
            'COPY' => self::$known['COPY'] ??= new self('COPY'),
            'REFERENCE' => self::$known['REFERENCE'] ??= new self('REFERENCE'),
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
        return [self::copy(), self::reference()];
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
        return Schemas::s3ObjectStorageMode();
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
