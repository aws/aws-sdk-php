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
 * Reserved for future use.
 */
final class VolumePlacementResponse implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VolumePlacementResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_GROUP_ID;
    private static Schema $SCHEMA_PARTITION_NUMBER;

    /**
     * @param ?string $groupId Reserved for future use.
     * @param ?int $partitionNumber Reserved for future use.
     */
    public function __construct(
        public readonly ?string $groupId = null,
        public readonly ?int $partitionNumber = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::volumePlacementResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_GROUP_ID = $m[0];
        self::$SCHEMA_PARTITION_NUMBER = $m[1];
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
        if (isset($this->groupId)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_ID, $this->groupId, 0);
        }
        if (isset($this->partitionNumber)) {
            $serializer->serializeInteger(self::$SCHEMA_PARTITION_NUMBER, $this->partitionNumber, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->groupId,
            1 => $this->partitionNumber,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->groupId,
            $this->partitionNumber
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
