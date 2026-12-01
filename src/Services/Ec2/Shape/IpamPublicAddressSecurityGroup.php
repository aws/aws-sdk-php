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
 * The security group that the resource with the public IP address is in.
 */
final class IpamPublicAddressSecurityGroup implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#IpamPublicAddressSecurityGroup';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_GROUP_NAME;
    private static Schema $SCHEMA_GROUP_ID;

    /**
     * @param ?string $groupName The security group's name.
     * @param ?string $groupId The security group's ID.
     */
    public function __construct(
        public readonly ?string $groupName = null,
        public readonly ?string $groupId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ipamPublicAddressSecurityGroup();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_GROUP_NAME = $m[0];
        self::$SCHEMA_GROUP_ID = $m[1];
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
        if (isset($this->groupName)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_NAME, $this->groupName, 0);
        }
        if (isset($this->groupId)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_ID, $this->groupId, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->groupName,
            1 => $this->groupId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->groupName,
            $this->groupId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
