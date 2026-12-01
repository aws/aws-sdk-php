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

/**
 * Contains the parameters for EnableVgwRoutePropagation.
 */
final class EnableVgwRoutePropagationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#EnableVgwRoutePropagationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_GATEWAY_ID;
    private static Schema $SCHEMA_ROUTE_TABLE_ID;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $gatewayId The ID of the virtual private gateway that is attached to a VPC. The virtual private
     *        gateway must be attached to the same VPC that the routing tables are associated with.
     * @param ?string $routeTableId The ID of the route table. The routing table must be associated with the same VPC that
     *        the virtual private gateway is attached to.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $gatewayId = null,
        public readonly ?string $routeTableId = null,
        public readonly ?bool $dryRun = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::enableVgwRoutePropagationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_GATEWAY_ID = $m[0];
        self::$SCHEMA_ROUTE_TABLE_ID = $m[1];
        self::$SCHEMA_DRY_RUN = $m[2];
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
        if (isset($this->gatewayId)) {
            $serializer->serializeString(self::$SCHEMA_GATEWAY_ID, $this->gatewayId, 0);
        }
        if (isset($this->routeTableId)) {
            $serializer->serializeString(self::$SCHEMA_ROUTE_TABLE_ID, $this->routeTableId, 1);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->gatewayId,
            1 => $this->routeTableId,
            2 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->gatewayId,
            $this->routeTableId,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
