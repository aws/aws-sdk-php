<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyTrafficMirrorSessionRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyTrafficMirrorSessionRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRAFFIC_MIRROR_SESSION_ID;
    private static Schema $SCHEMA_TRAFFIC_MIRROR_TARGET_ID;
    private static Schema $SCHEMA_TRAFFIC_MIRROR_FILTER_ID;
    private static Schema $SCHEMA_PACKET_LENGTH;
    private static Schema $SCHEMA_SESSION_NUMBER;
    private static Schema $SCHEMA_VIRTUAL_NETWORK_ID;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_REMOVE_FIELDS;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $trafficMirrorSessionId The ID of the Traffic Mirror session.
     * @param ?string $trafficMirrorTargetId The Traffic Mirror target. The target must be in the same VPC as the source, or
     *        have a VPC peering connection with the source.
     * @param ?string $trafficMirrorFilterId The ID of the Traffic Mirror filter.
     * @param ?int $packetLength The number of bytes in each packet to mirror. These are bytes after the VXLAN header. To
     *        mirror a subset, set this to the length (in bytes) to mirror. For example, if you set this value to 100, then
     * the
     *        first 100 bytes that meet the filter criteria are copied to the target. Do not specify this parameter when you
     * want
     *        to mirror the entire packet. For sessions with Network Load Balancer (NLB) traffic mirror targets, the default
     *        PacketLength will be set to 8500. Valid values are 1-8500. Setting a PacketLength greater than 8500 will
     * result in an
     *        error response.
     * @param ?int $sessionNumber The session number determines the order in which sessions are evaluated when an interface
     *        is used by multiple sessions. The first session with a matching filter is the one that mirrors the packets.
     * Valid
     *        values are 1-32766.
     * @param ?int $virtualNetworkId The virtual network ID of the Traffic Mirror session.
     * @param ?string $description The description to assign to the Traffic Mirror session.
     * @param list<\Aws\Services\Ec2\Shape\TrafficMirrorSessionField>|null $removeFields
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $trafficMirrorSessionId = null,
        public readonly ?string $trafficMirrorTargetId = null,
        public readonly ?string $trafficMirrorFilterId = null,
        public readonly ?int $packetLength = null,
        public readonly ?int $sessionNumber = null,
        public readonly ?int $virtualNetworkId = null,
        public readonly ?string $description = null,
        public readonly ?array $removeFields = null,
        public readonly ?bool $dryRun = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyTrafficMirrorSessionRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRAFFIC_MIRROR_SESSION_ID = $m[0];
        self::$SCHEMA_TRAFFIC_MIRROR_TARGET_ID = $m[1];
        self::$SCHEMA_TRAFFIC_MIRROR_FILTER_ID = $m[2];
        self::$SCHEMA_PACKET_LENGTH = $m[3];
        self::$SCHEMA_SESSION_NUMBER = $m[4];
        self::$SCHEMA_VIRTUAL_NETWORK_ID = $m[5];
        self::$SCHEMA_DESCRIPTION = $m[6];
        self::$SCHEMA_REMOVE_FIELDS = $m[7];
        self::$SCHEMA_DRY_RUN = $m[8];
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
        if (isset($this->packetLength)) {
            $serializer->serializeInteger(self::$SCHEMA_PACKET_LENGTH, $this->packetLength, 3);
        }
        if (isset($this->sessionNumber)) {
            $serializer->serializeInteger(self::$SCHEMA_SESSION_NUMBER, $this->sessionNumber, 4);
        }
        if (isset($this->virtualNetworkId)) {
            $serializer->serializeInteger(self::$SCHEMA_VIRTUAL_NETWORK_ID, $this->virtualNetworkId, 5);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 6);
        }
        if (isset($this->removeFields)) {
            $serializer->serializeList(self::$SCHEMA_REMOVE_FIELDS, $this->removeFields, 7);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 8);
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
            3 => $this->packetLength,
            4 => $this->sessionNumber,
            5 => $this->virtualNetworkId,
            6 => $this->description,
            7 => $this->removeFields,
            8 => $this->dryRun,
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
            $this->packetLength,
            $this->sessionNumber,
            $this->virtualNetworkId,
            $this->description,
            $this->removeFields,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
