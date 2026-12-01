<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\CapacityReservationInstancePlatform;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class PurchaseCapacityBlockRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#PurchaseCapacityBlockRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAPACITY_BLOCK_OFFERING_ID;
    private static Schema $SCHEMA_INSTANCE_PLATFORM;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;

    public readonly ?CapacityReservationInstancePlatform $instancePlatform;

    /**
     * @param ?string $capacityBlockOfferingId The ID of the Capacity Block offering.
     * @param ?CapacityReservationInstancePlatform $instancePlatform The type of operating system for which to reserve
     *        capacity.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     */
    public function __construct(
        public readonly ?string $capacityBlockOfferingId = null,
        CapacityReservationInstancePlatform|string|null $instancePlatform = null,
        public readonly ?bool $dryRun = null,
        public readonly ?array $tagSpecifications = null
    ) {
        $this->instancePlatform = $instancePlatform === null || $instancePlatform instanceof CapacityReservationInstancePlatform ? $instancePlatform : CapacityReservationInstancePlatform::fromValue($instancePlatform);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::purchaseCapacityBlockRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAPACITY_BLOCK_OFFERING_ID = $m[0];
        self::$SCHEMA_INSTANCE_PLATFORM = $m[1];
        self::$SCHEMA_DRY_RUN = $m[2];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[3];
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
        if (isset($this->capacityBlockOfferingId)) {
            $serializer->serializeString(self::$SCHEMA_CAPACITY_BLOCK_OFFERING_ID, $this->capacityBlockOfferingId, 0);
        }
        if (isset($this->instancePlatform)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_PLATFORM, $this->instancePlatform->value, 1);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 2);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->capacityBlockOfferingId,
            1 => $this->instancePlatform,
            2 => $this->dryRun,
            3 => $this->tagSpecifications,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->capacityBlockOfferingId,
            $this->instancePlatform,
            $this->dryRun,
            $this->tagSpecifications
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
