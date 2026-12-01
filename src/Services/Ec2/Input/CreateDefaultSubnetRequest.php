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

final class CreateDefaultSubnetRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateDefaultSubnetRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_IPV6_NATIVE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;

    /**
     * @param ?string $availabilityZone The Availability Zone in which to create the default subnet. Either AvailabilityZone
     *        or AvailabilityZoneId must be specified, but not both.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?bool $ipv6Native Indicates whether to create an IPv6 only subnet. If you already have a default subnet for
     *        this Availability Zone, you must delete it before you can create an IPv6 only subnet.
     * @param ?string $availabilityZoneId The ID of the Availability Zone. Either AvailabilityZone or AvailabilityZoneId
     *        must be specified, but not both.
     */
    public function __construct(
        public readonly ?string $availabilityZone = null,
        public readonly ?bool $dryRun = null,
        public readonly ?bool $ipv6Native = null,
        public readonly ?string $availabilityZoneId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createDefaultSubnetRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_AVAILABILITY_ZONE = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_IPV6_NATIVE = $m[2];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[3];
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
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 0);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->ipv6Native)) {
            $serializer->serializeBoolean(self::$SCHEMA_IPV6_NATIVE, $this->ipv6Native, 2);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->availabilityZone,
            1 => $this->dryRun,
            2 => $this->ipv6Native,
            3 => $this->availabilityZoneId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->availabilityZone,
            $this->dryRun,
            $this->ipv6Native,
            $this->availabilityZoneId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
