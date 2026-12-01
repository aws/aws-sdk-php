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
 * Describes a managed prefix list.
 */
final class ManagedPrefixList implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ManagedPrefixList';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PREFIX_LIST_ID;
    private static Schema $SCHEMA_ADDRESS_FAMILY;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_STATE_MESSAGE;
    private static Schema $SCHEMA_PREFIX_LIST_ARN;
    private static Schema $SCHEMA_PREFIX_LIST_NAME;
    private static Schema $SCHEMA_MAX_ENTRIES;
    private static Schema $SCHEMA_VERSION;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_IPAM_PREFIX_LIST_RESOLVER_TARGET_ID;
    private static Schema $SCHEMA_IPAM_PREFIX_LIST_RESOLVER_SYNC_ENABLED;

    public readonly ?PrefixListState $state;

    /**
     * @param ?string $prefixListId The ID of the prefix list.
     * @param ?string $addressFamily The IP address version.
     * @param ?PrefixListState $state The current state of the prefix list.
     * @param ?string $stateMessage The state message.
     * @param ?string $prefixListArn The Amazon Resource Name (ARN) for the prefix list.
     * @param ?string $prefixListName The name of the prefix list.
     * @param ?int $maxEntries The maximum number of entries for the prefix list.
     * @param ?int $version The version of the prefix list.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?string $ownerId The ID of the owner of the prefix list.
     * @param ?string $ipamPrefixListResolverTargetId The ID of the IPAM prefix list resolver target associated with this
     *        managed prefix list. When set, this prefix list becomes an IPAM managed prefix list. An IPAM-managed prefix
     * list is a
     *        customer-managed prefix list that has been associated with an IPAM prefix list resolver target. When a prefix
     * list
     *        becomes IPAM managed, its CIDRs are automatically synchronized based on the IPAM prefix list resolver's CIDR
     *        selection rules, and direct CIDR modifications are restricted.
     * @param ?bool $ipamPrefixListResolverSyncEnabled Indicates whether synchronization with an IPAM prefix list resolver
     *        is enabled for this managed prefix list. When enabled, the prefix list CIDRs are automatically updated based
     * on the
     *        resolver's CIDR selection rules.
     */
    public function __construct(
        public readonly ?string $prefixListId = null,
        public readonly ?string $addressFamily = null,
        PrefixListState|string|null $state = null,
        public readonly ?string $stateMessage = null,
        public readonly ?string $prefixListArn = null,
        public readonly ?string $prefixListName = null,
        public readonly ?int $maxEntries = null,
        public readonly ?int $version = null,
        public readonly ?array $tags = null,
        public readonly ?string $ownerId = null,
        public readonly ?string $ipamPrefixListResolverTargetId = null,
        public readonly ?bool $ipamPrefixListResolverSyncEnabled = null
    ) {
        $this->state = $state === null || $state instanceof PrefixListState ? $state : PrefixListState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::managedPrefixList();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PREFIX_LIST_ID = $m[0];
        self::$SCHEMA_ADDRESS_FAMILY = $m[1];
        self::$SCHEMA_STATE = $m[2];
        self::$SCHEMA_STATE_MESSAGE = $m[3];
        self::$SCHEMA_PREFIX_LIST_ARN = $m[4];
        self::$SCHEMA_PREFIX_LIST_NAME = $m[5];
        self::$SCHEMA_MAX_ENTRIES = $m[6];
        self::$SCHEMA_VERSION = $m[7];
        self::$SCHEMA_TAGS = $m[8];
        self::$SCHEMA_OWNER_ID = $m[9];
        self::$SCHEMA_IPAM_PREFIX_LIST_RESOLVER_TARGET_ID = $m[10];
        self::$SCHEMA_IPAM_PREFIX_LIST_RESOLVER_SYNC_ENABLED = $m[11];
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
        if (isset($this->prefixListId)) {
            $serializer->serializeString(self::$SCHEMA_PREFIX_LIST_ID, $this->prefixListId, 0);
        }
        if (isset($this->addressFamily)) {
            $serializer->serializeString(self::$SCHEMA_ADDRESS_FAMILY, $this->addressFamily, 1);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 2);
        }
        if (isset($this->stateMessage)) {
            $serializer->serializeString(self::$SCHEMA_STATE_MESSAGE, $this->stateMessage, 3);
        }
        if (isset($this->prefixListArn)) {
            $serializer->serializeString(self::$SCHEMA_PREFIX_LIST_ARN, $this->prefixListArn, 4);
        }
        if (isset($this->prefixListName)) {
            $serializer->serializeString(self::$SCHEMA_PREFIX_LIST_NAME, $this->prefixListName, 5);
        }
        if (isset($this->maxEntries)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_ENTRIES, $this->maxEntries, 6);
        }
        if (isset($this->version)) {
            $serializer->serializeInteger(self::$SCHEMA_VERSION, $this->version, 7);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 8);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 9);
        }
        if (isset($this->ipamPrefixListResolverTargetId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_PREFIX_LIST_RESOLVER_TARGET_ID, $this->ipamPrefixListResolverTargetId, 10);
        }
        if (isset($this->ipamPrefixListResolverSyncEnabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_IPAM_PREFIX_LIST_RESOLVER_SYNC_ENABLED, $this->ipamPrefixListResolverSyncEnabled, 11);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->prefixListId,
            1 => $this->addressFamily,
            2 => $this->state,
            3 => $this->stateMessage,
            4 => $this->prefixListArn,
            5 => $this->prefixListName,
            6 => $this->maxEntries,
            7 => $this->version,
            8 => $this->tags,
            9 => $this->ownerId,
            10 => $this->ipamPrefixListResolverTargetId,
            11 => $this->ipamPrefixListResolverSyncEnabled,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->prefixListId,
            $this->addressFamily,
            $this->state,
            $this->stateMessage,
            $this->prefixListArn,
            $this->prefixListName,
            $this->maxEntries,
            $this->version,
            $this->tags,
            $this->ownerId,
            $this->ipamPrefixListResolverTargetId,
            $this->ipamPrefixListResolverSyncEnabled
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
