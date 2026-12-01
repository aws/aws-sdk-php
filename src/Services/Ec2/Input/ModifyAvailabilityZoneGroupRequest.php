<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\ModifyAvailabilityZoneOptInStatus;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyAvailabilityZoneGroupRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyAvailabilityZoneGroupRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_GROUP_NAME;
    private static Schema $SCHEMA_OPT_IN_STATUS;
    private static Schema $SCHEMA_DRY_RUN;

    public readonly ?ModifyAvailabilityZoneOptInStatus $optInStatus;

    /**
     * @param ?string $groupName The name of the Availability Zone group, Local Zone group, or Wavelength Zone group.
     * @param ?ModifyAvailabilityZoneOptInStatus $optInStatus Indicates whether to opt in to the zone group. The only valid
     *        value is opted-in. You must contact Amazon Web Services Support to opt out of a Local Zone or Wavelength Zone
     * group.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $groupName = null,
        ModifyAvailabilityZoneOptInStatus|string|null $optInStatus = null,
        public readonly ?bool $dryRun = null
    ) {
        $this->optInStatus = $optInStatus === null || $optInStatus instanceof ModifyAvailabilityZoneOptInStatus ? $optInStatus : ModifyAvailabilityZoneOptInStatus::fromValue($optInStatus);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyAvailabilityZoneGroupRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_GROUP_NAME = $m[0];
        self::$SCHEMA_OPT_IN_STATUS = $m[1];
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
        if (isset($this->groupName)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_NAME, $this->groupName, 0);
        }
        if (isset($this->optInStatus)) {
            $serializer->serializeString(self::$SCHEMA_OPT_IN_STATUS, $this->optInStatus->value, 1);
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
            0 => $this->groupName,
            1 => $this->optInStatus,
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
            $this->groupName,
            $this->optInStatus,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
