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
 * Describes a VPN concentrator.
 */
final class VpnConcentrator implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VpnConcentrator';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VPN_CONCENTRATOR_ID;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ID;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID;
    private static Schema $SCHEMA_TYPE;
    private static Schema $SCHEMA_TAGS;

    /**
     * @param ?string $vpnConcentratorId The ID of the VPN concentrator.
     * @param ?string $state The current state of the VPN concentrator.
     * @param ?string $transitGatewayId The ID of the transit gateway associated with the VPN concentrator.
     * @param ?string $transitGatewayAttachmentId The ID of the transit gateway attachment for the VPN concentrator.
     * @param ?string $type The type of VPN concentrator.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $vpnConcentratorId = null,
        public readonly ?string $state = null,
        public readonly ?string $transitGatewayId = null,
        public readonly ?string $transitGatewayAttachmentId = null,
        public readonly ?string $type = null,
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
        $s = Schemas::vpnConcentrator();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VPN_CONCENTRATOR_ID = $m[0];
        self::$SCHEMA_STATE = $m[1];
        self::$SCHEMA_TRANSIT_GATEWAY_ID = $m[2];
        self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID = $m[3];
        self::$SCHEMA_TYPE = $m[4];
        self::$SCHEMA_TAGS = $m[5];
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
        if (isset($this->vpnConcentratorId)) {
            $serializer->serializeString(self::$SCHEMA_VPN_CONCENTRATOR_ID, $this->vpnConcentratorId, 0);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state, 1);
        }
        if (isset($this->transitGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ID, $this->transitGatewayId, 2);
        }
        if (isset($this->transitGatewayAttachmentId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID, $this->transitGatewayAttachmentId, 3);
        }
        if (isset($this->type)) {
            $serializer->serializeString(self::$SCHEMA_TYPE, $this->type, 4);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->vpnConcentratorId,
            1 => $this->state,
            2 => $this->transitGatewayId,
            3 => $this->transitGatewayAttachmentId,
            4 => $this->type,
            5 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->vpnConcentratorId,
            $this->state,
            $this->transitGatewayId,
            $this->transitGatewayAttachmentId,
            $this->type,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
