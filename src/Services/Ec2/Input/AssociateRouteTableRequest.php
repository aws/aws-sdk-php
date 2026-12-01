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

final class AssociateRouteTableRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AssociateRouteTableRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ROUTE_TABLE_ID;
    private static Schema $SCHEMA_GATEWAY_ID;
    private static Schema $SCHEMA_PUBLIC_IPV4_POOL;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_SUBNET_ID;

    /**
     * @param ?string $routeTableId The ID of the route table.
     * @param ?string $gatewayId The ID of the internet gateway or virtual private gateway.
     * @param ?string $publicIpv4Pool The ID of a public IPv4 pool. A public IPv4 pool is a pool of IPv4 addresses that
     *        you've brought to Amazon Web Services with BYOIP.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $subnetId The ID of the subnet.
     */
    public function __construct(
        public readonly ?string $routeTableId = null,
        public readonly ?string $gatewayId = null,
        public readonly ?string $publicIpv4Pool = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $subnetId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::associateRouteTableRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ROUTE_TABLE_ID = $m[0];
        self::$SCHEMA_GATEWAY_ID = $m[1];
        self::$SCHEMA_PUBLIC_IPV4_POOL = $m[2];
        self::$SCHEMA_DRY_RUN = $m[3];
        self::$SCHEMA_SUBNET_ID = $m[4];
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
        if (isset($this->routeTableId)) {
            $serializer->serializeString(self::$SCHEMA_ROUTE_TABLE_ID, $this->routeTableId, 0);
        }
        if (isset($this->gatewayId)) {
            $serializer->serializeString(self::$SCHEMA_GATEWAY_ID, $this->gatewayId, 1);
        }
        if (isset($this->publicIpv4Pool)) {
            $serializer->serializeString(self::$SCHEMA_PUBLIC_IPV4_POOL, $this->publicIpv4Pool, 2);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 3);
        }
        if (isset($this->subnetId)) {
            $serializer->serializeString(self::$SCHEMA_SUBNET_ID, $this->subnetId, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->routeTableId,
            1 => $this->gatewayId,
            2 => $this->publicIpv4Pool,
            3 => $this->dryRun,
            4 => $this->subnetId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->routeTableId,
            $this->gatewayId,
            $this->publicIpv4Pool,
            $this->dryRun,
            $this->subnetId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
