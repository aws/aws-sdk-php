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

final class DeleteRouteRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DeleteRouteRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ROUTE_TABLE_ID;
    private static Schema $SCHEMA_DESTINATION_PREFIX_LIST_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_DESTINATION_CIDR_BLOCK;
    private static Schema $SCHEMA_DESTINATION_IPV6_CIDR_BLOCK;

    /**
     * @param ?string $routeTableId The ID of the route table.
     * @param ?string $destinationPrefixListId The ID of the prefix list for the route.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $destinationCidrBlock The IPv4 CIDR range for the route. The value you specify must match the CIDR for
     *        the route exactly.
     * @param ?string $destinationIpv6CidrBlock The IPv6 CIDR range for the route. The value you specify must match the CIDR
     *        for the route exactly.
     */
    public function __construct(
        public readonly ?string $routeTableId = null,
        public readonly ?string $destinationPrefixListId = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $destinationCidrBlock = null,
        public readonly ?string $destinationIpv6CidrBlock = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::deleteRouteRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ROUTE_TABLE_ID = $m[0];
        self::$SCHEMA_DESTINATION_PREFIX_LIST_ID = $m[1];
        self::$SCHEMA_DRY_RUN = $m[2];
        self::$SCHEMA_DESTINATION_CIDR_BLOCK = $m[3];
        self::$SCHEMA_DESTINATION_IPV6_CIDR_BLOCK = $m[4];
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
        if (isset($this->destinationPrefixListId)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_PREFIX_LIST_ID, $this->destinationPrefixListId, 1);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 2);
        }
        if (isset($this->destinationCidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_CIDR_BLOCK, $this->destinationCidrBlock, 3);
        }
        if (isset($this->destinationIpv6CidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_IPV6_CIDR_BLOCK, $this->destinationIpv6CidrBlock, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->routeTableId,
            1 => $this->destinationPrefixListId,
            2 => $this->dryRun,
            3 => $this->destinationCidrBlock,
            4 => $this->destinationIpv6CidrBlock,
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
            $this->destinationPrefixListId,
            $this->dryRun,
            $this->destinationCidrBlock,
            $this->destinationIpv6CidrBlock
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
