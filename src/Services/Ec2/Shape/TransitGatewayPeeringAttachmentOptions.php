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
 * Describes dynamic routing for the transit gateway peering attachment.
 */
final class TransitGatewayPeeringAttachmentOptions implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayPeeringAttachmentOptions';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DYNAMIC_ROUTING;
    private static Schema $SCHEMA_REQUESTER_ALLOW_MULTIPATH_RESILIENCE;
    private static Schema $SCHEMA_REQUESTER_MULTIPATH_RESILIENCE_MODE;
    private static Schema $SCHEMA_ACCEPTER_ALLOW_MULTIPATH_RESILIENCE;
    private static Schema $SCHEMA_ACCEPTER_MULTIPATH_RESILIENCE_MODE;
    private static Schema $SCHEMA_MULTIPATH_RESILIENCE_STATUS;

    public readonly ?DynamicRoutingValue $dynamicRouting;
    public readonly ?TransitGatewayPeeringAttachmentMultipathResilienceMode $requesterMultipathResilienceMode;
    public readonly ?TransitGatewayPeeringAttachmentMultipathResilienceMode $accepterMultipathResilienceMode;
    public readonly ?TransitGatewayPeeringAttachmentMultipathResilienceStatus $multipathResilienceStatus;

    /**
     * @param ?DynamicRoutingValue $dynamicRouting Describes whether dynamic routing is enabled or disabled for the transit
     *        gateway peering attachment.
     * @param ?bool $requesterAllowMultipathResilience Indicates whether the requester allows multipath resilience for the
     *        transit gateway peering attachment.
     * @param ?TransitGatewayPeeringAttachmentMultipathResilienceMode $requesterMultipathResilienceMode The multipath
     *        resilience mode for the requester. This value is present only when the requester allows multipath resilience.
     * @param ?bool $accepterAllowMultipathResilience Indicates whether the accepter allows multipath resilience for the
     *        transit gateway peering attachment.
     * @param ?TransitGatewayPeeringAttachmentMultipathResilienceMode $accepterMultipathResilienceMode The multipath
     *        resilience mode for the accepter. This value is present only when the accepter allows multipath resilience.
     * @param ?TransitGatewayPeeringAttachmentMultipathResilienceStatus $multipathResilienceStatus The multipath resilience
     *        status of the transit gateway peering attachment. The possible values are: enabled – Both the requester and
     * the
     *        accepter allow multipath resilience. pending – Either the requester or the accepter allows multipath
     * resilience,
     *        but not both. disabled – Neither the requester nor the accepter allows multipath resilience.
     */
    public function __construct(
        DynamicRoutingValue|string|null $dynamicRouting = null,
        public readonly ?bool $requesterAllowMultipathResilience = null,
        TransitGatewayPeeringAttachmentMultipathResilienceMode|string|null $requesterMultipathResilienceMode = null,
        public readonly ?bool $accepterAllowMultipathResilience = null,
        TransitGatewayPeeringAttachmentMultipathResilienceMode|string|null $accepterMultipathResilienceMode = null,
        TransitGatewayPeeringAttachmentMultipathResilienceStatus|string|null $multipathResilienceStatus = null
    ) {
        $this->dynamicRouting = $dynamicRouting === null || $dynamicRouting instanceof DynamicRoutingValue ? $dynamicRouting : DynamicRoutingValue::fromValue($dynamicRouting);
        $this->requesterMultipathResilienceMode = $requesterMultipathResilienceMode === null || $requesterMultipathResilienceMode instanceof TransitGatewayPeeringAttachmentMultipathResilienceMode ? $requesterMultipathResilienceMode : TransitGatewayPeeringAttachmentMultipathResilienceMode::fromValue($requesterMultipathResilienceMode);
        $this->accepterMultipathResilienceMode = $accepterMultipathResilienceMode === null || $accepterMultipathResilienceMode instanceof TransitGatewayPeeringAttachmentMultipathResilienceMode ? $accepterMultipathResilienceMode : TransitGatewayPeeringAttachmentMultipathResilienceMode::fromValue($accepterMultipathResilienceMode);
        $this->multipathResilienceStatus = $multipathResilienceStatus === null || $multipathResilienceStatus instanceof TransitGatewayPeeringAttachmentMultipathResilienceStatus ? $multipathResilienceStatus : TransitGatewayPeeringAttachmentMultipathResilienceStatus::fromValue($multipathResilienceStatus);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::transitGatewayPeeringAttachmentOptions();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DYNAMIC_ROUTING = $m[0];
        self::$SCHEMA_REQUESTER_ALLOW_MULTIPATH_RESILIENCE = $m[1];
        self::$SCHEMA_REQUESTER_MULTIPATH_RESILIENCE_MODE = $m[2];
        self::$SCHEMA_ACCEPTER_ALLOW_MULTIPATH_RESILIENCE = $m[3];
        self::$SCHEMA_ACCEPTER_MULTIPATH_RESILIENCE_MODE = $m[4];
        self::$SCHEMA_MULTIPATH_RESILIENCE_STATUS = $m[5];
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
        if (isset($this->dynamicRouting)) {
            $serializer->serializeString(self::$SCHEMA_DYNAMIC_ROUTING, $this->dynamicRouting->value, 0);
        }
        if (isset($this->requesterAllowMultipathResilience)) {
            $serializer->serializeBoolean(self::$SCHEMA_REQUESTER_ALLOW_MULTIPATH_RESILIENCE, $this->requesterAllowMultipathResilience, 1);
        }
        if (isset($this->requesterMultipathResilienceMode)) {
            $serializer->serializeString(self::$SCHEMA_REQUESTER_MULTIPATH_RESILIENCE_MODE, $this->requesterMultipathResilienceMode->value, 2);
        }
        if (isset($this->accepterAllowMultipathResilience)) {
            $serializer->serializeBoolean(self::$SCHEMA_ACCEPTER_ALLOW_MULTIPATH_RESILIENCE, $this->accepterAllowMultipathResilience, 3);
        }
        if (isset($this->accepterMultipathResilienceMode)) {
            $serializer->serializeString(self::$SCHEMA_ACCEPTER_MULTIPATH_RESILIENCE_MODE, $this->accepterMultipathResilienceMode->value, 4);
        }
        if (isset($this->multipathResilienceStatus)) {
            $serializer->serializeString(self::$SCHEMA_MULTIPATH_RESILIENCE_STATUS, $this->multipathResilienceStatus->value, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->dynamicRouting,
            1 => $this->requesterAllowMultipathResilience,
            2 => $this->requesterMultipathResilienceMode,
            3 => $this->accepterAllowMultipathResilience,
            4 => $this->accepterMultipathResilienceMode,
            5 => $this->multipathResilienceStatus,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->dynamicRouting,
            $this->requesterAllowMultipathResilience,
            $this->requesterMultipathResilienceMode,
            $this->accepterAllowMultipathResilience,
            $this->accepterMultipathResilienceMode,
            $this->multipathResilienceStatus
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
