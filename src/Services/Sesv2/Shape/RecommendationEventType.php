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
 * <p>The type of a recommendation event. <code>EVIDENCE</code> records what Amazon SES observed.
           
 * <code>ACTION</code> records a decision or a change. <code>OUTCOME</code> records what Amazon SES observed
           
 * after a change.</p>
 */
final class RecommendationEventType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#RecommendationEventType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function evidence(): self
    {
        return self::$known['EVIDENCE'] ??= new self('EVIDENCE');
    }

    public static function action(): self
    {
        return self::$known['ACTION'] ??= new self('ACTION');
    }

    public static function outcome(): self
    {
        return self::$known['OUTCOME'] ??= new self('OUTCOME');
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
            'EVIDENCE' => self::$known['EVIDENCE'] ??= new self('EVIDENCE'),
            'ACTION' => self::$known['ACTION'] ??= new self('ACTION'),
            'OUTCOME' => self::$known['OUTCOME'] ??= new self('OUTCOME'),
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
        return [self::evidence(), self::action(), self::outcome()];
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
        return Schemas::recommendationEventType();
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
