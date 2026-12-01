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
 * Describes a path statement.
 */
final class PathStatementRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#PathStatementRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PACKET_HEADER_STATEMENT;
    private static Schema $SCHEMA_RESOURCE_STATEMENT;

    /**
     * @param ?PacketHeaderStatementRequest $packetHeaderStatement The packet header statement.
     * @param ?ResourceStatementRequest $resourceStatement The resource statement.
     */
    public function __construct(
        public readonly ?PacketHeaderStatementRequest $packetHeaderStatement = null,
        public readonly ?ResourceStatementRequest $resourceStatement = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::pathStatementRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PACKET_HEADER_STATEMENT = $m[0];
        self::$SCHEMA_RESOURCE_STATEMENT = $m[1];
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
        if (isset($this->packetHeaderStatement)) {
            $serializer->serializeStruct(self::$SCHEMA_PACKET_HEADER_STATEMENT, $this->packetHeaderStatement, 0);
        }
        if (isset($this->resourceStatement)) {
            $serializer->serializeStruct(self::$SCHEMA_RESOURCE_STATEMENT, $this->resourceStatement, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->packetHeaderStatement,
            1 => $this->resourceStatement,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->packetHeaderStatement,
            $this->resourceStatement
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
