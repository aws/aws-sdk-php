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
 * Describes the current state of an instance.
 */
final class InstanceState implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceState';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CODE;
    private static Schema $SCHEMA_NAME;

    public readonly ?InstanceStateName $name;

    /**
     * @param ?int $code The state of the instance as a 16-bit unsigned integer. The high byte is all of the bits between
     *        2^8 and (2^16)-1, which equals decimal values between 256 and 65,535. These numerical values are used for
     * internal
     *        purposes and should be ignored. The low byte is all of the bits between 2^0 and (2^8)-1, which equals decimal
     * values
     *        between 0 and 255. The valid values for instance-state-code will all be in the range of the low byte and they
     * are: 0
     *        : pending 16 : running 32 : shutting-down 48 : terminated 64 : stopping 80 : stopped You can ignore the high
     * byte
     *        value by zeroing out all of the bits above 2^8 or 256 in decimal.
     * @param ?InstanceStateName $name The current state of the instance.
     */
    public function __construct(
        public readonly ?int $code = null,
        InstanceStateName|string|null $name = null
    ) {
        $this->name = $name === null || $name instanceof InstanceStateName ? $name : InstanceStateName::fromValue($name);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::instanceState();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CODE = $m[0];
        self::$SCHEMA_NAME = $m[1];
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
        if (isset($this->code)) {
            $serializer->serializeInteger(self::$SCHEMA_CODE, $this->code, 0);
        }
        if (isset($this->name)) {
            $serializer->serializeString(self::$SCHEMA_NAME, $this->name->value, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->code,
            1 => $this->name,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->code,
            $this->name
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
