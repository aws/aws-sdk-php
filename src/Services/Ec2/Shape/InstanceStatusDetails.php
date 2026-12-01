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
 * Describes the instance status.
 */
final class InstanceStatusDetails implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceStatusDetails';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IMPAIRED_SINCE;
    private static Schema $SCHEMA_NAME;
    private static Schema $SCHEMA_STATUS;

    public readonly ?StatusName $name;
    public readonly ?StatusType $status;

    /**
     * @param ?float $impairedSince The time when a status check failed. For an instance that was launched and impaired,
     *        this is the time when the instance was launched.
     * @param ?StatusName $name The type of instance status.
     * @param ?StatusType $status The status.
     */
    public function __construct(
        public readonly ?float $impairedSince = null,
        StatusName|string|null $name = null,
        StatusType|string|null $status = null
    ) {
        $this->name = $name === null || $name instanceof StatusName ? $name : StatusName::fromValue($name);
        $this->status = $status === null || $status instanceof StatusType ? $status : StatusType::fromValue($status);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::instanceStatusDetails();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IMPAIRED_SINCE = $m[0];
        self::$SCHEMA_NAME = $m[1];
        self::$SCHEMA_STATUS = $m[2];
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
        if (isset($this->impairedSince)) {
            $serializer->serializeTimestamp(self::$SCHEMA_IMPAIRED_SINCE, $this->impairedSince, 0);
        }
        if (isset($this->name)) {
            $serializer->serializeString(self::$SCHEMA_NAME, $this->name->value, 1);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->impairedSince,
            1 => $this->name,
            2 => $this->status,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->impairedSince,
            $this->name,
            $this->status
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
