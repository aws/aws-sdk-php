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
 * Information about an address range that is provisioned for use with your Amazon Web Services resources through bring
 * your own IP addresses (BYOIP).
 */
final class ByoipCidr implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ByoipCidr';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CIDR;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_ASN_ASSOCIATIONS;
    private static Schema $SCHEMA_STATUS_MESSAGE;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_NETWORK_BORDER_GROUP;
    private static Schema $SCHEMA_ADVERTISEMENT_TYPE;
    private static Schema $SCHEMA_POOL_ID;
    private static Schema $SCHEMA_IPAM_POOL_ID;

    public readonly ?ByoipCidrState $state;

    /**
     * @param ?string $cidr The address range, in CIDR notation.
     * @param ?string $description The description of the address range.
     * @param list<\Aws\Services\Ec2\Shape\AsnAssociation>|null $asnAssociations
     * @param ?string $statusMessage Upon success, contains the ID of the address pool. Otherwise, contains an error
     *        message.
     * @param ?ByoipCidrState $state The state of the address range. advertised: The address range is being advertised to
     *        the internet by Amazon Web Services. deprovisioned: The address range is deprovisioned. failed-deprovision:
     * The
     *        request to deprovision the address range was unsuccessful. Ensure that all EIPs from the range have been
     * deallocated
     *        and try again. failed-provision: The request to provision the address range was unsuccessful.
     * pending-deprovision:
     *        You’ve submitted a request to deprovision an address range and it's pending. pending-provision: You’ve
     * submitted
     *        a request to provision an address range and it's pending. provisioned: The address range is provisioned and
     * can be
     *        advertised. The range is not currently advertised. provisioned-not-publicly-advertisable: The address range is
     *        provisioned and cannot be advertised.
     * @param ?string $networkBorderGroup If you have Local Zones enabled, you can choose a network border group for Local
     *        Zones when you provision and advertise a BYOIPv4 CIDR. Choose the network border group carefully as the EIP
     * and the
     *        Amazon Web Services resource it is associated with must reside in the same network border group. You can
     * provision
     *        BYOIP address ranges to and advertise them in the following Local Zone network border groups: us-east-1-dfw-2
     *        us-west-2-lax-1 us-west-2-phx-2 You cannot provision or advertise BYOIPv6 address ranges in Local Zones at
     * this time.
     * @param ?string $advertisementType Specifies the advertisement method for the BYOIP CIDR. Valid values are: unicast:
     *        IP is advertised from a single location (regional services like EC2) anycast: IP is advertised from multiple
     * global
     *        locations simultaneously (global services like CloudFront) For more information, see Bring your own IP to
     * CloudFront
     *        using IPAM in the Amazon VPC IPAM User Guide.
     * @param ?string $poolId The ID of the address pool associated with the CIDR.
     * @param ?string $ipamPoolId The ID of the IPAM pool associated with the CIDR.
     */
    public function __construct(
        public readonly ?string $cidr = null,
        public readonly ?string $description = null,
        public readonly ?array $asnAssociations = null,
        public readonly ?string $statusMessage = null,
        ByoipCidrState|string|null $state = null,
        public readonly ?string $networkBorderGroup = null,
        public readonly ?string $advertisementType = null,
        public readonly ?string $poolId = null,
        public readonly ?string $ipamPoolId = null
    ) {
        $this->state = $state === null || $state instanceof ByoipCidrState ? $state : ByoipCidrState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::byoipCidr();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CIDR = $m[0];
        self::$SCHEMA_DESCRIPTION = $m[1];
        self::$SCHEMA_ASN_ASSOCIATIONS = $m[2];
        self::$SCHEMA_STATUS_MESSAGE = $m[3];
        self::$SCHEMA_STATE = $m[4];
        self::$SCHEMA_NETWORK_BORDER_GROUP = $m[5];
        self::$SCHEMA_ADVERTISEMENT_TYPE = $m[6];
        self::$SCHEMA_POOL_ID = $m[7];
        self::$SCHEMA_IPAM_POOL_ID = $m[8];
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
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 1);
        }
        if (isset($this->asnAssociations)) {
            $serializer->serializeList(self::$SCHEMA_ASN_ASSOCIATIONS, $this->asnAssociations, 2);
        }
        if (isset($this->statusMessage)) {
            $serializer->serializeString(self::$SCHEMA_STATUS_MESSAGE, $this->statusMessage, 3);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 4);
        }
        if (isset($this->networkBorderGroup)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_BORDER_GROUP, $this->networkBorderGroup, 5);
        }
        if (isset($this->advertisementType)) {
            $serializer->serializeString(self::$SCHEMA_ADVERTISEMENT_TYPE, $this->advertisementType, 6);
        }
        if (isset($this->poolId)) {
            $serializer->serializeString(self::$SCHEMA_POOL_ID, $this->poolId, 7);
        }
        if (isset($this->ipamPoolId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_POOL_ID, $this->ipamPoolId, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->cidr,
            1 => $this->description,
            2 => $this->asnAssociations,
            3 => $this->statusMessage,
            4 => $this->state,
            5 => $this->networkBorderGroup,
            6 => $this->advertisementType,
            7 => $this->poolId,
            8 => $this->ipamPoolId,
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
            $this->description,
            $this->asnAssociations,
            $this->statusMessage,
            $this->state,
            $this->networkBorderGroup,
            $this->advertisementType,
            $this->poolId,
            $this->ipamPoolId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
