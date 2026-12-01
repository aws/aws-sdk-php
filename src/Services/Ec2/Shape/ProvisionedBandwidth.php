<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Reserved. If you need to sustain traffic greater than the documented limits, contact Amazon Web Services Support.
 */
final class ProvisionedBandwidth implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ProvisionedBandwidth';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PROVISION_TIME;
    private static Schema $SCHEMA_PROVISIONED;
    private static Schema $SCHEMA_REQUEST_TIME;
    private static Schema $SCHEMA_REQUESTED;
    private static Schema $SCHEMA_STATUS;

    /**
     * @param ?float $provisionTime Reserved.
     * @param ?string $provisioned Reserved.
     * @param ?float $requestTime Reserved.
     * @param ?string $requested Reserved.
     * @param ?string $status Reserved.
     */
    public function __construct(
        public readonly ?float $provisionTime = null,
        public readonly ?string $provisioned = null,
        public readonly ?float $requestTime = null,
        public readonly ?string $requested = null,
        public readonly ?string $status = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::provisionedBandwidth();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PROVISION_TIME = $m[0];
        self::$SCHEMA_PROVISIONED = $m[1];
        self::$SCHEMA_REQUEST_TIME = $m[2];
        self::$SCHEMA_REQUESTED = $m[3];
        self::$SCHEMA_STATUS = $m[4];
        return self::$SCHEMA = $s;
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
        $serializer->serializeStruct(self::schema(), $this, $idx);
    }

    /**
     * Serialize the shape members to the desired wire format.
     *
     * @return void
     */
    public function serializeMembers(ShapeSerializerInterface $serializer): void
    {
        if (isset($this->provisionTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_PROVISION_TIME, $this->provisionTime, 0);
        }
        if (isset($this->provisioned)) {
            $serializer->serializeString(self::$SCHEMA_PROVISIONED, $this->provisioned, 1);
        }
        if (isset($this->requestTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_REQUEST_TIME, $this->requestTime, 2);
        }
        if (isset($this->requested)) {
            $serializer->serializeString(self::$SCHEMA_REQUESTED, $this->requested, 3);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->provisionTime,
            1 => $this->provisioned,
            2 => $this->requestTime,
            3 => $this->requested,
            4 => $this->status,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->provisionTime,
            $this->provisioned,
            $this->requestTime,
            $this->requested,
            $this->status
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
