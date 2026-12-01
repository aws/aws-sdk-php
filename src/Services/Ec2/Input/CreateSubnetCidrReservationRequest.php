<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\SubnetCidrReservationType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateSubnetCidrReservationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateSubnetCidrReservationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SUBNET_ID;
    private static Schema $SCHEMA_CIDR;
    private static Schema $SCHEMA_RESERVATION_TYPE;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;

    public readonly ?SubnetCidrReservationType $reservationType;

    /**
     * @param ?string $subnetId The ID of the subnet.
     * @param ?string $cidr The IPv4 or IPV6 CIDR range to reserve.
     * @param ?SubnetCidrReservationType $reservationType The type of reservation. The reservation type determines how the
     *        reserved IP addresses are assigned to resources. prefix - Amazon Web Services assigns the reserved IP
     * addresses to
     *        network interfaces. explicit - You assign the reserved IP addresses to network interfaces.
     * @param ?string $description The description to assign to the subnet CIDR reservation.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     */
    public function __construct(
        public readonly ?string $subnetId = null,
        public readonly ?string $cidr = null,
        SubnetCidrReservationType|string|null $reservationType = null,
        public readonly ?string $description = null,
        public readonly ?bool $dryRun = null,
        public readonly ?array $tagSpecifications = null
    ) {
        $this->reservationType = $reservationType === null || $reservationType instanceof SubnetCidrReservationType ? $reservationType : SubnetCidrReservationType::fromValue($reservationType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createSubnetCidrReservationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SUBNET_ID = $m[0];
        self::$SCHEMA_CIDR = $m[1];
        self::$SCHEMA_RESERVATION_TYPE = $m[2];
        self::$SCHEMA_DESCRIPTION = $m[3];
        self::$SCHEMA_DRY_RUN = $m[4];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[5];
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
        if (isset($this->subnetId)) {
            $serializer->serializeString(self::$SCHEMA_SUBNET_ID, $this->subnetId, 0);
        }
        if (isset($this->cidr)) {
            $serializer->serializeString(self::$SCHEMA_CIDR, $this->cidr, 1);
        }
        if (isset($this->reservationType)) {
            $serializer->serializeString(self::$SCHEMA_RESERVATION_TYPE, $this->reservationType->value, 2);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 3);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 4);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->subnetId,
            1 => $this->cidr,
            2 => $this->reservationType,
            3 => $this->description,
            4 => $this->dryRun,
            5 => $this->tagSpecifications,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->subnetId,
            $this->cidr,
            $this->reservationType,
            $this->description,
            $this->dryRun,
            $this->tagSpecifications
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
