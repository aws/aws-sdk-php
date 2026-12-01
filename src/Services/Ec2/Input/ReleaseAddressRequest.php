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

final class ReleaseAddressRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ReleaseAddressRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ALLOCATION_ID;
    private static Schema $SCHEMA_PUBLIC_IP;
    private static Schema $SCHEMA_NETWORK_BORDER_GROUP;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $allocationId The allocation ID. This parameter is required.
     * @param ?string $publicIp Deprecated.
     * @param ?string $networkBorderGroup The set of Availability Zones, Local Zones, or Wavelength Zones from which Amazon
     *        Web Services advertises IP addresses. If you provide an incorrect network border group, you receive an
     *        InvalidAddress.NotFound error.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $allocationId = null,
        public readonly ?string $publicIp = null,
        public readonly ?string $networkBorderGroup = null,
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
        $s = Schemas::releaseAddressRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ALLOCATION_ID = $m[0];
        self::$SCHEMA_PUBLIC_IP = $m[1];
        self::$SCHEMA_NETWORK_BORDER_GROUP = $m[2];
        self::$SCHEMA_DRY_RUN = $m[3];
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
        if (isset($this->allocationId)) {
            $serializer->serializeString(self::$SCHEMA_ALLOCATION_ID, $this->allocationId, 0);
        }
        if (isset($this->publicIp)) {
            $serializer->serializeString(self::$SCHEMA_PUBLIC_IP, $this->publicIp, 1);
        }
        if (isset($this->networkBorderGroup)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_BORDER_GROUP, $this->networkBorderGroup, 2);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->allocationId,
            1 => $this->publicIp,
            2 => $this->networkBorderGroup,
            3 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->allocationId,
            $this->publicIp,
            $this->networkBorderGroup,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
