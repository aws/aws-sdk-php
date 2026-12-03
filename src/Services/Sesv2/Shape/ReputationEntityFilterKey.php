<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\EnumInterface;

/**
 * <p>The filter key to use when listing reputation entities. This can be one of the following:</p>
         <ul>
      
 * <li>
               <p>
                  <code>ENTITY_TYPE</code> – Filter by entity type.</p>
            </li>
 
 * <li>
               <p>
                  <code>REPUTATION_IMPACT</code> – Filter by reputation impact level.</p>
 
 * </li>
            <li>
               <p>
                  <code>SENDING_STATUS</code> – Filter by aggregate
 * sending status.</p>
            </li>
            <li>
               <p>
                 
 * <code>ENTITY_REFERENCE_PREFIX</code> – Filter by entity reference prefix.</p>
            </li>
         </ul>
 */
final class ReputationEntityFilterKey implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#ReputationEntityFilterKey';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function entityType(): self
    {
        return self::$known['ENTITY_TYPE'] ??= new self('ENTITY_TYPE');
    }

    public static function reputationImpact(): self
    {
        return self::$known['REPUTATION_IMPACT'] ??= new self('REPUTATION_IMPACT');
    }

    public static function status(): self
    {
        return self::$known['SENDING_STATUS'] ??= new self('SENDING_STATUS');
    }

    public static function entityReferencePrefix(): self
    {
        return self::$known['ENTITY_REFERENCE_PREFIX'] ??= new self('ENTITY_REFERENCE_PREFIX');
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
            'ENTITY_TYPE' => self::$known['ENTITY_TYPE'] ??= new self('ENTITY_TYPE'),
            'REPUTATION_IMPACT' => self::$known['REPUTATION_IMPACT'] ??= new self('REPUTATION_IMPACT'),
            'SENDING_STATUS' => self::$known['SENDING_STATUS'] ??= new self('SENDING_STATUS'),
            'ENTITY_REFERENCE_PREFIX' => self::$known['ENTITY_REFERENCE_PREFIX'] ??= new self('ENTITY_REFERENCE_PREFIX'),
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
        return [self::entityType(), self::reputationImpact(), self::status(), self::entityReferencePrefix()];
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
        return Schemas::reputationEntityFilterKey();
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
