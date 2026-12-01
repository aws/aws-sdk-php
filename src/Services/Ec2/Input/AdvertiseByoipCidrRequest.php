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

final class AdvertiseByoipCidrRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AdvertiseByoipCidrRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CIDR;
    private static Schema $SCHEMA_ASN;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_NETWORK_BORDER_GROUP;

    /**
     * @param ?string $cidr The address range, in CIDR notation. This must be the exact range that you provisioned. You
     *        can't advertise only a portion of the provisioned range.
     * @param ?string $asn The public 2-byte or 4-byte ASN that you want to advertise.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $networkBorderGroup If you have Local Zones enabled, you can choose a network border group for Local
     *        Zones when you provision and advertise a BYOIPv4 CIDR. Choose the network border group carefully as the EIP
     * and the
     *        Amazon Web Services resource it is associated with must reside in the same network border group. You can
     * provision
     *        BYOIP address ranges to and advertise them in the following Local Zone network border groups: us-east-1-dfw-2
     *        us-west-2-lax-1 us-west-2-phx-2 You cannot provision or advertise BYOIPv6 address ranges in Local Zones at
     * this time.
     */
    public function __construct(
        public readonly ?string $cidr = null,
        public readonly ?string $asn = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $networkBorderGroup = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::advertiseByoipCidrRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CIDR = $m[0];
        self::$SCHEMA_ASN = $m[1];
        self::$SCHEMA_DRY_RUN = $m[2];
        self::$SCHEMA_NETWORK_BORDER_GROUP = $m[3];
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
        if (isset($this->cidr)) {
            $serializer->serializeString(self::$SCHEMA_CIDR, $this->cidr, 0);
        }
        if (isset($this->asn)) {
            $serializer->serializeString(self::$SCHEMA_ASN, $this->asn, 1);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 2);
        }
        if (isset($this->networkBorderGroup)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_BORDER_GROUP, $this->networkBorderGroup, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->cidr,
            1 => $this->asn,
            2 => $this->dryRun,
            3 => $this->networkBorderGroup,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->cidr,
            $this->asn,
            $this->dryRun,
            $this->networkBorderGroup
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
