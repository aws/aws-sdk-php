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
 * Details for Site-to-Site VPN tunnel endpoint maintenance events.
 */
final class MaintenanceDetails implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#MaintenanceDetails';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PENDING_MAINTENANCE;
    private static Schema $SCHEMA_MAINTENANCE_AUTO_APPLIED_AFTER;
    private static Schema $SCHEMA_LAST_MAINTENANCE_APPLIED;

    /**
     * @param ?string $pendingMaintenance Verify existence of a pending maintenance.
     * @param ?float $maintenanceAutoAppliedAfter The timestamp after which Amazon Web Services will automatically apply
     *        maintenance.
     * @param ?float $lastMaintenanceApplied Timestamp of last applied maintenance.
     */
    public function __construct(
        public readonly ?string $pendingMaintenance = null,
        public readonly ?float $maintenanceAutoAppliedAfter = null,
        public readonly ?float $lastMaintenanceApplied = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::maintenanceDetails();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PENDING_MAINTENANCE = $m[0];
        self::$SCHEMA_MAINTENANCE_AUTO_APPLIED_AFTER = $m[1];
        self::$SCHEMA_LAST_MAINTENANCE_APPLIED = $m[2];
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
        if (isset($this->pendingMaintenance)) {
            $serializer->serializeString(self::$SCHEMA_PENDING_MAINTENANCE, $this->pendingMaintenance, 0);
        }
        if (isset($this->maintenanceAutoAppliedAfter)) {
            $serializer->serializeTimestamp(self::$SCHEMA_MAINTENANCE_AUTO_APPLIED_AFTER, $this->maintenanceAutoAppliedAfter, 1);
        }
        if (isset($this->lastMaintenanceApplied)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LAST_MAINTENANCE_APPLIED, $this->lastMaintenanceApplied, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->pendingMaintenance,
            1 => $this->maintenanceAutoAppliedAfter,
            2 => $this->lastMaintenanceApplied,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->pendingMaintenance,
            $this->maintenanceAutoAppliedAfter,
            $this->lastMaintenanceApplied
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
