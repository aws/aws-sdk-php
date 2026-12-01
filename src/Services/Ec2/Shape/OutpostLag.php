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
 * Describes an Outpost link aggregation group (LAG).
 */
final class OutpostLag implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#OutpostLag';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_OUTPOST_ARN;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_OUTPOST_LAG_ID;
    private static Schema $SCHEMA_LOCAL_GATEWAY_VIRTUAL_INTERFACE_IDS;
    private static Schema $SCHEMA_SERVICE_LINK_VIRTUAL_INTERFACE_IDS;
    private static Schema $SCHEMA_TAGS;

    /**
     * @param ?string $outpostArn The Amazon Resource Number (ARN) of the Outpost LAG.
     * @param ?string $ownerId The ID of the Outpost LAG owner.
     * @param ?string $state The current state of the Outpost LAG.
     * @param ?string $outpostLagId The ID of the Outpost LAG.
     * @param list<string>|null $localGatewayVirtualInterfaceIds
     * @param list<string>|null $serviceLinkVirtualInterfaceIds
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $outpostArn = null,
        public readonly ?string $ownerId = null,
        public readonly ?string $state = null,
        public readonly ?string $outpostLagId = null,
        public readonly ?array $localGatewayVirtualInterfaceIds = null,
        public readonly ?array $serviceLinkVirtualInterfaceIds = null,
        public readonly ?array $tags = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::outpostLag();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_OUTPOST_ARN = $m[0];
        self::$SCHEMA_OWNER_ID = $m[1];
        self::$SCHEMA_STATE = $m[2];
        self::$SCHEMA_OUTPOST_LAG_ID = $m[3];
        self::$SCHEMA_LOCAL_GATEWAY_VIRTUAL_INTERFACE_IDS = $m[4];
        self::$SCHEMA_SERVICE_LINK_VIRTUAL_INTERFACE_IDS = $m[5];
        self::$SCHEMA_TAGS = $m[6];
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
        if (isset($this->outpostArn)) {
            $serializer->serializeString(self::$SCHEMA_OUTPOST_ARN, $this->outpostArn, 0);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 1);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state, 2);
        }
        if (isset($this->outpostLagId)) {
            $serializer->serializeString(self::$SCHEMA_OUTPOST_LAG_ID, $this->outpostLagId, 3);
        }
        if (isset($this->localGatewayVirtualInterfaceIds)) {
            $serializer->serializeList(self::$SCHEMA_LOCAL_GATEWAY_VIRTUAL_INTERFACE_IDS, $this->localGatewayVirtualInterfaceIds, 4);
        }
        if (isset($this->serviceLinkVirtualInterfaceIds)) {
            $serializer->serializeList(self::$SCHEMA_SERVICE_LINK_VIRTUAL_INTERFACE_IDS, $this->serviceLinkVirtualInterfaceIds, 5);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->outpostArn,
            1 => $this->ownerId,
            2 => $this->state,
            3 => $this->outpostLagId,
            4 => $this->localGatewayVirtualInterfaceIds,
            5 => $this->serviceLinkVirtualInterfaceIds,
            6 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->outpostArn,
            $this->ownerId,
            $this->state,
            $this->outpostLagId,
            $this->localGatewayVirtualInterfaceIds,
            $this->serviceLinkVirtualInterfaceIds,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
