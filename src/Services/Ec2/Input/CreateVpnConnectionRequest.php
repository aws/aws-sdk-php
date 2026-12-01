<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\VpnConnectionOptionsSpecification;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * Contains the parameters for CreateVpnConnection.
 */
final class CreateVpnConnectionRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateVpnConnectionRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CUSTOMER_GATEWAY_ID;
    private static Schema $SCHEMA_TYPE;
    private static Schema $SCHEMA_VPN_GATEWAY_ID;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ID;
    private static Schema $SCHEMA_VPN_CONCENTRATOR_ID;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_PRE_SHARED_KEY_STORAGE;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_OPTIONS;

    /**
     * @param ?string $customerGatewayId The ID of the customer gateway.
     * @param ?string $type The type of VPN connection (ipsec.1).
     * @param ?string $vpnGatewayId The ID of the virtual private gateway. If you specify a virtual private gateway, you
     *        cannot specify a transit gateway.
     * @param ?string $transitGatewayId The ID of the transit gateway. If you specify a transit gateway, you cannot specify
     *        a virtual private gateway.
     * @param ?string $vpnConcentratorId The ID of the VPN concentrator to associate with the VPN connection.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?string $preSharedKeyStorage Specifies the storage mode for the pre-shared key (PSK). Valid values are
     *        Standard" (stored in the Site-to-Site VPN service) or SecretsManager (stored in Amazon Web Services Secrets
     * Manager).
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?VpnConnectionOptionsSpecification $options The options for the VPN connection.
     */
    public function __construct(
        public readonly ?string $customerGatewayId = null,
        public readonly ?string $type = null,
        public readonly ?string $vpnGatewayId = null,
        public readonly ?string $transitGatewayId = null,
        public readonly ?string $vpnConcentratorId = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?string $preSharedKeyStorage = null,
        public readonly ?bool $dryRun = null,
        public readonly ?VpnConnectionOptionsSpecification $options = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createVpnConnectionRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CUSTOMER_GATEWAY_ID = $m[0];
        self::$SCHEMA_TYPE = $m[1];
        self::$SCHEMA_VPN_GATEWAY_ID = $m[2];
        self::$SCHEMA_TRANSIT_GATEWAY_ID = $m[3];
        self::$SCHEMA_VPN_CONCENTRATOR_ID = $m[4];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[5];
        self::$SCHEMA_PRE_SHARED_KEY_STORAGE = $m[6];
        self::$SCHEMA_DRY_RUN = $m[7];
        self::$SCHEMA_OPTIONS = $m[8];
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
        if (isset($this->customerGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_CUSTOMER_GATEWAY_ID, $this->customerGatewayId, 0);
        }
        if (isset($this->type)) {
            $serializer->serializeString(self::$SCHEMA_TYPE, $this->type, 1);
        }
        if (isset($this->vpnGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_VPN_GATEWAY_ID, $this->vpnGatewayId, 2);
        }
        if (isset($this->transitGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ID, $this->transitGatewayId, 3);
        }
        if (isset($this->vpnConcentratorId)) {
            $serializer->serializeString(self::$SCHEMA_VPN_CONCENTRATOR_ID, $this->vpnConcentratorId, 4);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 5);
        }
        if (isset($this->preSharedKeyStorage)) {
            $serializer->serializeString(self::$SCHEMA_PRE_SHARED_KEY_STORAGE, $this->preSharedKeyStorage, 6);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 7);
        }
        if (isset($this->options)) {
            $serializer->serializeStruct(self::$SCHEMA_OPTIONS, $this->options, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->customerGatewayId,
            1 => $this->type,
            2 => $this->vpnGatewayId,
            3 => $this->transitGatewayId,
            4 => $this->vpnConcentratorId,
            5 => $this->tagSpecifications,
            6 => $this->preSharedKeyStorage,
            7 => $this->dryRun,
            8 => $this->options,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->customerGatewayId,
            $this->type,
            $this->vpnGatewayId,
            $this->transitGatewayId,
            $this->vpnConcentratorId,
            $this->tagSpecifications,
            $this->preSharedKeyStorage,
            $this->dryRun,
            $this->options
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
