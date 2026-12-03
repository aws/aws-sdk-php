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
 * <p>The status of a predictive inbox placement test. If the status is <code>IN_PROGRESS</code>, then the predictive
 * inbox placement test is
            currently running. Predictive inbox placement tests are usually complete within
 * 24 hours of creating the test.
            If the status is <code>COMPLETED</code>, then the test is finished, and
 * you can use the
                <code>GetDeliverabilityTestReport</code> operation to view the results of the
       
 * test.</p>
 */
final class DeliverabilityTestStatus implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#DeliverabilityTestStatus';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function inProgress(): self
    {
        return self::$known['IN_PROGRESS'] ??= new self('IN_PROGRESS');
    }

    public static function completed(): self
    {
        return self::$known['COMPLETED'] ??= new self('COMPLETED');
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
            'IN_PROGRESS' => self::$known['IN_PROGRESS'] ??= new self('IN_PROGRESS'),
            'COMPLETED' => self::$known['COMPLETED'] ??= new self('COMPLETED'),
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
        return [self::inProgress(), self::completed()];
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
        return Schemas::deliverabilityTestStatus();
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
