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
 * <p>The status of a recommendation. <code>OPEN</code> means the issue is outstanding.
           
 * <code>PENDING_REVIEW</code> means a proposed action awaits your decision.
            <code>ACCEPTED</code> and
 * <code>REJECTED</code> record your decision.
            <code>MONITORING</code> means that Amazon SES is checking
 * whether the change resolves the issue.
            <code>FIXED</code> means the issue is resolved.
 * <code>REVERTED</code> is reserved.</p>
 */
final class RecommendationStatus implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#RecommendationStatus';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function open(): self
    {
        return self::$known['OPEN'] ??= new self('OPEN');
    }

    public static function fixed(): self
    {
        return self::$known['FIXED'] ??= new self('FIXED');
    }

    public static function pendingReview(): self
    {
        return self::$known['PENDING_REVIEW'] ??= new self('PENDING_REVIEW');
    }

    public static function accepted(): self
    {
        return self::$known['ACCEPTED'] ??= new self('ACCEPTED');
    }

    public static function rejected(): self
    {
        return self::$known['REJECTED'] ??= new self('REJECTED');
    }

    public static function monitoring(): self
    {
        return self::$known['MONITORING'] ??= new self('MONITORING');
    }

    public static function reverted(): self
    {
        return self::$known['REVERTED'] ??= new self('REVERTED');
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
            'OPEN' => self::$known['OPEN'] ??= new self('OPEN'),
            'FIXED' => self::$known['FIXED'] ??= new self('FIXED'),
            'PENDING_REVIEW' => self::$known['PENDING_REVIEW'] ??= new self('PENDING_REVIEW'),
            'ACCEPTED' => self::$known['ACCEPTED'] ??= new self('ACCEPTED'),
            'REJECTED' => self::$known['REJECTED'] ??= new self('REJECTED'),
            'MONITORING' => self::$known['MONITORING'] ??= new self('MONITORING'),
            'REVERTED' => self::$known['REVERTED'] ??= new self('REVERTED'),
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
        return [self::open(), self::fixed(), self::pendingReview(), self::accepted(), self::rejected(), self::monitoring(), self::reverted()];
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
        return Schemas::recommendationStatus();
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
