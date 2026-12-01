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
 * Describes a Reserved Instance whose queued purchase was not deleted.
 */
final class FailedQueuedPurchaseDeletion implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#FailedQueuedPurchaseDeletion';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ERROR;
    private static Schema $SCHEMA_RESERVED_INSTANCES_ID;

    /**
     * @param ?DeleteQueuedReservedInstancesError $error The error.
     * @param ?string $reservedInstancesId The ID of the Reserved Instance.
     */
    public function __construct(
        public readonly ?DeleteQueuedReservedInstancesError $error = null,
        public readonly ?string $reservedInstancesId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::failedQueuedPurchaseDeletion();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ERROR = $m[0];
        self::$SCHEMA_RESERVED_INSTANCES_ID = $m[1];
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
        if (isset($this->error)) {
            $serializer->serializeStruct(self::$SCHEMA_ERROR, $this->error, 0);
        }
        if (isset($this->reservedInstancesId)) {
            $serializer->serializeString(self::$SCHEMA_RESERVED_INSTANCES_ID, $this->reservedInstancesId, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->error,
            1 => $this->reservedInstancesId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->error,
            $this->reservedInstancesId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
