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
 * Describes the VPC peering connection options.
 */
final class VpcPeeringConnectionOptionsDescription implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VpcPeeringConnectionOptionsDescription';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ALLOW_DNS_RESOLUTION_FROM_REMOTE_VPC;
    private static Schema $SCHEMA_ALLOW_EGRESS_FROM_LOCAL_CLASSIC_LINK_TO_REMOTE_VPC;
    private static Schema $SCHEMA_ALLOW_EGRESS_FROM_LOCAL_VPC_TO_REMOTE_CLASSIC_LINK;
    private static Schema $SCHEMA_ALLOW_MULTIPATH_RESILIENCE;
    private static Schema $SCHEMA_MULTIPATH_RESILIENCE_MODE;

    public readonly ?MultipathResilienceMode $multipathResilienceMode;

    /**
     * @param ?bool $allowDnsResolutionFromRemoteVpc Indicates whether a local VPC can resolve public DNS hostnames to
     *        private IP addresses when queried from instances in a peer VPC.
     * @param ?bool $allowEgressFromLocalClassicLinkToRemoteVpc Deprecated.
     * @param ?bool $allowEgressFromLocalVpcToRemoteClassicLink Deprecated.
     * @param ?bool $allowMultipathResilience Indicates whether this side of the VPC peering connection allows multipath
     *        resilience.
     * @param ?MultipathResilienceMode $multipathResilienceMode The multipath resilience mode for this side of the VPC
     *        peering connection. This value is present only when this side allows multipath resilience.
     */
    public function __construct(
        public readonly ?bool $allowDnsResolutionFromRemoteVpc = null,
        public readonly ?bool $allowEgressFromLocalClassicLinkToRemoteVpc = null,
        public readonly ?bool $allowEgressFromLocalVpcToRemoteClassicLink = null,
        public readonly ?bool $allowMultipathResilience = null,
        MultipathResilienceMode|string|null $multipathResilienceMode = null
    ) {
        $this->multipathResilienceMode = $multipathResilienceMode === null || $multipathResilienceMode instanceof MultipathResilienceMode ? $multipathResilienceMode : MultipathResilienceMode::fromValue($multipathResilienceMode);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::vpcPeeringConnectionOptionsDescription();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ALLOW_DNS_RESOLUTION_FROM_REMOTE_VPC = $m[0];
        self::$SCHEMA_ALLOW_EGRESS_FROM_LOCAL_CLASSIC_LINK_TO_REMOTE_VPC = $m[1];
        self::$SCHEMA_ALLOW_EGRESS_FROM_LOCAL_VPC_TO_REMOTE_CLASSIC_LINK = $m[2];
        self::$SCHEMA_ALLOW_MULTIPATH_RESILIENCE = $m[3];
        self::$SCHEMA_MULTIPATH_RESILIENCE_MODE = $m[4];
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
        if (isset($this->allowDnsResolutionFromRemoteVpc)) {
            $serializer->serializeBoolean(self::$SCHEMA_ALLOW_DNS_RESOLUTION_FROM_REMOTE_VPC, $this->allowDnsResolutionFromRemoteVpc, 0);
        }
        if (isset($this->allowEgressFromLocalClassicLinkToRemoteVpc)) {
            $serializer->serializeBoolean(self::$SCHEMA_ALLOW_EGRESS_FROM_LOCAL_CLASSIC_LINK_TO_REMOTE_VPC, $this->allowEgressFromLocalClassicLinkToRemoteVpc, 1);
        }
        if (isset($this->allowEgressFromLocalVpcToRemoteClassicLink)) {
            $serializer->serializeBoolean(self::$SCHEMA_ALLOW_EGRESS_FROM_LOCAL_VPC_TO_REMOTE_CLASSIC_LINK, $this->allowEgressFromLocalVpcToRemoteClassicLink, 2);
        }
        if (isset($this->allowMultipathResilience)) {
            $serializer->serializeBoolean(self::$SCHEMA_ALLOW_MULTIPATH_RESILIENCE, $this->allowMultipathResilience, 3);
        }
        if (isset($this->multipathResilienceMode)) {
            $serializer->serializeString(self::$SCHEMA_MULTIPATH_RESILIENCE_MODE, $this->multipathResilienceMode->value, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->allowDnsResolutionFromRemoteVpc,
            1 => $this->allowEgressFromLocalClassicLinkToRemoteVpc,
            2 => $this->allowEgressFromLocalVpcToRemoteClassicLink,
            3 => $this->allowMultipathResilience,
            4 => $this->multipathResilienceMode,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->allowDnsResolutionFromRemoteVpc,
            $this->allowEgressFromLocalClassicLinkToRemoteVpc,
            $this->allowEgressFromLocalVpcToRemoteClassicLink,
            $this->allowMultipathResilience,
            $this->multipathResilienceMode
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
