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
 * Describes the installation status of a route in a route table.
 */
final class RouteServerRouteInstallationDetail implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#RouteServerRouteInstallationDetail';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ROUTE_TABLE_ID;
    private static Schema $SCHEMA_ROUTE_INSTALLATION_STATUS;
    private static Schema $SCHEMA_ROUTE_INSTALLATION_STATUS_REASON;

    public readonly ?RouteServerRouteInstallationStatus $routeInstallationStatus;

    /**
     * @param ?string $routeTableId The ID of the route table where the route is being installed.
     * @param ?RouteServerRouteInstallationStatus $routeInstallationStatus The current installation status of the route in
     *        the route table.
     * @param ?string $routeInstallationStatusReason The reason for the current installation status of the route.
     */
    public function __construct(
        public readonly ?string $routeTableId = null,
        RouteServerRouteInstallationStatus|string|null $routeInstallationStatus = null,
        public readonly ?string $routeInstallationStatusReason = null
    ) {
        $this->routeInstallationStatus = $routeInstallationStatus === null || $routeInstallationStatus instanceof RouteServerRouteInstallationStatus ? $routeInstallationStatus : RouteServerRouteInstallationStatus::fromValue($routeInstallationStatus);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::routeServerRouteInstallationDetail();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ROUTE_TABLE_ID = $m[0];
        self::$SCHEMA_ROUTE_INSTALLATION_STATUS = $m[1];
        self::$SCHEMA_ROUTE_INSTALLATION_STATUS_REASON = $m[2];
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
        if (isset($this->routeInstallationStatus)) {
            $serializer->serializeString(self::$SCHEMA_ROUTE_INSTALLATION_STATUS, $this->routeInstallationStatus->value, 1);
        }
        if (isset($this->routeInstallationStatusReason)) {
            $serializer->serializeString(self::$SCHEMA_ROUTE_INSTALLATION_STATUS_REASON, $this->routeInstallationStatusReason, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->routeTableId,
            1 => $this->routeInstallationStatus,
            2 => $this->routeInstallationStatusReason,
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
            $this->routeInstallationStatus,
            $this->routeInstallationStatusReason
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
