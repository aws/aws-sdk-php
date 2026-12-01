<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\TransitGatewayAttachmentNatGatewaySupportState;
use Aws\Services\Ec2\Shape\TransitGatewayAttachmentNatSystemRouteSupportValue;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class ModifyTransitGatewayAttachmentNatConfigurationResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyTransitGatewayAttachmentNatConfigurationResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID;
    private static Schema $SCHEMA_NAT_GATEWAY_SUPPORT;
    private static Schema $SCHEMA_NAT_SYSTEM_ROUTE_SUPPORT;
    private static Schema $SCHEMA_NAT_GATEWAY_RULES;

    public readonly ?TransitGatewayAttachmentNatGatewaySupportState $natGatewaySupport;
    public readonly ?TransitGatewayAttachmentNatSystemRouteSupportValue $natSystemRouteSupport;

    /**
     * @param ?string $transitGatewayAttachmentId The ID of the transit gateway attachment.
     * @param ?TransitGatewayAttachmentNatGatewaySupportState $natGatewaySupport The state of NAT gateway support for the
     *        attachment.
     * @param ?TransitGatewayAttachmentNatSystemRouteSupportValue $natSystemRouteSupport Specifies whether the transit
     *        gateway installs routes for the NAT CIDRs in the route tables to which the attachment propagates.
     * @param list<\Aws\Services\Ec2\Shape\TransitGatewayNatRule>|null $natGatewayRules
     */
    public function __construct(
        public readonly ?string $transitGatewayAttachmentId = null,
        TransitGatewayAttachmentNatGatewaySupportState|string|null $natGatewaySupport = null,
        TransitGatewayAttachmentNatSystemRouteSupportValue|string|null $natSystemRouteSupport = null,
        public readonly ?array $natGatewayRules = null
    ) {
        $this->natGatewaySupport = $natGatewaySupport === null || $natGatewaySupport instanceof TransitGatewayAttachmentNatGatewaySupportState ? $natGatewaySupport : TransitGatewayAttachmentNatGatewaySupportState::fromValue($natGatewaySupport);
        $this->natSystemRouteSupport = $natSystemRouteSupport === null || $natSystemRouteSupport instanceof TransitGatewayAttachmentNatSystemRouteSupportValue ? $natSystemRouteSupport : TransitGatewayAttachmentNatSystemRouteSupportValue::fromValue($natSystemRouteSupport);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyTransitGatewayAttachmentNatConfigurationResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID = $m[0];
        self::$SCHEMA_NAT_GATEWAY_SUPPORT = $m[1];
        self::$SCHEMA_NAT_SYSTEM_ROUTE_SUPPORT = $m[2];
        self::$SCHEMA_NAT_GATEWAY_RULES = $m[3];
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
        if (isset($this->transitGatewayAttachmentId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID, $this->transitGatewayAttachmentId, 0);
        }
        if (isset($this->natGatewaySupport)) {
            $serializer->serializeString(self::$SCHEMA_NAT_GATEWAY_SUPPORT, $this->natGatewaySupport->value, 1);
        }
        if (isset($this->natSystemRouteSupport)) {
            $serializer->serializeString(self::$SCHEMA_NAT_SYSTEM_ROUTE_SUPPORT, $this->natSystemRouteSupport->value, 2);
        }
        if (isset($this->natGatewayRules)) {
            $serializer->serializeList(self::$SCHEMA_NAT_GATEWAY_RULES, $this->natGatewayRules, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->transitGatewayAttachmentId,
            1 => $this->natGatewaySupport,
            2 => $this->natSystemRouteSupport,
            3 => $this->natGatewayRules,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->transitGatewayAttachmentId,
            $this->natGatewaySupport,
            $this->natSystemRouteSupport,
            $this->natGatewayRules
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
