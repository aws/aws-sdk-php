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
 * Describes whether dynamic routing is enabled or disabled for the transit gateway peering request.
 */
final class CreateTransitGatewayPeeringAttachmentRequestOptions implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateTransitGatewayPeeringAttachmentRequestOptions';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DYNAMIC_ROUTING;
    private static Schema $SCHEMA_ALLOW_MULTIPATH_RESILIENCE;
    private static Schema $SCHEMA_MULTIPATH_RESILIENCE_MODE;

    public readonly ?DynamicRoutingValue $dynamicRouting;
    public readonly ?TransitGatewayPeeringAttachmentMultipathResilienceMode $multipathResilienceMode;

    /**
     * @param ?DynamicRoutingValue $dynamicRouting Indicates whether dynamic routing is enabled or disabled.
     * @param ?bool $allowMultipathResilience Specifies whether you allow multipath resilience for the requester side of the
     *        transit gateway peering attachment. Multipath resilience is supported only for inter-Region transit gateway
     * peering
     *        attachments between supported Regions. It takes effect only when both the requester and the accepter allow it.
     * If you
     *        don't specify this parameter, the default is false.
     * @param ?TransitGatewayPeeringAttachmentMultipathResilienceMode $multipathResilienceMode The multipath resilience
     *        mode. You can specify this parameter only if AllowMultipathResilience is true. The following value is valid:
     *        always-on – Replicates traffic across multiple network paths while multipath resilience is in effect. If
     *        AllowMultipathResilience is true and you don't specify a mode, the default is always-on.
     */
    public function __construct(
        DynamicRoutingValue|string|null $dynamicRouting = null,
        public readonly ?bool $allowMultipathResilience = null,
        TransitGatewayPeeringAttachmentMultipathResilienceMode|string|null $multipathResilienceMode = null
    ) {
        $this->dynamicRouting = $dynamicRouting === null || $dynamicRouting instanceof DynamicRoutingValue ? $dynamicRouting : DynamicRoutingValue::fromValue($dynamicRouting);
        $this->multipathResilienceMode = $multipathResilienceMode === null || $multipathResilienceMode instanceof TransitGatewayPeeringAttachmentMultipathResilienceMode ? $multipathResilienceMode : TransitGatewayPeeringAttachmentMultipathResilienceMode::fromValue($multipathResilienceMode);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createTransitGatewayPeeringAttachmentRequestOptions();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DYNAMIC_ROUTING = $m[0];
        self::$SCHEMA_ALLOW_MULTIPATH_RESILIENCE = $m[1];
        self::$SCHEMA_MULTIPATH_RESILIENCE_MODE = $m[2];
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
        if (isset($this->allowMultipathResilience)) {
            $serializer->serializeBoolean(self::$SCHEMA_ALLOW_MULTIPATH_RESILIENCE, $this->allowMultipathResilience, 1);
        }
        if (isset($this->multipathResilienceMode)) {
            $serializer->serializeString(self::$SCHEMA_MULTIPATH_RESILIENCE_MODE, $this->multipathResilienceMode->value, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->dynamicRouting,
            1 => $this->allowMultipathResilience,
            2 => $this->multipathResilienceMode,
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
            $this->allowMultipathResilience,
            $this->multipathResilienceMode
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
