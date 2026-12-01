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
 * Contains information about a route protection finding, including the RPKI validation status of a BYOIP route
 * announcement.
 */
final class IpamRouteProtectionFinding implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#IpamRouteProtectionFinding';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RESOURCE_OWNER_ID;
    private static Schema $SCHEMA_RESOURCE_REGION;
    private static Schema $SCHEMA_IPAM_POOL_ID;
    private static Schema $SCHEMA_CIDR;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_ADVERTISEMENT_TYPE;
    private static Schema $SCHEMA_NETWORK_BORDER_GROUP;
    private static Schema $SCHEMA_POOL_ID;
    private static Schema $SCHEMA_ASN;
    private static Schema $SCHEMA_RPKI_STATUS;
    private static Schema $SCHEMA_RPKI_STRENGTH;
    private static Schema $SCHEMA_ROAS;
    private static Schema $SCHEMA_ROUTE_OVERLAPS;
    private static Schema $SCHEMA_SAMPLE_TIME;
    private static Schema $SCHEMA_ROA_SAMPLE_TIME;

    public readonly ?IpamByoipCidrState $state;
    public readonly ?IpamByoipAdvertisementType $advertisementType;
    public readonly ?IpamRpkiStatus $rpkiStatus;
    public readonly ?IpamRpkiStrength $rpkiStrength;

    /**
     * @param ?string $resourceOwnerId The ID of the resource owner.
     * @param ?string $resourceRegion The Amazon Web Services Region of the resource.
     * @param ?string $ipamPoolId The ID of the IPAM pool associated with the finding.
     * @param ?string $cidr The IP address prefix in CIDR notation.
     * @param ?IpamByoipCidrState $state The state of the BYOIP CIDR. Possible values: advertised - The CIDR is being
     *        advertised. deprovisioned - The CIDR has been deprovisioned. failed-deprovision - Deprovisioning failed.
     *        failed-provision - Provisioning failed. pending-deprovision - Deprovisioning is in progress. pending-provision
     * -
     *        Provisioning is in progress. provisioned - The CIDR is provisioned. provisioned-not-publicly-advertisable -
     * The CIDR
     *        is provisioned but not publicly advertisable.
     * @param ?IpamByoipAdvertisementType $advertisementType The advertisement type. Possible values: regional - The IP
     *        address is advertised from a single location (regional services such as Amazon EC2). global - The IP address
     * is
     *        advertised from multiple global locations simultaneously (global services such as Amazon CloudFront).
     * @param ?string $networkBorderGroup The network border group.
     * @param ?string $poolId The ID of the BYOIP pool.
     * @param ?string $asn The Autonomous System Number (ASN) that originates the route.
     * @param ?IpamRpkiStatus $rpkiStatus The RPKI validation status of the route. Possible values: valid - The route has a
     *        matching ROA that covers the prefix and origin ASN. invalid - The route has a ROA for the prefix, but the
     * origin ASN
     *        or prefix length does not match. unknown - No ROA exists for the prefix, so RPKI validation cannot be
     * performed.
     * @param ?IpamRpkiStrength $rpkiStrength The RPKI enforcement strength for the route. Possible values: strict - Invalid
     *        routes are rejected. permissive - Invalid routes are accepted but flagged.
     * @param list<\Aws\Services\Ec2\Shape\IpamRouteOriginAuthorization>|null $roas
     * @param list<\Aws\Services\Ec2\Shape\IpamRouteOverlap>|null $routeOverlaps
     * @param ?float $sampleTime The time when the route was last sampled.
     * @param ?float $roaSampleTime The time when the ROA data was last sampled.
     */
    public function __construct(
        public readonly ?string $resourceOwnerId = null,
        public readonly ?string $resourceRegion = null,
        public readonly ?string $ipamPoolId = null,
        public readonly ?string $cidr = null,
        IpamByoipCidrState|string|null $state = null,
        IpamByoipAdvertisementType|string|null $advertisementType = null,
        public readonly ?string $networkBorderGroup = null,
        public readonly ?string $poolId = null,
        public readonly ?string $asn = null,
        IpamRpkiStatus|string|null $rpkiStatus = null,
        IpamRpkiStrength|string|null $rpkiStrength = null,
        public readonly ?array $roas = null,
        public readonly ?array $routeOverlaps = null,
        public readonly ?float $sampleTime = null,
        public readonly ?float $roaSampleTime = null
    ) {
        $this->state = $state === null || $state instanceof IpamByoipCidrState ? $state : IpamByoipCidrState::fromValue($state);
        $this->advertisementType = $advertisementType === null || $advertisementType instanceof IpamByoipAdvertisementType ? $advertisementType : IpamByoipAdvertisementType::fromValue($advertisementType);
        $this->rpkiStatus = $rpkiStatus === null || $rpkiStatus instanceof IpamRpkiStatus ? $rpkiStatus : IpamRpkiStatus::fromValue($rpkiStatus);
        $this->rpkiStrength = $rpkiStrength === null || $rpkiStrength instanceof IpamRpkiStrength ? $rpkiStrength : IpamRpkiStrength::fromValue($rpkiStrength);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ipamRouteProtectionFinding();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RESOURCE_OWNER_ID = $m[0];
        self::$SCHEMA_RESOURCE_REGION = $m[1];
        self::$SCHEMA_IPAM_POOL_ID = $m[2];
        self::$SCHEMA_CIDR = $m[3];
        self::$SCHEMA_STATE = $m[4];
        self::$SCHEMA_ADVERTISEMENT_TYPE = $m[5];
        self::$SCHEMA_NETWORK_BORDER_GROUP = $m[6];
        self::$SCHEMA_POOL_ID = $m[7];
        self::$SCHEMA_ASN = $m[8];
        self::$SCHEMA_RPKI_STATUS = $m[9];
        self::$SCHEMA_RPKI_STRENGTH = $m[10];
        self::$SCHEMA_ROAS = $m[11];
        self::$SCHEMA_ROUTE_OVERLAPS = $m[12];
        self::$SCHEMA_SAMPLE_TIME = $m[13];
        self::$SCHEMA_ROA_SAMPLE_TIME = $m[14];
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
        if (isset($this->resourceOwnerId)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_OWNER_ID, $this->resourceOwnerId, 0);
        }
        if (isset($this->resourceRegion)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_REGION, $this->resourceRegion, 1);
        }
        if (isset($this->ipamPoolId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_POOL_ID, $this->ipamPoolId, 2);
        }
        if (isset($this->cidr)) {
            $serializer->serializeString(self::$SCHEMA_CIDR, $this->cidr, 3);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 4);
        }
        if (isset($this->advertisementType)) {
            $serializer->serializeString(self::$SCHEMA_ADVERTISEMENT_TYPE, $this->advertisementType->value, 5);
        }
        if (isset($this->networkBorderGroup)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_BORDER_GROUP, $this->networkBorderGroup, 6);
        }
        if (isset($this->poolId)) {
            $serializer->serializeString(self::$SCHEMA_POOL_ID, $this->poolId, 7);
        }
        if (isset($this->asn)) {
            $serializer->serializeString(self::$SCHEMA_ASN, $this->asn, 8);
        }
        if (isset($this->rpkiStatus)) {
            $serializer->serializeString(self::$SCHEMA_RPKI_STATUS, $this->rpkiStatus->value, 9);
        }
        if (isset($this->rpkiStrength)) {
            $serializer->serializeString(self::$SCHEMA_RPKI_STRENGTH, $this->rpkiStrength->value, 10);
        }
        if (isset($this->roas)) {
            $serializer->serializeList(self::$SCHEMA_ROAS, $this->roas, 11);
        }
        if (isset($this->routeOverlaps)) {
            $serializer->serializeList(self::$SCHEMA_ROUTE_OVERLAPS, $this->routeOverlaps, 12);
        }
        if (isset($this->sampleTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_SAMPLE_TIME, $this->sampleTime, 13);
        }
        if (isset($this->roaSampleTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_ROA_SAMPLE_TIME, $this->roaSampleTime, 14);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->resourceOwnerId,
            1 => $this->resourceRegion,
            2 => $this->ipamPoolId,
            3 => $this->cidr,
            4 => $this->state,
            5 => $this->advertisementType,
            6 => $this->networkBorderGroup,
            7 => $this->poolId,
            8 => $this->asn,
            9 => $this->rpkiStatus,
            10 => $this->rpkiStrength,
            11 => $this->roas,
            12 => $this->routeOverlaps,
            13 => $this->sampleTime,
            14 => $this->roaSampleTime,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->resourceOwnerId,
            $this->resourceRegion,
            $this->ipamPoolId,
            $this->cidr,
            $this->state,
            $this->advertisementType,
            $this->networkBorderGroup,
            $this->poolId,
            $this->asn,
            $this->rpkiStatus,
            $this->rpkiStrength,
            $this->roas,
            $this->routeOverlaps,
            $this->sampleTime,
            $this->roaSampleTime
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
