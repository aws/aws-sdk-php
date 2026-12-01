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

final class ModifyIpamResourceDiscoveryRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyIpamResourceDiscoveryRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPAM_RESOURCE_DISCOVERY_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_ADD_OPERATING_REGIONS;
    private static Schema $SCHEMA_REMOVE_OPERATING_REGIONS;
    private static Schema $SCHEMA_ADD_ORGANIZATIONAL_UNIT_EXCLUSIONS;
    private static Schema $SCHEMA_REMOVE_ORGANIZATIONAL_UNIT_EXCLUSIONS;

    /**
     * @param ?string $ipamResourceDiscoveryId A resource discovery ID.
     * @param ?bool $dryRun A check for whether you have the required permissions for the action without actually making the
     *        request and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $description A resource discovery description.
     * @param list<\Aws\Services\Ec2\Shape\AddIpamOperatingRegion>|null $addOperatingRegions
     * @param list<\Aws\Services\Ec2\Shape\RemoveIpamOperatingRegion>|null $removeOperatingRegions
     * @param list<\Aws\Services\Ec2\Shape\AddIpamOrganizationalUnitExclusion>|null $addOrganizationalUnitExclusions
     * @param list<\Aws\Services\Ec2\Shape\RemoveIpamOrganizationalUnitExclusion>|null $removeOrganizationalUnitExclusions
     */
    public function __construct(
        public readonly ?string $ipamResourceDiscoveryId = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $description = null,
        public readonly ?array $addOperatingRegions = null,
        public readonly ?array $removeOperatingRegions = null,
        public readonly ?array $addOrganizationalUnitExclusions = null,
        public readonly ?array $removeOrganizationalUnitExclusions = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyIpamResourceDiscoveryRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPAM_RESOURCE_DISCOVERY_ID = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_DESCRIPTION = $m[2];
        self::$SCHEMA_ADD_OPERATING_REGIONS = $m[3];
        self::$SCHEMA_REMOVE_OPERATING_REGIONS = $m[4];
        self::$SCHEMA_ADD_ORGANIZATIONAL_UNIT_EXCLUSIONS = $m[5];
        self::$SCHEMA_REMOVE_ORGANIZATIONAL_UNIT_EXCLUSIONS = $m[6];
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
        if (isset($this->ipamResourceDiscoveryId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_RESOURCE_DISCOVERY_ID, $this->ipamResourceDiscoveryId, 0);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 2);
        }
        if (isset($this->addOperatingRegions)) {
            $serializer->serializeList(self::$SCHEMA_ADD_OPERATING_REGIONS, $this->addOperatingRegions, 3);
        }
        if (isset($this->removeOperatingRegions)) {
            $serializer->serializeList(self::$SCHEMA_REMOVE_OPERATING_REGIONS, $this->removeOperatingRegions, 4);
        }
        if (isset($this->addOrganizationalUnitExclusions)) {
            $serializer->serializeList(self::$SCHEMA_ADD_ORGANIZATIONAL_UNIT_EXCLUSIONS, $this->addOrganizationalUnitExclusions, 5);
        }
        if (isset($this->removeOrganizationalUnitExclusions)) {
            $serializer->serializeList(self::$SCHEMA_REMOVE_ORGANIZATIONAL_UNIT_EXCLUSIONS, $this->removeOrganizationalUnitExclusions, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ipamResourceDiscoveryId,
            1 => $this->dryRun,
            2 => $this->description,
            3 => $this->addOperatingRegions,
            4 => $this->removeOperatingRegions,
            5 => $this->addOrganizationalUnitExclusions,
            6 => $this->removeOrganizationalUnitExclusions,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ipamResourceDiscoveryId,
            $this->dryRun,
            $this->description,
            $this->addOperatingRegions,
            $this->removeOperatingRegions,
            $this->addOrganizationalUnitExclusions,
            $this->removeOrganizationalUnitExclusions
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
