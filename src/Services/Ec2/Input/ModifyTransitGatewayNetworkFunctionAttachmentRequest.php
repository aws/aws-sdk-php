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

final class ModifyTransitGatewayNetworkFunctionAttachmentRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyTransitGatewayNetworkFunctionAttachmentRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID;
    private static Schema $SCHEMA_ADD_AVAILABILITY_ZONES;
    private static Schema $SCHEMA_ADD_AVAILABILITY_ZONE_IDS;
    private static Schema $SCHEMA_REMOVE_AVAILABILITY_ZONES;
    private static Schema $SCHEMA_REMOVE_AVAILABILITY_ZONE_IDS;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $transitGatewayAttachmentId The ID of the network function attachment.
     * @param list<string>|null $addAvailabilityZones
     * @param list<string>|null $addAvailabilityZoneIds
     * @param list<string>|null $removeAvailabilityZones
     * @param list<string>|null $removeAvailabilityZoneIds
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $transitGatewayAttachmentId = null,
        public readonly ?array $addAvailabilityZones = null,
        public readonly ?array $addAvailabilityZoneIds = null,
        public readonly ?array $removeAvailabilityZones = null,
        public readonly ?array $removeAvailabilityZoneIds = null,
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
        $s = Schemas::modifyTransitGatewayNetworkFunctionAttachmentRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID = $m[0];
        self::$SCHEMA_ADD_AVAILABILITY_ZONES = $m[1];
        self::$SCHEMA_ADD_AVAILABILITY_ZONE_IDS = $m[2];
        self::$SCHEMA_REMOVE_AVAILABILITY_ZONES = $m[3];
        self::$SCHEMA_REMOVE_AVAILABILITY_ZONE_IDS = $m[4];
        self::$SCHEMA_DRY_RUN = $m[5];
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
        if (isset($this->transitGatewayAttachmentId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID, $this->transitGatewayAttachmentId, 0);
        }
        if (isset($this->addAvailabilityZones)) {
            $serializer->serializeList(self::$SCHEMA_ADD_AVAILABILITY_ZONES, $this->addAvailabilityZones, 1);
        }
        if (isset($this->addAvailabilityZoneIds)) {
            $serializer->serializeList(self::$SCHEMA_ADD_AVAILABILITY_ZONE_IDS, $this->addAvailabilityZoneIds, 2);
        }
        if (isset($this->removeAvailabilityZones)) {
            $serializer->serializeList(self::$SCHEMA_REMOVE_AVAILABILITY_ZONES, $this->removeAvailabilityZones, 3);
        }
        if (isset($this->removeAvailabilityZoneIds)) {
            $serializer->serializeList(self::$SCHEMA_REMOVE_AVAILABILITY_ZONE_IDS, $this->removeAvailabilityZoneIds, 4);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->transitGatewayAttachmentId,
            1 => $this->addAvailabilityZones,
            2 => $this->addAvailabilityZoneIds,
            3 => $this->removeAvailabilityZones,
            4 => $this->removeAvailabilityZoneIds,
            5 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->transitGatewayAttachmentId,
            $this->addAvailabilityZones,
            $this->addAvailabilityZoneIds,
            $this->removeAvailabilityZones,
            $this->removeAvailabilityZoneIds,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
