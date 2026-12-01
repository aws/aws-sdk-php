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
 * Describes a VPC peering connection.
 */
final class VpcPeeringConnection implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VpcPeeringConnection';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ACCEPTER_VPC_INFO;
    private static Schema $SCHEMA_EXPIRATION_TIME;
    private static Schema $SCHEMA_REQUESTER_VPC_INFO;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_VPC_PEERING_CONNECTION_ID;
    private static Schema $SCHEMA_MULTIPATH_RESILIENCE_STATUS;

    public readonly ?MultipathResilienceStatus $multipathResilienceStatus;

    /**
     * @param ?VpcPeeringConnectionVpcInfo $accepterVpcInfo Information about the accepter VPC. CIDR block information is
     *        only returned when describing an active VPC peering connection.
     * @param ?float $expirationTime The time that an unaccepted VPC peering connection will expire.
     * @param ?VpcPeeringConnectionVpcInfo $requesterVpcInfo Information about the requester VPC. CIDR block information is
     *        only returned when describing an active VPC peering connection.
     * @param ?VpcPeeringConnectionStateReason $status The status of the VPC peering connection.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?string $vpcPeeringConnectionId The ID of the VPC peering connection.
     * @param ?MultipathResilienceStatus $multipathResilienceStatus The multipath resilience status of the VPC peering
     *        connection. The possible values are: enabled – Both the requester and the accepter allow multipath
     * resilience.
     *        pending – Either the requester or the accepter allows multipath resilience, but not both. disabled –
     * Neither the
     *        requester nor the accepter allows multipath resilience.
     */
    public function __construct(
        public readonly ?VpcPeeringConnectionVpcInfo $accepterVpcInfo = null,
        public readonly ?float $expirationTime = null,
        public readonly ?VpcPeeringConnectionVpcInfo $requesterVpcInfo = null,
        public readonly ?VpcPeeringConnectionStateReason $status = null,
        public readonly ?array $tags = null,
        public readonly ?string $vpcPeeringConnectionId = null,
        MultipathResilienceStatus|string|null $multipathResilienceStatus = null
    ) {
        $this->multipathResilienceStatus = $multipathResilienceStatus === null || $multipathResilienceStatus instanceof MultipathResilienceStatus ? $multipathResilienceStatus : MultipathResilienceStatus::fromValue($multipathResilienceStatus);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::vpcPeeringConnection();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ACCEPTER_VPC_INFO = $m[0];
        self::$SCHEMA_EXPIRATION_TIME = $m[1];
        self::$SCHEMA_REQUESTER_VPC_INFO = $m[2];
        self::$SCHEMA_STATUS = $m[3];
        self::$SCHEMA_TAGS = $m[4];
        self::$SCHEMA_VPC_PEERING_CONNECTION_ID = $m[5];
        self::$SCHEMA_MULTIPATH_RESILIENCE_STATUS = $m[6];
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
        if (isset($this->accepterVpcInfo)) {
            $serializer->serializeStruct(self::$SCHEMA_ACCEPTER_VPC_INFO, $this->accepterVpcInfo, 0);
        }
        if (isset($this->expirationTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_EXPIRATION_TIME, $this->expirationTime, 1);
        }
        if (isset($this->requesterVpcInfo)) {
            $serializer->serializeStruct(self::$SCHEMA_REQUESTER_VPC_INFO, $this->requesterVpcInfo, 2);
        }
        if (isset($this->status)) {
            $serializer->serializeStruct(self::$SCHEMA_STATUS, $this->status, 3);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 4);
        }
        if (isset($this->vpcPeeringConnectionId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_PEERING_CONNECTION_ID, $this->vpcPeeringConnectionId, 5);
        }
        if (isset($this->multipathResilienceStatus)) {
            $serializer->serializeString(self::$SCHEMA_MULTIPATH_RESILIENCE_STATUS, $this->multipathResilienceStatus->value, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->accepterVpcInfo,
            1 => $this->expirationTime,
            2 => $this->requesterVpcInfo,
            3 => $this->status,
            4 => $this->tags,
            5 => $this->vpcPeeringConnectionId,
            6 => $this->multipathResilienceStatus,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->accepterVpcInfo,
            $this->expirationTime,
            $this->requesterVpcInfo,
            $this->status,
            $this->tags,
            $this->vpcPeeringConnectionId,
            $this->multipathResilienceStatus
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
