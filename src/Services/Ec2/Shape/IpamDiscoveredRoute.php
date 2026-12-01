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
 * Contains information about a BGP route discovered by IPAM resource discovery.
 */
final class IpamDiscoveredRoute implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#IpamDiscoveredRoute';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPAM_RESOURCE_DISCOVERY_ID;
    private static Schema $SCHEMA_RESOURCE_REGION;
    private static Schema $SCHEMA_RESOURCE_OWNER_ID;
    private static Schema $SCHEMA_CIDR;
    private static Schema $SCHEMA_ASN;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_ADVERTISEMENT_TYPE;
    private static Schema $SCHEMA_NETWORK_BORDER_GROUP;
    private static Schema $SCHEMA_POOL_ID;
    private static Schema $SCHEMA_IPAM_POOL_ID;
    private static Schema $SCHEMA_SAMPLE_TIME;

    public readonly ?IpamByoipCidrState $state;
    public readonly ?IpamByoipAdvertisementType $advertisementType;

    /**
     * @param ?string $ipamResourceDiscoveryId The ID of the IPAM resource discovery that discovered the route.
     * @param ?string $resourceRegion The Amazon Web Services Region where the route was discovered.
     * @param ?string $resourceOwnerId The ID of the resource owner.
     * @param ?string $cidr The IP address prefix of the discovered route in CIDR notation.
     * @param ?string $asn The Autonomous System Number (ASN) that originates the route.
     * @param ?IpamByoipCidrState $state The state of the BYOIP CIDR. Possible values: advertised - The CIDR is being
     *        advertised. deprovisioned - The CIDR has been deprovisioned. failed-deprovision - Deprovisioning failed.
     *        failed-provision - Provisioning failed. pending-deprovision - Deprovisioning is in progress. pending-provision
     * -
     *        Provisioning is in progress. provisioned - The CIDR is provisioned. provisioned-not-publicly-advertisable -
     * The CIDR
     *        is provisioned but not publicly advertisable.
     * @param ?IpamByoipAdvertisementType $advertisementType The advertisement type of the route. Possible values: regional
     *        - The IP address is advertised from a single location (regional services such as Amazon EC2). global - The IP
     * address
     *        is advertised from multiple global locations simultaneously (global services such as Amazon CloudFront).
     * @param ?string $networkBorderGroup The network border group for the route.
     * @param ?string $poolId The ID of the BYOIP pool associated with the route.
     * @param ?string $ipamPoolId The ID of the IPAM pool associated with the route.
     * @param ?float $sampleTime The time when the route was last sampled.
     */
    public function __construct(
        public readonly ?string $ipamResourceDiscoveryId = null,
        public readonly ?string $resourceRegion = null,
        public readonly ?string $resourceOwnerId = null,
        public readonly ?string $cidr = null,
        public readonly ?string $asn = null,
        IpamByoipCidrState|string|null $state = null,
        IpamByoipAdvertisementType|string|null $advertisementType = null,
        public readonly ?string $networkBorderGroup = null,
        public readonly ?string $poolId = null,
        public readonly ?string $ipamPoolId = null,
        public readonly ?float $sampleTime = null
    ) {
        $this->state = $state === null || $state instanceof IpamByoipCidrState ? $state : IpamByoipCidrState::fromValue($state);
        $this->advertisementType = $advertisementType === null || $advertisementType instanceof IpamByoipAdvertisementType ? $advertisementType : IpamByoipAdvertisementType::fromValue($advertisementType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ipamDiscoveredRoute();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPAM_RESOURCE_DISCOVERY_ID = $m[0];
        self::$SCHEMA_RESOURCE_REGION = $m[1];
        self::$SCHEMA_RESOURCE_OWNER_ID = $m[2];
        self::$SCHEMA_CIDR = $m[3];
        self::$SCHEMA_ASN = $m[4];
        self::$SCHEMA_STATE = $m[5];
        self::$SCHEMA_ADVERTISEMENT_TYPE = $m[6];
        self::$SCHEMA_NETWORK_BORDER_GROUP = $m[7];
        self::$SCHEMA_POOL_ID = $m[8];
        self::$SCHEMA_IPAM_POOL_ID = $m[9];
        self::$SCHEMA_SAMPLE_TIME = $m[10];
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
        if (isset($this->ipamResourceDiscoveryId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_RESOURCE_DISCOVERY_ID, $this->ipamResourceDiscoveryId, 0);
        }
        if (isset($this->resourceRegion)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_REGION, $this->resourceRegion, 1);
        }
        if (isset($this->resourceOwnerId)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_OWNER_ID, $this->resourceOwnerId, 2);
        }
        if (isset($this->cidr)) {
            $serializer->serializeString(self::$SCHEMA_CIDR, $this->cidr, 3);
        }
        if (isset($this->asn)) {
            $serializer->serializeString(self::$SCHEMA_ASN, $this->asn, 4);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 5);
        }
        if (isset($this->advertisementType)) {
            $serializer->serializeString(self::$SCHEMA_ADVERTISEMENT_TYPE, $this->advertisementType->value, 6);
        }
        if (isset($this->networkBorderGroup)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_BORDER_GROUP, $this->networkBorderGroup, 7);
        }
        if (isset($this->poolId)) {
            $serializer->serializeString(self::$SCHEMA_POOL_ID, $this->poolId, 8);
        }
        if (isset($this->ipamPoolId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_POOL_ID, $this->ipamPoolId, 9);
        }
        if (isset($this->sampleTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_SAMPLE_TIME, $this->sampleTime, 10);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ipamResourceDiscoveryId,
            1 => $this->resourceRegion,
            2 => $this->resourceOwnerId,
            3 => $this->cidr,
            4 => $this->asn,
            5 => $this->state,
            6 => $this->advertisementType,
            7 => $this->networkBorderGroup,
            8 => $this->poolId,
            9 => $this->ipamPoolId,
            10 => $this->sampleTime,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ipamResourceDiscoveryId,
            $this->resourceRegion,
            $this->resourceOwnerId,
            $this->cidr,
            $this->asn,
            $this->state,
            $this->advertisementType,
            $this->networkBorderGroup,
            $this->poolId,
            $this->ipamPoolId,
            $this->sampleTime
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
