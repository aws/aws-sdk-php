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
 * A resource discovery is an IPAM component that enables IPAM to manage and monitor resources that belong to the owning
 * account.
 */
final class IpamResourceDiscovery implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#IpamResourceDiscovery';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_IPAM_RESOURCE_DISCOVERY_ID;
    private static Schema $SCHEMA_IPAM_RESOURCE_DISCOVERY_ARN;
    private static Schema $SCHEMA_IPAM_RESOURCE_DISCOVERY_REGION;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_OPERATING_REGIONS;
    private static Schema $SCHEMA_IS_DEFAULT;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_ORGANIZATIONAL_UNIT_EXCLUSIONS;

    public readonly ?IpamResourceDiscoveryState $state;

    /**
     * @param ?string $ownerId The ID of the owner.
     * @param ?string $ipamResourceDiscoveryId The resource discovery ID.
     * @param ?string $ipamResourceDiscoveryArn The resource discovery Amazon Resource Name (ARN).
     * @param ?string $ipamResourceDiscoveryRegion The resource discovery Region.
     * @param ?string $description The resource discovery description.
     * @param list<\Aws\Services\Ec2\Shape\IpamOperatingRegion>|null $operatingRegions
     * @param ?bool $isDefault Defines if the resource discovery is the default. The default resource discovery is the
     *        resource discovery automatically created when you create an IPAM.
     * @param ?IpamResourceDiscoveryState $state The lifecycle state of the resource discovery. create-in-progress -
     *        Resource discovery is being created. create-complete - Resource discovery creation is complete. create-failed
     * -
     *        Resource discovery creation has failed. modify-in-progress - Resource discovery is being modified.
     * modify-complete -
     *        Resource discovery modification is complete. modify-failed - Resource discovery modification has failed.
     *        delete-in-progress - Resource discovery is being deleted. delete-complete - Resource discovery deletion is
     * complete.
     *        delete-failed - Resource discovery deletion has failed. isolate-in-progress - Amazon Web Services account that
     *        created the resource discovery has been removed and the resource discovery is being isolated. isolate-complete
     * -
     *        Resource discovery isolation is complete. restore-in-progress - Amazon Web Services account that created the
     * resource
     *        discovery and was isolated has been restored.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param list<\Aws\Services\Ec2\Shape\IpamOrganizationalUnitExclusion>|null $organizationalUnitExclusions
     */
    public function __construct(
        public readonly ?string $ownerId = null,
        public readonly ?string $ipamResourceDiscoveryId = null,
        public readonly ?string $ipamResourceDiscoveryArn = null,
        public readonly ?string $ipamResourceDiscoveryRegion = null,
        public readonly ?string $description = null,
        public readonly ?array $operatingRegions = null,
        public readonly ?bool $isDefault = null,
        IpamResourceDiscoveryState|string|null $state = null,
        public readonly ?array $tags = null,
        public readonly ?array $organizationalUnitExclusions = null
    ) {
        $this->state = $state === null || $state instanceof IpamResourceDiscoveryState ? $state : IpamResourceDiscoveryState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ipamResourceDiscovery();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_OWNER_ID = $m[0];
        self::$SCHEMA_IPAM_RESOURCE_DISCOVERY_ID = $m[1];
        self::$SCHEMA_IPAM_RESOURCE_DISCOVERY_ARN = $m[2];
        self::$SCHEMA_IPAM_RESOURCE_DISCOVERY_REGION = $m[3];
        self::$SCHEMA_DESCRIPTION = $m[4];
        self::$SCHEMA_OPERATING_REGIONS = $m[5];
        self::$SCHEMA_IS_DEFAULT = $m[6];
        self::$SCHEMA_STATE = $m[7];
        self::$SCHEMA_TAGS = $m[8];
        self::$SCHEMA_ORGANIZATIONAL_UNIT_EXCLUSIONS = $m[9];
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
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 0);
        }
        if (isset($this->ipamResourceDiscoveryId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_RESOURCE_DISCOVERY_ID, $this->ipamResourceDiscoveryId, 1);
        }
        if (isset($this->ipamResourceDiscoveryArn)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_RESOURCE_DISCOVERY_ARN, $this->ipamResourceDiscoveryArn, 2);
        }
        if (isset($this->ipamResourceDiscoveryRegion)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_RESOURCE_DISCOVERY_REGION, $this->ipamResourceDiscoveryRegion, 3);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 4);
        }
        if (isset($this->operatingRegions)) {
            $serializer->serializeList(self::$SCHEMA_OPERATING_REGIONS, $this->operatingRegions, 5);
        }
        if (isset($this->isDefault)) {
            $serializer->serializeBoolean(self::$SCHEMA_IS_DEFAULT, $this->isDefault, 6);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 7);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 8);
        }
        if (isset($this->organizationalUnitExclusions)) {
            $serializer->serializeList(self::$SCHEMA_ORGANIZATIONAL_UNIT_EXCLUSIONS, $this->organizationalUnitExclusions, 9);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ownerId,
            1 => $this->ipamResourceDiscoveryId,
            2 => $this->ipamResourceDiscoveryArn,
            3 => $this->ipamResourceDiscoveryRegion,
            4 => $this->description,
            5 => $this->operatingRegions,
            6 => $this->isDefault,
            7 => $this->state,
            8 => $this->tags,
            9 => $this->organizationalUnitExclusions,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ownerId,
            $this->ipamResourceDiscoveryId,
            $this->ipamResourceDiscoveryArn,
            $this->ipamResourceDiscoveryRegion,
            $this->description,
            $this->operatingRegions,
            $this->isDefault,
            $this->state,
            $this->tags,
            $this->organizationalUnitExclusions
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
