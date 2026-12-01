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
 * Describes a local gateway virtual interface group.
 */
final class LocalGatewayVirtualInterfaceGroup implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#LocalGatewayVirtualInterfaceGroup';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_LOCAL_GATEWAY_VIRTUAL_INTERFACE_GROUP_ID;
    private static Schema $SCHEMA_LOCAL_GATEWAY_VIRTUAL_INTERFACE_IDS;
    private static Schema $SCHEMA_LOCAL_GATEWAY_ID;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_LOCAL_BGP_ASN;
    private static Schema $SCHEMA_LOCAL_BGP_ASN_EXTENDED;
    private static Schema $SCHEMA_LOCAL_GATEWAY_VIRTUAL_INTERFACE_GROUP_ARN;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_CONFIGURATION_STATE;

    public readonly ?LocalGatewayVirtualInterfaceGroupConfigurationState $configurationState;

    /**
     * @param ?string $localGatewayVirtualInterfaceGroupId The ID of the virtual interface group.
     * @param list<string>|null $localGatewayVirtualInterfaceIds
     * @param ?string $localGatewayId The ID of the local gateway.
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the local gateway virtual interface
     *        group.
     * @param ?int $localBgpAsn The Autonomous System Number(ASN) for the local Border Gateway Protocol (BGP).
     * @param ?int $localBgpAsnExtended The extended 32-bit ASN for the local BGP configuration.
     * @param ?string $localGatewayVirtualInterfaceGroupArn The Amazon Resource Number (ARN) of the local gateway virtual
     *        interface group.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?LocalGatewayVirtualInterfaceGroupConfigurationState $configurationState The current state of the local
     *        gateway virtual interface group.
     */
    public function __construct(
        public readonly ?string $localGatewayVirtualInterfaceGroupId = null,
        public readonly ?array $localGatewayVirtualInterfaceIds = null,
        public readonly ?string $localGatewayId = null,
        public readonly ?string $ownerId = null,
        public readonly ?int $localBgpAsn = null,
        public readonly ?int $localBgpAsnExtended = null,
        public readonly ?string $localGatewayVirtualInterfaceGroupArn = null,
        public readonly ?array $tags = null,
        LocalGatewayVirtualInterfaceGroupConfigurationState|string|null $configurationState = null
    ) {
        $this->configurationState = $configurationState === null || $configurationState instanceof LocalGatewayVirtualInterfaceGroupConfigurationState ? $configurationState : LocalGatewayVirtualInterfaceGroupConfigurationState::fromValue($configurationState);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::localGatewayVirtualInterfaceGroup();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_LOCAL_GATEWAY_VIRTUAL_INTERFACE_GROUP_ID = $m[0];
        self::$SCHEMA_LOCAL_GATEWAY_VIRTUAL_INTERFACE_IDS = $m[1];
        self::$SCHEMA_LOCAL_GATEWAY_ID = $m[2];
        self::$SCHEMA_OWNER_ID = $m[3];
        self::$SCHEMA_LOCAL_BGP_ASN = $m[4];
        self::$SCHEMA_LOCAL_BGP_ASN_EXTENDED = $m[5];
        self::$SCHEMA_LOCAL_GATEWAY_VIRTUAL_INTERFACE_GROUP_ARN = $m[6];
        self::$SCHEMA_TAGS = $m[7];
        self::$SCHEMA_CONFIGURATION_STATE = $m[8];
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
        if (isset($this->localGatewayVirtualInterfaceGroupId)) {
            $serializer->serializeString(self::$SCHEMA_LOCAL_GATEWAY_VIRTUAL_INTERFACE_GROUP_ID, $this->localGatewayVirtualInterfaceGroupId, 0);
        }
        if (isset($this->localGatewayVirtualInterfaceIds)) {
            $serializer->serializeList(self::$SCHEMA_LOCAL_GATEWAY_VIRTUAL_INTERFACE_IDS, $this->localGatewayVirtualInterfaceIds, 1);
        }
        if (isset($this->localGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_LOCAL_GATEWAY_ID, $this->localGatewayId, 2);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 3);
        }
        if (isset($this->localBgpAsn)) {
            $serializer->serializeInteger(self::$SCHEMA_LOCAL_BGP_ASN, $this->localBgpAsn, 4);
        }
        if (isset($this->localBgpAsnExtended)) {
            $serializer->serializeInteger(self::$SCHEMA_LOCAL_BGP_ASN_EXTENDED, $this->localBgpAsnExtended, 5);
        }
        if (isset($this->localGatewayVirtualInterfaceGroupArn)) {
            $serializer->serializeString(self::$SCHEMA_LOCAL_GATEWAY_VIRTUAL_INTERFACE_GROUP_ARN, $this->localGatewayVirtualInterfaceGroupArn, 6);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 7);
        }
        if (isset($this->configurationState)) {
            $serializer->serializeString(self::$SCHEMA_CONFIGURATION_STATE, $this->configurationState->value, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->localGatewayVirtualInterfaceGroupId,
            1 => $this->localGatewayVirtualInterfaceIds,
            2 => $this->localGatewayId,
            3 => $this->ownerId,
            4 => $this->localBgpAsn,
            5 => $this->localBgpAsnExtended,
            6 => $this->localGatewayVirtualInterfaceGroupArn,
            7 => $this->tags,
            8 => $this->configurationState,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->localGatewayVirtualInterfaceGroupId,
            $this->localGatewayVirtualInterfaceIds,
            $this->localGatewayId,
            $this->ownerId,
            $this->localBgpAsn,
            $this->localBgpAsnExtended,
            $this->localGatewayVirtualInterfaceGroupArn,
            $this->tags,
            $this->configurationState
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
