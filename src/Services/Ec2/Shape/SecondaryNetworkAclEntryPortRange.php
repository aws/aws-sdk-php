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
 * Describes a range of ports for a secondary network ACL entry.
 */
final class SecondaryNetworkAclEntryPortRange implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SecondaryNetworkAclEntryPortRange';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FROM;
    private static Schema $SCHEMA_TO;

    /**
     * @param ?int $from The first port in the range, or -1 (all ports) for a protocol other than TCP (protocol 6) or UDP
     *        (protocol 17).
     * @param ?int $to The last port in the range, or -1 (all ports) for a protocol other than TCP (protocol 6) or UDP
     *        (protocol 17).
     */
    public function __construct(
        public readonly ?int $from = null,
        public readonly ?int $to = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::secondaryNetworkAclEntryPortRange();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FROM = $m[0];
        self::$SCHEMA_TO = $m[1];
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
        if (isset($this->from)) {
            $serializer->serializeInteger(self::$SCHEMA_FROM, $this->from, 0);
        }
        if (isset($this->to)) {
            $serializer->serializeInteger(self::$SCHEMA_TO, $this->to, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->from,
            1 => $this->to,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->from,
            $this->to
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
