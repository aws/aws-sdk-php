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
 * Contains information about an association between an IPAM and a Regional Internet Registry (RIR) for delegated RPKI
 * management.
 */
final class IpamInternetRegistryAssociation implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#IpamInternetRegistryAssociation';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_IPAM_INTERNET_REGISTRY_ASSOCIATION_ID;
    private static Schema $SCHEMA_IPAM_INTERNET_REGISTRY_ASSOCIATION_ARN;
    private static Schema $SCHEMA_IPAM_ID;
    private static Schema $SCHEMA_IPAM_REGION;
    private static Schema $SCHEMA_RIR;
    private static Schema $SCHEMA_ORGANIZATION_HANDLE;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_STATE_MESSAGE;
    private static Schema $SCHEMA_CHILD_REQUEST_XML;
    private static Schema $SCHEMA_TAGS;

    public readonly ?Rir $rir;
    public readonly ?IpamInternetRegistryAssociationState $state;

    /**
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the internet registry association.
     * @param ?string $ipamInternetRegistryAssociationId The ID of the internet registry association.
     * @param ?string $ipamInternetRegistryAssociationArn The Amazon Resource Name (ARN) of the internet registry
     *        association.
     * @param ?string $ipamId The ID of the associated IPAM.
     * @param ?string $ipamRegion The Amazon Web Services Region of the IPAM.
     * @param ?Rir $rir The internet registry. Possible values: ripe - RIPE NCC (Europe, the Middle East, and Central Asia).
     *        apnic - APNIC (Asia Pacific). arin - ARIN (North America). lacnic - LACNIC (Latin America and the Caribbean).
     * nicbr -
     *        NIC.br (Brazil).
     * @param ?string $organizationHandle The organization handle at the internet registry.
     * @param ?string $description The description of the internet registry association.
     * @param ?IpamInternetRegistryAssociationState $state The state of the internet registry association. Valid values:
     *        pending-enable | create-in-progress | create-failed | enable-in-progress | enable-complete | enable-failed |
     *        disable-in-progress | disable-complete | disable-failed | delete-in-progress | delete-complete |
     * delete-failed.
     * @param ?string $stateMessage A message describing the current state of the internet registry association, including
     *        additional details such as the reason for a failure.
     * @param ?string $childRequestXml The XML content for the child request to be submitted to the internet registry to
     *        complete the BPKI setup.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $ownerId = null,
        public readonly ?string $ipamInternetRegistryAssociationId = null,
        public readonly ?string $ipamInternetRegistryAssociationArn = null,
        public readonly ?string $ipamId = null,
        public readonly ?string $ipamRegion = null,
        Rir|string|null $rir = null,
        public readonly ?string $organizationHandle = null,
        public readonly ?string $description = null,
        IpamInternetRegistryAssociationState|string|null $state = null,
        public readonly ?string $stateMessage = null,
        public readonly ?string $childRequestXml = null,
        public readonly ?array $tags = null
    ) {
        $this->rir = $rir === null || $rir instanceof Rir ? $rir : Rir::fromValue($rir);
        $this->state = $state === null || $state instanceof IpamInternetRegistryAssociationState ? $state : IpamInternetRegistryAssociationState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ipamInternetRegistryAssociation();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_OWNER_ID = $m[0];
        self::$SCHEMA_IPAM_INTERNET_REGISTRY_ASSOCIATION_ID = $m[1];
        self::$SCHEMA_IPAM_INTERNET_REGISTRY_ASSOCIATION_ARN = $m[2];
        self::$SCHEMA_IPAM_ID = $m[3];
        self::$SCHEMA_IPAM_REGION = $m[4];
        self::$SCHEMA_RIR = $m[5];
        self::$SCHEMA_ORGANIZATION_HANDLE = $m[6];
        self::$SCHEMA_DESCRIPTION = $m[7];
        self::$SCHEMA_STATE = $m[8];
        self::$SCHEMA_STATE_MESSAGE = $m[9];
        self::$SCHEMA_CHILD_REQUEST_XML = $m[10];
        self::$SCHEMA_TAGS = $m[11];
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
        if (isset($this->ipamInternetRegistryAssociationId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_INTERNET_REGISTRY_ASSOCIATION_ID, $this->ipamInternetRegistryAssociationId, 1);
        }
        if (isset($this->ipamInternetRegistryAssociationArn)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_INTERNET_REGISTRY_ASSOCIATION_ARN, $this->ipamInternetRegistryAssociationArn, 2);
        }
        if (isset($this->ipamId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_ID, $this->ipamId, 3);
        }
        if (isset($this->ipamRegion)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_REGION, $this->ipamRegion, 4);
        }
        if (isset($this->rir)) {
            $serializer->serializeString(self::$SCHEMA_RIR, $this->rir->value, 5);
        }
        if (isset($this->organizationHandle)) {
            $serializer->serializeString(self::$SCHEMA_ORGANIZATION_HANDLE, $this->organizationHandle, 6);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 7);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 8);
        }
        if (isset($this->stateMessage)) {
            $serializer->serializeString(self::$SCHEMA_STATE_MESSAGE, $this->stateMessage, 9);
        }
        if (isset($this->childRequestXml)) {
            $serializer->serializeString(self::$SCHEMA_CHILD_REQUEST_XML, $this->childRequestXml, 10);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 11);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ownerId,
            1 => $this->ipamInternetRegistryAssociationId,
            2 => $this->ipamInternetRegistryAssociationArn,
            3 => $this->ipamId,
            4 => $this->ipamRegion,
            5 => $this->rir,
            6 => $this->organizationHandle,
            7 => $this->description,
            8 => $this->state,
            9 => $this->stateMessage,
            10 => $this->childRequestXml,
            11 => $this->tags,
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
            $this->ipamInternetRegistryAssociationId,
            $this->ipamInternetRegistryAssociationArn,
            $this->ipamId,
            $this->ipamRegion,
            $this->rir,
            $this->organizationHandle,
            $this->description,
            $this->state,
            $this->stateMessage,
            $this->childRequestXml,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
