<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\IpamMeteredAccount;
use Aws\Services\Ec2\Shape\IpamTier;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyIpamRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyIpamRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPAM_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_ADD_OPERATING_REGIONS;
    private static Schema $SCHEMA_REMOVE_OPERATING_REGIONS;
    private static Schema $SCHEMA_TIER;
    private static Schema $SCHEMA_ENABLE_PRIVATE_GUA;
    private static Schema $SCHEMA_METERED_ACCOUNT;

    public readonly ?IpamTier $tier;
    public readonly ?IpamMeteredAccount $meteredAccount;

    /**
     * @param ?string $ipamId The ID of the IPAM you want to modify.
     * @param ?bool $dryRun A check for whether you have the required permissions for the action without actually making the
     *        request and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $description The description of the IPAM you want to modify.
     * @param list<\Aws\Services\Ec2\Shape\AddIpamOperatingRegion>|null $addOperatingRegions
     * @param list<\Aws\Services\Ec2\Shape\RemoveIpamOperatingRegion>|null $removeOperatingRegions
     * @param ?IpamTier $tier IPAM is offered in a Free Tier and an Advanced Tier. For more information about the features
     *        available in each tier and the costs associated with the tiers, see Amazon VPC pricing > IPAM tab.
     * @param ?bool $enablePrivateGua Enable this option to use your own GUA ranges as private IPv6 addresses. This option
     *        is disabled by default.
     * @param ?IpamMeteredAccount $meteredAccount A metered account is an Amazon Web Services account that is charged for
     *        active IP addresses managed in IPAM. For more information, see Enable cost distribution in the Amazon VPC IPAM
     * User
     *        Guide. Possible values: ipam-owner (default): The Amazon Web Services account which owns the IPAM is charged
     * for all
     *        active IP addresses managed in IPAM. resource-owner: The Amazon Web Services account that owns the IP address
     * is
     *        charged for the active IP address.
     */
    public function __construct(
        public readonly ?string $ipamId = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $description = null,
        public readonly ?array $addOperatingRegions = null,
        public readonly ?array $removeOperatingRegions = null,
        IpamTier|string|null $tier = null,
        public readonly ?bool $enablePrivateGua = null,
        IpamMeteredAccount|string|null $meteredAccount = null
    ) {
        $this->tier = $tier === null || $tier instanceof IpamTier ? $tier : IpamTier::fromValue($tier);
        $this->meteredAccount = $meteredAccount === null || $meteredAccount instanceof IpamMeteredAccount ? $meteredAccount : IpamMeteredAccount::fromValue($meteredAccount);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyIpamRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPAM_ID = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_DESCRIPTION = $m[2];
        self::$SCHEMA_ADD_OPERATING_REGIONS = $m[3];
        self::$SCHEMA_REMOVE_OPERATING_REGIONS = $m[4];
        self::$SCHEMA_TIER = $m[5];
        self::$SCHEMA_ENABLE_PRIVATE_GUA = $m[6];
        self::$SCHEMA_METERED_ACCOUNT = $m[7];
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
        if (isset($this->ipamId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_ID, $this->ipamId, 0);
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
        if (isset($this->tier)) {
            $serializer->serializeString(self::$SCHEMA_TIER, $this->tier->value, 5);
        }
        if (isset($this->enablePrivateGua)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENABLE_PRIVATE_GUA, $this->enablePrivateGua, 6);
        }
        if (isset($this->meteredAccount)) {
            $serializer->serializeString(self::$SCHEMA_METERED_ACCOUNT, $this->meteredAccount->value, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ipamId,
            1 => $this->dryRun,
            2 => $this->description,
            3 => $this->addOperatingRegions,
            4 => $this->removeOperatingRegions,
            5 => $this->tier,
            6 => $this->enablePrivateGua,
            7 => $this->meteredAccount,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ipamId,
            $this->dryRun,
            $this->description,
            $this->addOperatingRegions,
            $this->removeOperatingRegions,
            $this->tier,
            $this->enablePrivateGua,
            $this->meteredAccount
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
