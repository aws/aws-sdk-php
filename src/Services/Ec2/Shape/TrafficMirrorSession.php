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
 * Describes a Traffic Mirror session.
 */
final class TrafficMirrorSession implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TrafficMirrorSession';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRAFFIC_MIRROR_SESSION_ID;
    private static Schema $SCHEMA_TRAFFIC_MIRROR_TARGET_ID;
    private static Schema $SCHEMA_TRAFFIC_MIRROR_FILTER_ID;
    private static Schema $SCHEMA_NETWORK_INTERFACE_ID;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_PACKET_LENGTH;
    private static Schema $SCHEMA_SESSION_NUMBER;
    private static Schema $SCHEMA_VIRTUAL_NETWORK_ID;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_TAGS;

    /**
     * @param ?string $trafficMirrorSessionId The ID for the Traffic Mirror session.
     * @param ?string $trafficMirrorTargetId The ID of the Traffic Mirror target.
     * @param ?string $trafficMirrorFilterId The ID of the Traffic Mirror filter.
     * @param ?string $networkInterfaceId The ID of the Traffic Mirror session's network interface.
     * @param ?string $ownerId The ID of the account that owns the Traffic Mirror session.
     * @param ?int $packetLength The number of bytes in each packet to mirror. These are the bytes after the VXLAN header.
     *        To mirror a subset, set this to the length (in bytes) to mirror. For example, if you set this value to 100,
     * then the
     *        first 100 bytes that meet the filter criteria are copied to the target. Do not specify this parameter when you
     * want
     *        to mirror the entire packet
     * @param ?int $sessionNumber The session number determines the order in which sessions are evaluated when an interface
     *        is used by multiple sessions. The first session with a matching filter is the one that mirrors the packets.
     * Valid
     *        values are 1-32766.
     * @param ?int $virtualNetworkId The virtual network ID associated with the Traffic Mirror session.
     * @param ?string $description The description of the Traffic Mirror session.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $trafficMirrorSessionId = null,
        public readonly ?string $trafficMirrorTargetId = null,
        public readonly ?string $trafficMirrorFilterId = null,
        public readonly ?string $networkInterfaceId = null,
        public readonly ?string $ownerId = null,
        public readonly ?int $packetLength = null,
        public readonly ?int $sessionNumber = null,
        public readonly ?int $virtualNetworkId = null,
        public readonly ?string $description = null,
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
        $s = Schemas::trafficMirrorSession();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRAFFIC_MIRROR_SESSION_ID = $m[0];
        self::$SCHEMA_TRAFFIC_MIRROR_TARGET_ID = $m[1];
        self::$SCHEMA_TRAFFIC_MIRROR_FILTER_ID = $m[2];
        self::$SCHEMA_NETWORK_INTERFACE_ID = $m[3];
        self::$SCHEMA_OWNER_ID = $m[4];
        self::$SCHEMA_PACKET_LENGTH = $m[5];
        self::$SCHEMA_SESSION_NUMBER = $m[6];
        self::$SCHEMA_VIRTUAL_NETWORK_ID = $m[7];
        self::$SCHEMA_DESCRIPTION = $m[8];
        self::$SCHEMA_TAGS = $m[9];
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
        if (isset($this->trafficMirrorSessionId)) {
            $serializer->serializeString(self::$SCHEMA_TRAFFIC_MIRROR_SESSION_ID, $this->trafficMirrorSessionId, 0);
        }
        if (isset($this->trafficMirrorTargetId)) {
            $serializer->serializeString(self::$SCHEMA_TRAFFIC_MIRROR_TARGET_ID, $this->trafficMirrorTargetId, 1);
        }
        if (isset($this->trafficMirrorFilterId)) {
            $serializer->serializeString(self::$SCHEMA_TRAFFIC_MIRROR_FILTER_ID, $this->trafficMirrorFilterId, 2);
        }
        if (isset($this->networkInterfaceId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INTERFACE_ID, $this->networkInterfaceId, 3);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 4);
        }
        if (isset($this->packetLength)) {
            $serializer->serializeInteger(self::$SCHEMA_PACKET_LENGTH, $this->packetLength, 5);
        }
        if (isset($this->sessionNumber)) {
            $serializer->serializeInteger(self::$SCHEMA_SESSION_NUMBER, $this->sessionNumber, 6);
        }
        if (isset($this->virtualNetworkId)) {
            $serializer->serializeInteger(self::$SCHEMA_VIRTUAL_NETWORK_ID, $this->virtualNetworkId, 7);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 8);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 9);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->trafficMirrorSessionId,
            1 => $this->trafficMirrorTargetId,
            2 => $this->trafficMirrorFilterId,
            3 => $this->networkInterfaceId,
            4 => $this->ownerId,
            5 => $this->packetLength,
            6 => $this->sessionNumber,
            7 => $this->virtualNetworkId,
            8 => $this->description,
            9 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->trafficMirrorSessionId,
            $this->trafficMirrorTargetId,
            $this->trafficMirrorFilterId,
            $this->networkInterfaceId,
            $this->ownerId,
            $this->packetLength,
            $this->sessionNumber,
            $this->virtualNetworkId,
            $this->description,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
