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
 * Describes a local gateway route table.
 */
final class LocalGatewayRouteTable implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#LocalGatewayRouteTable';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_LOCAL_GATEWAY_ROUTE_TABLE_ID;
    private static Schema $SCHEMA_LOCAL_GATEWAY_ROUTE_TABLE_ARN;
    private static Schema $SCHEMA_LOCAL_GATEWAY_ID;
    private static Schema $SCHEMA_OUTPOST_ARN;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_MODE;
    private static Schema $SCHEMA_STATE_REASON;

    public readonly ?LocalGatewayRouteTableMode $mode;

    /**
     * @param ?string $localGatewayRouteTableId The ID of the local gateway route table.
     * @param ?string $localGatewayRouteTableArn The Amazon Resource Name (ARN) of the local gateway route table.
     * @param ?string $localGatewayId The ID of the local gateway.
     * @param ?string $outpostArn The Amazon Resource Name (ARN) of the Outpost.
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the local gateway route table.
     * @param ?string $state The state of the local gateway route table.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?LocalGatewayRouteTableMode $mode The mode of the local gateway route table.
     * @param ?StateReason $stateReason Information about the state change.
     */
    public function __construct(
        public readonly ?string $localGatewayRouteTableId = null,
        public readonly ?string $localGatewayRouteTableArn = null,
        public readonly ?string $localGatewayId = null,
        public readonly ?string $outpostArn = null,
        public readonly ?string $ownerId = null,
        public readonly ?string $state = null,
        public readonly ?array $tags = null,
        LocalGatewayRouteTableMode|string|null $mode = null,
        public readonly ?StateReason $stateReason = null
    ) {
        $this->mode = $mode === null || $mode instanceof LocalGatewayRouteTableMode ? $mode : LocalGatewayRouteTableMode::fromValue($mode);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::localGatewayRouteTable();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_LOCAL_GATEWAY_ROUTE_TABLE_ID = $m[0];
        self::$SCHEMA_LOCAL_GATEWAY_ROUTE_TABLE_ARN = $m[1];
        self::$SCHEMA_LOCAL_GATEWAY_ID = $m[2];
        self::$SCHEMA_OUTPOST_ARN = $m[3];
        self::$SCHEMA_OWNER_ID = $m[4];
        self::$SCHEMA_STATE = $m[5];
        self::$SCHEMA_TAGS = $m[6];
        self::$SCHEMA_MODE = $m[7];
        self::$SCHEMA_STATE_REASON = $m[8];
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
        if (isset($this->localGatewayRouteTableId)) {
            $serializer->serializeString(self::$SCHEMA_LOCAL_GATEWAY_ROUTE_TABLE_ID, $this->localGatewayRouteTableId, 0);
        }
        if (isset($this->localGatewayRouteTableArn)) {
            $serializer->serializeString(self::$SCHEMA_LOCAL_GATEWAY_ROUTE_TABLE_ARN, $this->localGatewayRouteTableArn, 1);
        }
        if (isset($this->localGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_LOCAL_GATEWAY_ID, $this->localGatewayId, 2);
        }
        if (isset($this->outpostArn)) {
            $serializer->serializeString(self::$SCHEMA_OUTPOST_ARN, $this->outpostArn, 3);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 4);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state, 5);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 6);
        }
        if (isset($this->mode)) {
            $serializer->serializeString(self::$SCHEMA_MODE, $this->mode->value, 7);
        }
        if (isset($this->stateReason)) {
            $serializer->serializeStruct(self::$SCHEMA_STATE_REASON, $this->stateReason, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->localGatewayRouteTableId,
            1 => $this->localGatewayRouteTableArn,
            2 => $this->localGatewayId,
            3 => $this->outpostArn,
            4 => $this->ownerId,
            5 => $this->state,
            6 => $this->tags,
            7 => $this->mode,
            8 => $this->stateReason,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->localGatewayRouteTableId,
            $this->localGatewayRouteTableArn,
            $this->localGatewayId,
            $this->outpostArn,
            $this->ownerId,
            $this->state,
            $this->tags,
            $this->mode,
            $this->stateReason
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
