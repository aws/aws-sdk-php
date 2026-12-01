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
 * Describes a network ACL.
 */
final class NetworkAcl implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#NetworkAcl';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ASSOCIATIONS;
    private static Schema $SCHEMA_ENTRIES;
    private static Schema $SCHEMA_IS_DEFAULT;
    private static Schema $SCHEMA_NETWORK_ACL_ID;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_VPC_ID;
    private static Schema $SCHEMA_OWNER_ID;

    /**
     * @param list<\Aws\Services\Ec2\Shape\NetworkAclAssociation>|null $associations
     * @param list<\Aws\Services\Ec2\Shape\NetworkAclEntry>|null $entries
     * @param ?bool $isDefault Indicates whether this is the default network ACL for the VPC.
     * @param ?string $networkAclId The ID of the network ACL.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?string $vpcId The ID of the VPC for the network ACL.
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the network ACL.
     */
    public function __construct(
        public readonly ?array $associations = null,
        public readonly ?array $entries = null,
        public readonly ?bool $isDefault = null,
        public readonly ?string $networkAclId = null,
        public readonly ?array $tags = null,
        public readonly ?string $vpcId = null,
        public readonly ?string $ownerId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::networkAcl();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ASSOCIATIONS = $m[0];
        self::$SCHEMA_ENTRIES = $m[1];
        self::$SCHEMA_IS_DEFAULT = $m[2];
        self::$SCHEMA_NETWORK_ACL_ID = $m[3];
        self::$SCHEMA_TAGS = $m[4];
        self::$SCHEMA_VPC_ID = $m[5];
        self::$SCHEMA_OWNER_ID = $m[6];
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
        if (isset($this->associations)) {
            $serializer->serializeList(self::$SCHEMA_ASSOCIATIONS, $this->associations, 0);
        }
        if (isset($this->entries)) {
            $serializer->serializeList(self::$SCHEMA_ENTRIES, $this->entries, 1);
        }
        if (isset($this->isDefault)) {
            $serializer->serializeBoolean(self::$SCHEMA_IS_DEFAULT, $this->isDefault, 2);
        }
        if (isset($this->networkAclId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_ACL_ID, $this->networkAclId, 3);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 4);
        }
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 5);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->associations,
            1 => $this->entries,
            2 => $this->isDefault,
            3 => $this->networkAclId,
            4 => $this->tags,
            5 => $this->vpcId,
            6 => $this->ownerId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->associations,
            $this->entries,
            $this->isDefault,
            $this->networkAclId,
            $this->tags,
            $this->vpcId,
            $this->ownerId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
