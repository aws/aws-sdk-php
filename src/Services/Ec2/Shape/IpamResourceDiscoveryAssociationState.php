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

final class IpamResourceDiscoveryAssociationState implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#IpamResourceDiscoveryAssociationState';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function associateInProgress(): self
    {
        return self::$known['associate-in-progress'] ??= new self('associate-in-progress');
    }

    public static function associateComplete(): self
    {
        return self::$known['associate-complete'] ??= new self('associate-complete');
    }

    public static function associateFailed(): self
    {
        return self::$known['associate-failed'] ??= new self('associate-failed');
    }

    public static function disassociateInProgress(): self
    {
        return self::$known['disassociate-in-progress'] ??= new self('disassociate-in-progress');
    }

    public static function disassociateComplete(): self
    {
        return self::$known['disassociate-complete'] ??= new self('disassociate-complete');
    }

    public static function disassociateFailed(): self
    {
        return self::$known['disassociate-failed'] ??= new self('disassociate-failed');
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
            'associate-in-progress' => self::$known['associate-in-progress'] ??= new self('associate-in-progress'),
            'associate-complete' => self::$known['associate-complete'] ??= new self('associate-complete'),
            'associate-failed' => self::$known['associate-failed'] ??= new self('associate-failed'),
            'disassociate-in-progress' => self::$known['disassociate-in-progress'] ??= new self('disassociate-in-progress'),
            'disassociate-complete' => self::$known['disassociate-complete'] ??= new self('disassociate-complete'),
            'disassociate-failed' => self::$known['disassociate-failed'] ??= new self('disassociate-failed'),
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
        return [self::associateInProgress(), self::associateComplete(), self::associateFailed(), self::disassociateInProgress(), self::disassociateComplete(), self::disassociateFailed(), self::isolateInProgress(), self::isolateComplete(), self::restoreInProgress()];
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
        return Schemas::ipamResourceDiscoveryAssociationState();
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
