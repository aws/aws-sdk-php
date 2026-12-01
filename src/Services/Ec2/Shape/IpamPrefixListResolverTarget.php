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
 * Describes an IPAM prefix list resolver target. An IPAM prefix list resolver target is an association between a
 * specific customer-managed prefix list and an IPAM prefix list resolver. The target enables the resolver to
 * synchronize CIDRs selected by its rules into the specified prefix list, which can then be referenced in Amazon Web
 * Services resources.
 */
final class IpamPrefixListResolverTarget implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#IpamPrefixListResolverTarget';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPAM_PREFIX_LIST_RESOLVER_TARGET_ID;
    private static Schema $SCHEMA_IPAM_PREFIX_LIST_RESOLVER_TARGET_ARN;
    private static Schema $SCHEMA_IPAM_PREFIX_LIST_RESOLVER_ID;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_PREFIX_LIST_ID;
    private static Schema $SCHEMA_PREFIX_LIST_REGION;
    private static Schema $SCHEMA_DESIRED_VERSION;
    private static Schema $SCHEMA_LAST_SYNCED_VERSION;
    private static Schema $SCHEMA_TRACK_LATEST_VERSION;
    private static Schema $SCHEMA_STATE_MESSAGE;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_TAGS;

    public readonly ?IpamPrefixListResolverTargetState $state;

    /**
     * @param ?string $ipamPrefixListResolverTargetId The ID of the IPAM prefix list resolver target.
     * @param ?string $ipamPrefixListResolverTargetArn The Amazon Resource Name (ARN) of the IPAM prefix list resolver
     *        target.
     * @param ?string $ipamPrefixListResolverId The ID of the IPAM prefix list resolver associated with this target.
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the IPAM prefix list resolver target.
     * @param ?string $prefixListId The ID of the managed prefix list associated with this target.
     * @param ?string $prefixListRegion The Amazon Web Services Region where the prefix list associated with this target is
     *        located.
     * @param ?int $desiredVersion The desired version of the prefix list that this target should synchronize with.
     * @param ?int $lastSyncedVersion The version of the prefix list that was last successfully synchronized by this target.
     * @param ?bool $trackLatestVersion Indicates whether this target automatically tracks the latest version of the prefix
     *        list.
     * @param ?string $stateMessage A message describing the current state of the IPAM prefix list resolver target,
     *        including any error information.
     * @param ?IpamPrefixListResolverTargetState $state The current state of the IPAM prefix list resolver target. Valid
     *        values include create-in-progress, create-complete, create-failed, modify-in-progress, modify-complete,
     *        modify-failed, delete-in-progress, delete-complete, and delete-failed.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $ipamPrefixListResolverTargetId = null,
        public readonly ?string $ipamPrefixListResolverTargetArn = null,
        public readonly ?string $ipamPrefixListResolverId = null,
        public readonly ?string $ownerId = null,
        public readonly ?string $prefixListId = null,
        public readonly ?string $prefixListRegion = null,
        public readonly ?int $desiredVersion = null,
        public readonly ?int $lastSyncedVersion = null,
        public readonly ?bool $trackLatestVersion = null,
        public readonly ?string $stateMessage = null,
        IpamPrefixListResolverTargetState|string|null $state = null,
        public readonly ?array $tags = null
    ) {
        $this->state = $state === null || $state instanceof IpamPrefixListResolverTargetState ? $state : IpamPrefixListResolverTargetState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ipamPrefixListResolverTarget();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPAM_PREFIX_LIST_RESOLVER_TARGET_ID = $m[0];
        self::$SCHEMA_IPAM_PREFIX_LIST_RESOLVER_TARGET_ARN = $m[1];
        self::$SCHEMA_IPAM_PREFIX_LIST_RESOLVER_ID = $m[2];
        self::$SCHEMA_OWNER_ID = $m[3];
        self::$SCHEMA_PREFIX_LIST_ID = $m[4];
        self::$SCHEMA_PREFIX_LIST_REGION = $m[5];
        self::$SCHEMA_DESIRED_VERSION = $m[6];
        self::$SCHEMA_LAST_SYNCED_VERSION = $m[7];
        self::$SCHEMA_TRACK_LATEST_VERSION = $m[8];
        self::$SCHEMA_STATE_MESSAGE = $m[9];
        self::$SCHEMA_STATE = $m[10];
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
        if (isset($this->ipamPrefixListResolverTargetId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_PREFIX_LIST_RESOLVER_TARGET_ID, $this->ipamPrefixListResolverTargetId, 0);
        }
        if (isset($this->ipamPrefixListResolverTargetArn)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_PREFIX_LIST_RESOLVER_TARGET_ARN, $this->ipamPrefixListResolverTargetArn, 1);
        }
        if (isset($this->ipamPrefixListResolverId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_PREFIX_LIST_RESOLVER_ID, $this->ipamPrefixListResolverId, 2);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 3);
        }
        if (isset($this->prefixListId)) {
            $serializer->serializeString(self::$SCHEMA_PREFIX_LIST_ID, $this->prefixListId, 4);
        }
        if (isset($this->prefixListRegion)) {
            $serializer->serializeString(self::$SCHEMA_PREFIX_LIST_REGION, $this->prefixListRegion, 5);
        }
        if (isset($this->desiredVersion)) {
            $serializer->serializeInteger(self::$SCHEMA_DESIRED_VERSION, $this->desiredVersion, 6);
        }
        if (isset($this->lastSyncedVersion)) {
            $serializer->serializeInteger(self::$SCHEMA_LAST_SYNCED_VERSION, $this->lastSyncedVersion, 7);
        }
        if (isset($this->trackLatestVersion)) {
            $serializer->serializeBoolean(self::$SCHEMA_TRACK_LATEST_VERSION, $this->trackLatestVersion, 8);
        }
        if (isset($this->stateMessage)) {
            $serializer->serializeString(self::$SCHEMA_STATE_MESSAGE, $this->stateMessage, 9);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 10);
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
            0 => $this->ipamPrefixListResolverTargetId,
            1 => $this->ipamPrefixListResolverTargetArn,
            2 => $this->ipamPrefixListResolverId,
            3 => $this->ownerId,
            4 => $this->prefixListId,
            5 => $this->prefixListRegion,
            6 => $this->desiredVersion,
            7 => $this->lastSyncedVersion,
            8 => $this->trackLatestVersion,
            9 => $this->stateMessage,
            10 => $this->state,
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
            $this->ipamPrefixListResolverTargetId,
            $this->ipamPrefixListResolverTargetArn,
            $this->ipamPrefixListResolverId,
            $this->ownerId,
            $this->prefixListId,
            $this->prefixListRegion,
            $this->desiredVersion,
            $this->lastSyncedVersion,
            $this->trackLatestVersion,
            $this->stateMessage,
            $this->state,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
