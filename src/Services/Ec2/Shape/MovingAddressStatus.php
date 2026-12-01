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
 * This action is deprecated. Describes the status of a moving Elastic IP address.
 */
final class MovingAddressStatus implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#MovingAddressStatus';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_MOVE_STATUS;
    private static Schema $SCHEMA_PUBLIC_IP;

    public readonly ?MoveStatus $moveStatus;

    /**
     * @param ?MoveStatus $moveStatus The status of the Elastic IP address that's being moved or restored.
     * @param ?string $publicIp The Elastic IP address.
     */
    public function __construct(
        MoveStatus|string|null $moveStatus = null,
        public readonly ?string $publicIp = null
    ) {
        $this->moveStatus = $moveStatus === null || $moveStatus instanceof MoveStatus ? $moveStatus : MoveStatus::fromValue($moveStatus);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::movingAddressStatus();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_MOVE_STATUS = $m[0];
        self::$SCHEMA_PUBLIC_IP = $m[1];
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
        if (isset($this->moveStatus)) {
            $serializer->serializeString(self::$SCHEMA_MOVE_STATUS, $this->moveStatus->value, 0);
        }
        if (isset($this->publicIp)) {
            $serializer->serializeString(self::$SCHEMA_PUBLIC_IP, $this->publicIp, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->moveStatus,
            1 => $this->publicIp,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->moveStatus,
            $this->publicIp
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
