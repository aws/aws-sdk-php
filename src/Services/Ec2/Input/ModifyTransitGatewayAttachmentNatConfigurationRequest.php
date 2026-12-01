<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\TransitGatewayAttachmentNatGatewaySupportValue;
use Aws\Services\Ec2\Shape\TransitGatewayAttachmentNatSystemRouteSupportValue;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyTransitGatewayAttachmentNatConfigurationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyTransitGatewayAttachmentNatConfigurationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID;
    private static Schema $SCHEMA_NAT_GATEWAY_SUPPORT;
    private static Schema $SCHEMA_NAT_SYSTEM_ROUTE_SUPPORT;
    private static Schema $SCHEMA_NAT_GATEWAY_RULES;
    private static Schema $SCHEMA_RESET_NAT_GATEWAY_RULES;
    private static Schema $SCHEMA_DRY_RUN;

    public readonly ?TransitGatewayAttachmentNatGatewaySupportValue $natGatewaySupport;
    public readonly ?TransitGatewayAttachmentNatSystemRouteSupportValue $natSystemRouteSupport;

    /**
     * @param ?string $transitGatewayAttachmentId The ID of the transit gateway attachment.
     * @param ?TransitGatewayAttachmentNatGatewaySupportValue $natGatewaySupport Specifies whether to enable or disable NAT
     *        gateway support for the attachment. To enable NAT gateway support, the attachment must have at least one NAT
     * gateway
     *        rule. You can't modify the NAT configuration while NAT gateway support is enabling or disabling. If you omit
     * this
     *        parameter, the current value doesn't change.
     * @param ?TransitGatewayAttachmentNatSystemRouteSupportValue $natSystemRouteSupport Specifies whether the transit
     *        gateway installs routes for the NAT CIDRs in the route tables to which the attachment propagates. For VPC
     *        attachments, the transit gateway always installs these routes. You can enable or disable this option only for
     * Amazon
     *        Web Services Direct Connect gateway attachments and Site-to-Site VPN attachments that use dynamic routing. For
     * these
     *        attachments, the default is enable. If you omit this parameter, the current value doesn't change.
     * @param list<\Aws\Services\Ec2\Shape\TransitGatewayNatRuleRequest>|null $natGatewayRules
     * @param ?bool $resetNatGatewayRules Specifies whether to remove all NAT gateway rules from the attachment. If you omit
     *        this parameter, the transit gateway doesn't remove any rules. You can't specify this parameter together with
     *        NatGatewayRules. Because you can't enable NAT gateway support without rules, also set NatGatewaySupport to
     * disable in
     *        the same request if NAT gateway support is currently enabled.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $transitGatewayAttachmentId = null,
        TransitGatewayAttachmentNatGatewaySupportValue|string|null $natGatewaySupport = null,
        TransitGatewayAttachmentNatSystemRouteSupportValue|string|null $natSystemRouteSupport = null,
        public readonly ?array $natGatewayRules = null,
        public readonly ?bool $resetNatGatewayRules = null,
        public readonly ?bool $dryRun = null
    ) {
        $this->natGatewaySupport = $natGatewaySupport === null || $natGatewaySupport instanceof TransitGatewayAttachmentNatGatewaySupportValue ? $natGatewaySupport : TransitGatewayAttachmentNatGatewaySupportValue::fromValue($natGatewaySupport);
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
        $s = Schemas::modifyTransitGatewayAttachmentNatConfigurationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID = $m[0];
        self::$SCHEMA_NAT_GATEWAY_SUPPORT = $m[1];
        self::$SCHEMA_NAT_SYSTEM_ROUTE_SUPPORT = $m[2];
        self::$SCHEMA_NAT_GATEWAY_RULES = $m[3];
        self::$SCHEMA_RESET_NAT_GATEWAY_RULES = $m[4];
        self::$SCHEMA_DRY_RUN = $m[5];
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
        if (isset($this->resetNatGatewayRules)) {
            $serializer->serializeBoolean(self::$SCHEMA_RESET_NAT_GATEWAY_RULES, $this->resetNatGatewayRules, 4);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 5);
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
            4 => $this->resetNatGatewayRules,
            5 => $this->dryRun,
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
            $this->natGatewayRules,
            $this->resetNatGatewayRules,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
