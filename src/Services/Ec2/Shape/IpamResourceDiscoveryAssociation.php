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
 * An IPAM resource discovery association. An associated resource discovery is a resource discovery that has been
 * associated with an IPAM. IPAM aggregates the resource CIDRs discovered by the associated resource discovery.
 */
final class IpamResourceDiscoveryAssociation implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#IpamResourceDiscoveryAssociation';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_IPAM_RESOURCE_DISCOVERY_ASSOCIATION_ID;
    private static Schema $SCHEMA_IPAM_RESOURCE_DISCOVERY_ASSOCIATION_ARN;
    private static Schema $SCHEMA_IPAM_RESOURCE_DISCOVERY_ID;
    private static Schema $SCHEMA_IPAM_ID;
    private static Schema $SCHEMA_IPAM_ARN;
    private static Schema $SCHEMA_IPAM_REGION;
    private static Schema $SCHEMA_IS_DEFAULT;
    private static Schema $SCHEMA_RESOURCE_DISCOVERY_STATUS;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_TAGS;

    public readonly ?IpamAssociatedResourceDiscoveryStatus $resourceDiscoveryStatus;
    public readonly ?IpamResourceDiscoveryAssociationState $state;

    /**
     * @param ?string $ownerId The Amazon Web Services account ID of the resource discovery owner.
     * @param ?string $ipamResourceDiscoveryAssociationId The resource discovery association ID.
     * @param ?string $ipamResourceDiscoveryAssociationArn The resource discovery association Amazon Resource Name (ARN).
     * @param ?string $ipamResourceDiscoveryId The resource discovery ID.
     * @param ?string $ipamId The IPAM ID.
     * @param ?string $ipamArn The IPAM ARN.
     * @param ?string $ipamRegion The IPAM home Region.
     * @param ?bool $isDefault Defines if the resource discovery is the default. When you create an IPAM, a default resource
     *        discovery is created for your IPAM and it's associated with your IPAM.
     * @param ?IpamAssociatedResourceDiscoveryStatus $resourceDiscoveryStatus The resource discovery status. active -
     *        Connection or permissions required to read the results of the resource discovery are intact. not-found -
     * Connection
     *        or permissions required to read the results of the resource discovery are broken. This may happen if the owner
     * of the
     *        resource discovery stopped sharing it or deleted the resource discovery. Verify the resource discovery still
     * exists
     *        and the Amazon Web Services RAM resource share is still intact.
     * @param ?IpamResourceDiscoveryAssociationState $state The lifecycle state of the association when you associate or
     *        disassociate a resource discovery. associate-in-progress - Resource discovery is being associated.
     * associate-complete
     *        - Resource discovery association is complete. associate-failed - Resource discovery association has failed.
     *        disassociate-in-progress - Resource discovery is being disassociated. disassociate-complete - Resource
     * discovery
     *        disassociation is complete. disassociate-failed - Resource discovery disassociation has failed.
     * isolate-in-progress -
     *        Amazon Web Services account that created the resource discovery association has been removed and the resource
     *        discovery association is being isolated. isolate-complete - Resource discovery isolation is complete.
     *        restore-in-progress - Resource discovery is being restored.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $ownerId = null,
        public readonly ?string $ipamResourceDiscoveryAssociationId = null,
        public readonly ?string $ipamResourceDiscoveryAssociationArn = null,
        public readonly ?string $ipamResourceDiscoveryId = null,
        public readonly ?string $ipamId = null,
        public readonly ?string $ipamArn = null,
        public readonly ?string $ipamRegion = null,
        public readonly ?bool $isDefault = null,
        IpamAssociatedResourceDiscoveryStatus|string|null $resourceDiscoveryStatus = null,
        IpamResourceDiscoveryAssociationState|string|null $state = null,
        public readonly ?array $tags = null
    ) {
        $this->resourceDiscoveryStatus = $resourceDiscoveryStatus === null || $resourceDiscoveryStatus instanceof IpamAssociatedResourceDiscoveryStatus ? $resourceDiscoveryStatus : IpamAssociatedResourceDiscoveryStatus::fromValue($resourceDiscoveryStatus);
        $this->state = $state === null || $state instanceof IpamResourceDiscoveryAssociationState ? $state : IpamResourceDiscoveryAssociationState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ipamResourceDiscoveryAssociation();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_OWNER_ID = $m[0];
        self::$SCHEMA_IPAM_RESOURCE_DISCOVERY_ASSOCIATION_ID = $m[1];
        self::$SCHEMA_IPAM_RESOURCE_DISCOVERY_ASSOCIATION_ARN = $m[2];
        self::$SCHEMA_IPAM_RESOURCE_DISCOVERY_ID = $m[3];
        self::$SCHEMA_IPAM_ID = $m[4];
        self::$SCHEMA_IPAM_ARN = $m[5];
        self::$SCHEMA_IPAM_REGION = $m[6];
        self::$SCHEMA_IS_DEFAULT = $m[7];
        self::$SCHEMA_RESOURCE_DISCOVERY_STATUS = $m[8];
        self::$SCHEMA_STATE = $m[9];
        self::$SCHEMA_TAGS = $m[10];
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
        if (isset($this->ipamResourceDiscoveryAssociationId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_RESOURCE_DISCOVERY_ASSOCIATION_ID, $this->ipamResourceDiscoveryAssociationId, 1);
        }
        if (isset($this->ipamResourceDiscoveryAssociationArn)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_RESOURCE_DISCOVERY_ASSOCIATION_ARN, $this->ipamResourceDiscoveryAssociationArn, 2);
        }
        if (isset($this->ipamResourceDiscoveryId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_RESOURCE_DISCOVERY_ID, $this->ipamResourceDiscoveryId, 3);
        }
        if (isset($this->ipamId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_ID, $this->ipamId, 4);
        }
        if (isset($this->ipamArn)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_ARN, $this->ipamArn, 5);
        }
        if (isset($this->ipamRegion)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_REGION, $this->ipamRegion, 6);
        }
        if (isset($this->isDefault)) {
            $serializer->serializeBoolean(self::$SCHEMA_IS_DEFAULT, $this->isDefault, 7);
        }
        if (isset($this->resourceDiscoveryStatus)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_DISCOVERY_STATUS, $this->resourceDiscoveryStatus->value, 8);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 9);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 10);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ownerId,
            1 => $this->ipamResourceDiscoveryAssociationId,
            2 => $this->ipamResourceDiscoveryAssociationArn,
            3 => $this->ipamResourceDiscoveryId,
            4 => $this->ipamId,
            5 => $this->ipamArn,
            6 => $this->ipamRegion,
            7 => $this->isDefault,
            8 => $this->resourceDiscoveryStatus,
            9 => $this->state,
            10 => $this->tags,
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
            $this->ipamResourceDiscoveryAssociationId,
            $this->ipamResourceDiscoveryAssociationArn,
            $this->ipamResourceDiscoveryId,
            $this->ipamId,
            $this->ipamArn,
            $this->ipamRegion,
            $this->isDefault,
            $this->resourceDiscoveryStatus,
            $this->state,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
