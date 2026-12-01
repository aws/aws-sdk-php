<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\InternetGatewayBlockMode;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyVpcBlockPublicAccessOptionsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyVpcBlockPublicAccessOptionsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INTERNET_GATEWAY_BLOCK_MODE;
    private static Schema $SCHEMA_DRY_RUN;

    public readonly ?InternetGatewayBlockMode $internetGatewayBlockMode;

    /**
     * @param ?InternetGatewayBlockMode $internetGatewayBlockMode The mode of VPC BPA. off: VPC BPA is not enabled and
     *        traffic is allowed to and from internet gateways and egress-only internet gateways in this Region.
     *        block-bidirectional: Block all traffic to and from internet gateways and egress-only internet gateways in this
     * Region
     *        (except for excluded VPCs and subnets). block-ingress: Block all internet traffic to the VPCs in this Region
     * (except
     *        for VPCs or subnets which are excluded). Only traffic to and from NAT gateways and egress-only internet
     * gateways is
     *        allowed because these gateways only allow outbound connections to be established.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        InternetGatewayBlockMode|string|null $internetGatewayBlockMode = null,
        public readonly ?bool $dryRun = null
    ) {
        $this->internetGatewayBlockMode = $internetGatewayBlockMode === null || $internetGatewayBlockMode instanceof InternetGatewayBlockMode ? $internetGatewayBlockMode : InternetGatewayBlockMode::fromValue($internetGatewayBlockMode);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyVpcBlockPublicAccessOptionsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INTERNET_GATEWAY_BLOCK_MODE = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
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
        if (isset($this->internetGatewayBlockMode)) {
            $serializer->serializeString(self::$SCHEMA_INTERNET_GATEWAY_BLOCK_MODE, $this->internetGatewayBlockMode->value, 0);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->internetGatewayBlockMode,
            1 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->internetGatewayBlockMode,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
