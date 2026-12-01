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

final class TransitGatewayAttachmentState implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayAttachmentState';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function initiating(): self
    {
        return self::$known['initiating'] ??= new self('initiating');
    }

    public static function initiatingRequest(): self
    {
        return self::$known['initiatingRequest'] ??= new self('initiatingRequest');
    }

    public static function pendingAcceptance(): self
    {
        return self::$known['pendingAcceptance'] ??= new self('pendingAcceptance');
    }

    public static function rollingBack(): self
    {
        return self::$known['rollingBack'] ??= new self('rollingBack');
    }

    public static function pending(): self
    {
        return self::$known['pending'] ??= new self('pending');
    }

    public static function available(): self
    {
        return self::$known['available'] ??= new self('available');
    }

    public static function modifying(): self
    {
        return self::$known['modifying'] ??= new self('modifying');
    }

    public static function deleting(): self
    {
        return self::$known['deleting'] ??= new self('deleting');
    }

    public static function deleted(): self
    {
        return self::$known['deleted'] ??= new self('deleted');
    }

    public static function failed(): self
    {
        return self::$known['failed'] ??= new self('failed');
    }

    public static function rejected(): self
    {
        return self::$known['rejected'] ??= new self('rejected');
    }

    public static function rejecting(): self
    {
        return self::$known['rejecting'] ??= new self('rejecting');
    }

    public static function failing(): self
    {
        return self::$known['failing'] ??= new self('failing');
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
            'initiating' => self::$known['initiating'] ??= new self('initiating'),
            'initiatingRequest' => self::$known['initiatingRequest'] ??= new self('initiatingRequest'),
            'pendingAcceptance' => self::$known['pendingAcceptance'] ??= new self('pendingAcceptance'),
            'rollingBack' => self::$known['rollingBack'] ??= new self('rollingBack'),
            'pending' => self::$known['pending'] ??= new self('pending'),
            'available' => self::$known['available'] ??= new self('available'),
            'modifying' => self::$known['modifying'] ??= new self('modifying'),
            'deleting' => self::$known['deleting'] ??= new self('deleting'),
            'deleted' => self::$known['deleted'] ??= new self('deleted'),
            'failed' => self::$known['failed'] ??= new self('failed'),
            'rejected' => self::$known['rejected'] ??= new self('rejected'),
            'rejecting' => self::$known['rejecting'] ??= new self('rejecting'),
            'failing' => self::$known['failing'] ??= new self('failing'),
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
        return [self::initiating(), self::initiatingRequest(), self::pendingAcceptance(), self::rollingBack(), self::pending(), self::available(), self::modifying(), self::deleting(), self::deleted(), self::failed(), self::rejected(), self::rejecting(), self::failing()];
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
        return Schemas::transitGatewayAttachmentState();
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
