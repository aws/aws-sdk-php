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

final class ModifyManagedPrefixListRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyManagedPrefixListRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PREFIX_LIST_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_CURRENT_VERSION;
    private static Schema $SCHEMA_PREFIX_LIST_NAME;
    private static Schema $SCHEMA_ADD_ENTRIES;
    private static Schema $SCHEMA_REMOVE_ENTRIES;
    private static Schema $SCHEMA_MAX_ENTRIES;
    private static Schema $SCHEMA_IPAM_PREFIX_LIST_RESOLVER_SYNC_ENABLED;

    /**
     * @param ?string $prefixListId The ID of the prefix list.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?int $currentVersion The current version of the prefix list.
     * @param ?string $prefixListName A name for the prefix list.
     * @param list<\Aws\Services\Ec2\Shape\AddPrefixListEntry>|null $addEntries
     * @param list<\Aws\Services\Ec2\Shape\RemovePrefixListEntry>|null $removeEntries
     * @param ?int $maxEntries The maximum number of entries for the prefix list. You cannot modify the entries of a prefix
     *        list and modify the size of a prefix list at the same time. If any of the resources that reference the prefix
     * list
     *        cannot support the new maximum size, the modify operation fails. Check the state message for the IDs of the
     * first ten
     *        resources that do not support the new maximum size.
     * @param ?bool $ipamPrefixListResolverSyncEnabled Indicates whether synchronization with an IPAM prefix list resolver
     *        should be enabled for this managed prefix list. When enabled, the prefix list CIDRs are automatically updated
     * based
     *        on the associated resolver's CIDR selection rules.
     */
    public function __construct(
        public readonly ?string $prefixListId = null,
        public readonly ?bool $dryRun = null,
        public readonly ?int $currentVersion = null,
        public readonly ?string $prefixListName = null,
        public readonly ?array $addEntries = null,
        public readonly ?array $removeEntries = null,
        public readonly ?int $maxEntries = null,
        public readonly ?bool $ipamPrefixListResolverSyncEnabled = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyManagedPrefixListRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PREFIX_LIST_ID = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_CURRENT_VERSION = $m[2];
        self::$SCHEMA_PREFIX_LIST_NAME = $m[3];
        self::$SCHEMA_ADD_ENTRIES = $m[4];
        self::$SCHEMA_REMOVE_ENTRIES = $m[5];
        self::$SCHEMA_MAX_ENTRIES = $m[6];
        self::$SCHEMA_IPAM_PREFIX_LIST_RESOLVER_SYNC_ENABLED = $m[7];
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
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->currentVersion)) {
            $serializer->serializeInteger(self::$SCHEMA_CURRENT_VERSION, $this->currentVersion, 2);
        }
        if (isset($this->prefixListName)) {
            $serializer->serializeString(self::$SCHEMA_PREFIX_LIST_NAME, $this->prefixListName, 3);
        }
        if (isset($this->addEntries)) {
            $serializer->serializeList(self::$SCHEMA_ADD_ENTRIES, $this->addEntries, 4);
        }
        if (isset($this->removeEntries)) {
            $serializer->serializeList(self::$SCHEMA_REMOVE_ENTRIES, $this->removeEntries, 5);
        }
        if (isset($this->maxEntries)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_ENTRIES, $this->maxEntries, 6);
        }
        if (isset($this->ipamPrefixListResolverSyncEnabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_IPAM_PREFIX_LIST_RESOLVER_SYNC_ENABLED, $this->ipamPrefixListResolverSyncEnabled, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->prefixListId,
            1 => $this->dryRun,
            2 => $this->currentVersion,
            3 => $this->prefixListName,
            4 => $this->addEntries,
            5 => $this->removeEntries,
            6 => $this->maxEntries,
            7 => $this->ipamPrefixListResolverSyncEnabled,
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
            $this->dryRun,
            $this->currentVersion,
            $this->prefixListName,
            $this->addEntries,
            $this->removeEntries,
            $this->maxEntries,
            $this->ipamPrefixListResolverSyncEnabled
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
