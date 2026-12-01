<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\PeeringConnectionOptions;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class ModifyVpcPeeringConnectionOptionsResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyVpcPeeringConnectionOptionsResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ACCEPTER_PEERING_CONNECTION_OPTIONS;
    private static Schema $SCHEMA_REQUESTER_PEERING_CONNECTION_OPTIONS;

    /**
     * @param ?PeeringConnectionOptions $accepterPeeringConnectionOptions Information about the VPC peering connection
     *        options for the accepter VPC.
     * @param ?PeeringConnectionOptions $requesterPeeringConnectionOptions Information about the VPC peering connection
     *        options for the requester VPC.
     */
    public function __construct(
        public readonly ?PeeringConnectionOptions $accepterPeeringConnectionOptions = null,
        public readonly ?PeeringConnectionOptions $requesterPeeringConnectionOptions = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyVpcPeeringConnectionOptionsResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ACCEPTER_PEERING_CONNECTION_OPTIONS = $m[0];
        self::$SCHEMA_REQUESTER_PEERING_CONNECTION_OPTIONS = $m[1];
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
        if (isset($this->accepterPeeringConnectionOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_ACCEPTER_PEERING_CONNECTION_OPTIONS, $this->accepterPeeringConnectionOptions, 0);
        }
        if (isset($this->requesterPeeringConnectionOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_REQUESTER_PEERING_CONNECTION_OPTIONS, $this->requesterPeeringConnectionOptions, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->accepterPeeringConnectionOptions,
            1 => $this->requesterPeeringConnectionOptions,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->accepterPeeringConnectionOptions,
            $this->requesterPeeringConnectionOptions
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
