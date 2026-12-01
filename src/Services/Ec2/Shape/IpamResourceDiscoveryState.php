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

final class IpamResourceDiscoveryState implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#IpamResourceDiscoveryState';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function createInProgress(): self
    {
        return self::$known['create-in-progress'] ??= new self('create-in-progress');
    }

    public static function createComplete(): self
    {
        return self::$known['create-complete'] ??= new self('create-complete');
    }

    public static function createFailed(): self
    {
        return self::$known['create-failed'] ??= new self('create-failed');
    }

    public static function modifyInProgress(): self
    {
        return self::$known['modify-in-progress'] ??= new self('modify-in-progress');
    }

    public static function modifyComplete(): self
    {
        return self::$known['modify-complete'] ??= new self('modify-complete');
    }

    public static function modifyFailed(): self
    {
        return self::$known['modify-failed'] ??= new self('modify-failed');
    }

    public static function deleteInProgress(): self
    {
        return self::$known['delete-in-progress'] ??= new self('delete-in-progress');
    }

    public static function deleteComplete(): self
    {
        return self::$known['delete-complete'] ??= new self('delete-complete');
    }

    public static function deleteFailed(): self
    {
        return self::$known['delete-failed'] ??= new self('delete-failed');
    }

    public static function isolateInProgress(): self
    {
        return self::$known['isolate-in-progress'] ??= new self('isolate-in-progress');
    }

    public static function isolateComplete(): self
    {
        return self::$known['isolate-complete'] ??= new self('isolate-complete');
    }

    public static function restoreInProgress(): self
    {
        return self::$known['restore-in-progress'] ??= new self('restore-in-progress');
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
            'create-in-progress' => self::$known['create-in-progress'] ??= new self('create-in-progress'),
            'create-complete' => self::$known['create-complete'] ??= new self('create-complete'),
            'create-failed' => self::$known['create-failed'] ??= new self('create-failed'),
            'modify-in-progress' => self::$known['modify-in-progress'] ??= new self('modify-in-progress'),
            'modify-complete' => self::$known['modify-complete'] ??= new self('modify-complete'),
            'modify-failed' => self::$known['modify-failed'] ??= new self('modify-failed'),
            'delete-in-progress' => self::$known['delete-in-progress'] ??= new self('delete-in-progress'),
            'delete-complete' => self::$known['delete-complete'] ??= new self('delete-complete'),
            'delete-failed' => self::$known['delete-failed'] ??= new self('delete-failed'),
            'isolate-in-progress' => self::$known['isolate-in-progress'] ??= new self('isolate-in-progress'),
            'isolate-complete' => self::$known['isolate-complete'] ??= new self('isolate-complete'),
            'restore-in-progress' => self::$known['restore-in-progress'] ??= new self('restore-in-progress'),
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
        return [self::createInProgress(), self::createComplete(), self::createFailed(), self::modifyInProgress(), self::modifyComplete(), self::modifyFailed(), self::deleteInProgress(), self::deleteComplete(), self::deleteFailed(), self::isolateInProgress(), self::isolateComplete(), self::restoreInProgress()];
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
        return Schemas::ipamResourceDiscoveryState();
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
