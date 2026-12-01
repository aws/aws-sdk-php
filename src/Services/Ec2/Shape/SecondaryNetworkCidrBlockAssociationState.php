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

final class SecondaryNetworkCidrBlockAssociationState implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#SecondaryNetworkCidrBlockAssociationState';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function associating(): self
    {
        return self::$known['associating'] ??= new self('associating');
    }

    public static function associated(): self
    {
        return self::$known['associated'] ??= new self('associated');
    }

    public static function association_failed(): self
    {
        return self::$known['association-failed'] ??= new self('association-failed');
    }

    public static function disassociating(): self
    {
        return self::$known['disassociating'] ??= new self('disassociating');
    }

    public static function disassociated(): self
    {
        return self::$known['disassociated'] ??= new self('disassociated');
    }

    public static function disassociation_failed(): self
    {
        return self::$known['disassociation-failed'] ??= new self('disassociation-failed');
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
            'associating' => self::$known['associating'] ??= new self('associating'),
            'associated' => self::$known['associated'] ??= new self('associated'),
            'association-failed' => self::$known['association-failed'] ??= new self('association-failed'),
            'disassociating' => self::$known['disassociating'] ??= new self('disassociating'),
            'disassociated' => self::$known['disassociated'] ??= new self('disassociated'),
            'disassociation-failed' => self::$known['disassociation-failed'] ??= new self('disassociation-failed'),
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
        return [self::associating(), self::associated(), self::association_failed(), self::disassociating(), self::disassociated(), self::disassociation_failed()];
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
        return Schemas::secondaryNetworkCidrBlockAssociationState();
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
