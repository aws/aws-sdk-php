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
 * IPAM is a VPC feature that you can use to automate your IP address management workflows including assigning,
 * tracking, troubleshooting, and auditing IP addresses across Amazon Web Services Regions and accounts throughout your
 * Amazon Web Services Organization. For more information, see What is IPAM? in the Amazon VPC IPAM User Guide.
 */
final class Ipam implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#Ipam';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_IPAM_ID;
    private static Schema $SCHEMA_IPAM_ARN;
    private static Schema $SCHEMA_IPAM_REGION;
    private static Schema $SCHEMA_PUBLIC_DEFAULT_SCOPE_ID;
    private static Schema $SCHEMA_PRIVATE_DEFAULT_SCOPE_ID;
    private static Schema $SCHEMA_SCOPE_COUNT;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_OPERATING_REGIONS;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_DEFAULT_RESOURCE_DISCOVERY_ID;
    private static Schema $SCHEMA_DEFAULT_RESOURCE_DISCOVERY_ASSOCIATION_ID;
    private static Schema $SCHEMA_RESOURCE_DISCOVERY_ASSOCIATION_COUNT;
    private static Schema $SCHEMA_STATE_MESSAGE;
    private static Schema $SCHEMA_TIER;
    private static Schema $SCHEMA_ENABLE_PRIVATE_GUA;
    private static Schema $SCHEMA_METERED_ACCOUNT;

    public readonly ?IpamState $state;
    public readonly ?IpamTier $tier;
    public readonly ?IpamMeteredAccount $meteredAccount;

    /**
     * @param ?string $ownerId The Amazon Web Services account ID of the owner of the IPAM.
     * @param ?string $ipamId The ID of the IPAM.
     * @param ?string $ipamArn The Amazon Resource Name (ARN) of the IPAM.
     * @param ?string $ipamRegion The Amazon Web Services Region of the IPAM.
     * @param ?string $publicDefaultScopeId The ID of the IPAM's default public scope.
     * @param ?string $privateDefaultScopeId The ID of the IPAM's default private scope.
     * @param ?int $scopeCount The number of scopes in the IPAM. The scope quota is 5. For more information on quotas, see
     *        Quotas in IPAM in the Amazon VPC IPAM User Guide.
     * @param ?string $description The description for the IPAM.
     * @param list<\Aws\Services\Ec2\Shape\IpamOperatingRegion>|null $operatingRegions
     * @param ?IpamState $state The state of the IPAM.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?string $defaultResourceDiscoveryId The IPAM's default resource discovery ID.
     * @param ?string $defaultResourceDiscoveryAssociationId The IPAM's default resource discovery association ID.
     * @param ?int $resourceDiscoveryAssociationCount The IPAM's resource discovery association count.
     * @param ?string $stateMessage The state message.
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
        public readonly ?string $ownerId = null,
        public readonly ?string $ipamId = null,
        public readonly ?string $ipamArn = null,
        public readonly ?string $ipamRegion = null,
        public readonly ?string $publicDefaultScopeId = null,
        public readonly ?string $privateDefaultScopeId = null,
        public readonly ?int $scopeCount = null,
        public readonly ?string $description = null,
        public readonly ?array $operatingRegions = null,
        IpamState|string|null $state = null,
        public readonly ?array $tags = null,
        public readonly ?string $defaultResourceDiscoveryId = null,
        public readonly ?string $defaultResourceDiscoveryAssociationId = null,
        public readonly ?int $resourceDiscoveryAssociationCount = null,
        public readonly ?string $stateMessage = null,
        IpamTier|string|null $tier = null,
        public readonly ?bool $enablePrivateGua = null,
        IpamMeteredAccount|string|null $meteredAccount = null
    ) {
        $this->state = $state === null || $state instanceof IpamState ? $state : IpamState::fromValue($state);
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
        $s = Schemas::ipam();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_OWNER_ID = $m[0];
        self::$SCHEMA_IPAM_ID = $m[1];
        self::$SCHEMA_IPAM_ARN = $m[2];
        self::$SCHEMA_IPAM_REGION = $m[3];
        self::$SCHEMA_PUBLIC_DEFAULT_SCOPE_ID = $m[4];
        self::$SCHEMA_PRIVATE_DEFAULT_SCOPE_ID = $m[5];
        self::$SCHEMA_SCOPE_COUNT = $m[6];
        self::$SCHEMA_DESCRIPTION = $m[7];
        self::$SCHEMA_OPERATING_REGIONS = $m[8];
        self::$SCHEMA_STATE = $m[9];
        self::$SCHEMA_TAGS = $m[10];
        self::$SCHEMA_DEFAULT_RESOURCE_DISCOVERY_ID = $m[11];
        self::$SCHEMA_DEFAULT_RESOURCE_DISCOVERY_ASSOCIATION_ID = $m[12];
        self::$SCHEMA_RESOURCE_DISCOVERY_ASSOCIATION_COUNT = $m[13];
        self::$SCHEMA_STATE_MESSAGE = $m[14];
        self::$SCHEMA_TIER = $m[15];
        self::$SCHEMA_ENABLE_PRIVATE_GUA = $m[16];
        self::$SCHEMA_METERED_ACCOUNT = $m[17];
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
        if (isset($this->ipamId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_ID, $this->ipamId, 1);
        }
        if (isset($this->ipamArn)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_ARN, $this->ipamArn, 2);
        }
        if (isset($this->ipamRegion)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_REGION, $this->ipamRegion, 3);
        }
        if (isset($this->publicDefaultScopeId)) {
            $serializer->serializeString(self::$SCHEMA_PUBLIC_DEFAULT_SCOPE_ID, $this->publicDefaultScopeId, 4);
        }
        if (isset($this->privateDefaultScopeId)) {
            $serializer->serializeString(self::$SCHEMA_PRIVATE_DEFAULT_SCOPE_ID, $this->privateDefaultScopeId, 5);
        }
        if (isset($this->scopeCount)) {
            $serializer->serializeInteger(self::$SCHEMA_SCOPE_COUNT, $this->scopeCount, 6);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 7);
        }
        if (isset($this->operatingRegions)) {
            $serializer->serializeList(self::$SCHEMA_OPERATING_REGIONS, $this->operatingRegions, 8);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 9);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 10);
        }
        if (isset($this->defaultResourceDiscoveryId)) {
            $serializer->serializeString(self::$SCHEMA_DEFAULT_RESOURCE_DISCOVERY_ID, $this->defaultResourceDiscoveryId, 11);
        }
        if (isset($this->defaultResourceDiscoveryAssociationId)) {
            $serializer->serializeString(self::$SCHEMA_DEFAULT_RESOURCE_DISCOVERY_ASSOCIATION_ID, $this->defaultResourceDiscoveryAssociationId, 12);
        }
        if (isset($this->resourceDiscoveryAssociationCount)) {
            $serializer->serializeInteger(self::$SCHEMA_RESOURCE_DISCOVERY_ASSOCIATION_COUNT, $this->resourceDiscoveryAssociationCount, 13);
        }
        if (isset($this->stateMessage)) {
            $serializer->serializeString(self::$SCHEMA_STATE_MESSAGE, $this->stateMessage, 14);
        }
        if (isset($this->tier)) {
            $serializer->serializeString(self::$SCHEMA_TIER, $this->tier->value, 15);
        }
        if (isset($this->enablePrivateGua)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENABLE_PRIVATE_GUA, $this->enablePrivateGua, 16);
        }
        if (isset($this->meteredAccount)) {
            $serializer->serializeString(self::$SCHEMA_METERED_ACCOUNT, $this->meteredAccount->value, 17);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ownerId,
            1 => $this->ipamId,
            2 => $this->ipamArn,
            3 => $this->ipamRegion,
            4 => $this->publicDefaultScopeId,
            5 => $this->privateDefaultScopeId,
            6 => $this->scopeCount,
            7 => $this->description,
            8 => $this->operatingRegions,
            9 => $this->state,
            10 => $this->tags,
            11 => $this->defaultResourceDiscoveryId,
            12 => $this->defaultResourceDiscoveryAssociationId,
            13 => $this->resourceDiscoveryAssociationCount,
            14 => $this->stateMessage,
            15 => $this->tier,
            16 => $this->enablePrivateGua,
            17 => $this->meteredAccount,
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
            $this->ipamId,
            $this->ipamArn,
            $this->ipamRegion,
            $this->publicDefaultScopeId,
            $this->privateDefaultScopeId,
            $this->scopeCount,
            $this->description,
            $this->operatingRegions,
            $this->state,
            $this->tags,
            $this->defaultResourceDiscoveryId,
            $this->defaultResourceDiscoveryAssociationId,
            $this->resourceDiscoveryAssociationCount,
            $this->stateMessage,
            $this->tier,
            $this->enablePrivateGua,
            $this->meteredAccount
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
