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
 * Describes the direction and rule number that identify an entry in a secondary network ACL.
 */
final class SecondaryNetworkAclEntryKeyRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SecondaryNetworkAclEntryKeyRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DIRECTION;
    private static Schema $SCHEMA_RULE_NUMBER;

    public readonly ?SecondaryNetworkAclEntryDirection $direction;

    /**
     * @param ?SecondaryNetworkAclEntryDirection $direction The direction of traffic that the entry applies to.
     * @param ?int $ruleNumber The rule number of the entry. Constraints: Positive integer from 1 to 32766.
     */
    public function __construct(
        SecondaryNetworkAclEntryDirection|string|null $direction = null,
        public readonly ?int $ruleNumber = null
    ) {
        $this->direction = $direction === null || $direction instanceof SecondaryNetworkAclEntryDirection ? $direction : SecondaryNetworkAclEntryDirection::fromValue($direction);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::secondaryNetworkAclEntryKeyRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DIRECTION = $m[0];
        self::$SCHEMA_RULE_NUMBER = $m[1];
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
        if (isset($this->direction)) {
            $serializer->serializeString(self::$SCHEMA_DIRECTION, $this->direction->value, 0);
        }
        if (isset($this->ruleNumber)) {
            $serializer->serializeInteger(self::$SCHEMA_RULE_NUMBER, $this->ruleNumber, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->direction,
            1 => $this->ruleNumber,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->direction,
            $this->ruleNumber
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
