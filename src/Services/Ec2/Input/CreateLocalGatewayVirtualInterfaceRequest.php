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

final class CreateLocalGatewayVirtualInterfaceRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateLocalGatewayVirtualInterfaceRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_LOCAL_GATEWAY_VIRTUAL_INTERFACE_GROUP_ID;
    private static Schema $SCHEMA_OUTPOST_LAG_ID;
    private static Schema $SCHEMA_VLAN;
    private static Schema $SCHEMA_LOCAL_ADDRESS;
    private static Schema $SCHEMA_PEER_ADDRESS;
    private static Schema $SCHEMA_PEER_BGP_ASN;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_PEER_BGP_ASN_EXTENDED;

    /**
     * @param ?string $localGatewayVirtualInterfaceGroupId The ID of the local gateway virtual interface group.
     * @param ?string $outpostLagId References the Link Aggregation Group (LAG) that connects the Outpost to on-premises
     *        network devices.
     * @param ?int $vlan The virtual local area network (VLAN) used for the local gateway virtual interface.
     * @param ?string $localAddress The IP address assigned to the local gateway virtual interface on the Outpost side. Only
     *        IPv4 is supported.
     * @param ?string $peerAddress The peer IP address for the local gateway virtual interface. Only IPv4 is supported.
     * @param ?int $peerBgpAsn The Autonomous System Number (ASN) of the Border Gateway Protocol (BGP) peer.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?int $peerBgpAsnExtended The extended 32-bit ASN of the BGP peer for use with larger ASN values.
     */
    public function __construct(
        public readonly ?string $localGatewayVirtualInterfaceGroupId = null,
        public readonly ?string $outpostLagId = null,
        public readonly ?int $vlan = null,
        public readonly ?string $localAddress = null,
        public readonly ?string $peerAddress = null,
        public readonly ?int $peerBgpAsn = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?bool $dryRun = null,
        public readonly ?int $peerBgpAsnExtended = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createLocalGatewayVirtualInterfaceRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_LOCAL_GATEWAY_VIRTUAL_INTERFACE_GROUP_ID = $m[0];
        self::$SCHEMA_OUTPOST_LAG_ID = $m[1];
        self::$SCHEMA_VLAN = $m[2];
        self::$SCHEMA_LOCAL_ADDRESS = $m[3];
        self::$SCHEMA_PEER_ADDRESS = $m[4];
        self::$SCHEMA_PEER_BGP_ASN = $m[5];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[6];
        self::$SCHEMA_DRY_RUN = $m[7];
        self::$SCHEMA_PEER_BGP_ASN_EXTENDED = $m[8];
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
        if (isset($this->localGatewayVirtualInterfaceGroupId)) {
            $serializer->serializeString(self::$SCHEMA_LOCAL_GATEWAY_VIRTUAL_INTERFACE_GROUP_ID, $this->localGatewayVirtualInterfaceGroupId, 0);
        }
        if (isset($this->outpostLagId)) {
            $serializer->serializeString(self::$SCHEMA_OUTPOST_LAG_ID, $this->outpostLagId, 1);
        }
        if (isset($this->vlan)) {
            $serializer->serializeInteger(self::$SCHEMA_VLAN, $this->vlan, 2);
        }
        if (isset($this->localAddress)) {
            $serializer->serializeString(self::$SCHEMA_LOCAL_ADDRESS, $this->localAddress, 3);
        }
        if (isset($this->peerAddress)) {
            $serializer->serializeString(self::$SCHEMA_PEER_ADDRESS, $this->peerAddress, 4);
        }
        if (isset($this->peerBgpAsn)) {
            $serializer->serializeInteger(self::$SCHEMA_PEER_BGP_ASN, $this->peerBgpAsn, 5);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 6);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 7);
        }
        if (isset($this->peerBgpAsnExtended)) {
            $serializer->serializeInteger(self::$SCHEMA_PEER_BGP_ASN_EXTENDED, $this->peerBgpAsnExtended, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->localGatewayVirtualInterfaceGroupId,
            1 => $this->outpostLagId,
            2 => $this->vlan,
            3 => $this->localAddress,
            4 => $this->peerAddress,
            5 => $this->peerBgpAsn,
            6 => $this->tagSpecifications,
            7 => $this->dryRun,
            8 => $this->peerBgpAsnExtended,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->localGatewayVirtualInterfaceGroupId,
            $this->outpostLagId,
            $this->vlan,
            $this->localAddress,
            $this->peerAddress,
            $this->peerBgpAsn,
            $this->tagSpecifications,
            $this->dryRun,
            $this->peerBgpAsnExtended
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
