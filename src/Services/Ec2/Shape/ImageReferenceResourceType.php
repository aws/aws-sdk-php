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

final class ImageReferenceResourceType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#ImageReferenceResourceType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function ec2Instance(): self
    {
        return self::$known['ec2:Instance'] ??= new self('ec2:Instance');
    }

    public static function ec2LaunchTemplate(): self
    {
        return self::$known['ec2:LaunchTemplate'] ??= new self('ec2:LaunchTemplate');
    }

    public static function ssmParameter(): self
    {
        return self::$known['ssm:Parameter'] ??= new self('ssm:Parameter');
    }

    public static function imageBuilderImageRecipe(): self
    {
        return self::$known['imagebuilder:ImageRecipe'] ??= new self('imagebuilder:ImageRecipe');
    }

    public static function imageBuilderContainerRecipe(): self
    {
        return self::$known['imagebuilder:ContainerRecipe'] ??= new self('imagebuilder:ContainerRecipe');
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
            'ec2:Instance' => self::$known['ec2:Instance'] ??= new self('ec2:Instance'),
            'ec2:LaunchTemplate' => self::$known['ec2:LaunchTemplate'] ??= new self('ec2:LaunchTemplate'),
            'ssm:Parameter' => self::$known['ssm:Parameter'] ??= new self('ssm:Parameter'),
            'imagebuilder:ImageRecipe' => self::$known['imagebuilder:ImageRecipe'] ??= new self('imagebuilder:ImageRecipe'),
            'imagebuilder:ContainerRecipe' => self::$known['imagebuilder:ContainerRecipe'] ??= new self('imagebuilder:ContainerRecipe'),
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
        return [self::ec2Instance(), self::ec2LaunchTemplate(), self::ssmParameter(), self::imageBuilderImageRecipe(), self::imageBuilderContainerRecipe()];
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
        return Schemas::imageReferenceResourceType();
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
