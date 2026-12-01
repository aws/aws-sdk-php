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
 * Describes an IPAM prefix list resolver. An IPAM prefix list resolver is a component that manages the synchronization
 * between IPAM's CIDR selection rules and customer-managed prefix lists. It automates connectivity configurations by
 * selecting CIDRs from IPAM's database based on your business logic and synchronizing them with prefix lists used in
 * resources such as VPC route tables and security groups.
 */
final class IpamPrefixListResolver implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#IpamPrefixListResolver';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_IPAM_PREFIX_LIST_RESOLVER_ID;
    private static Schema $SCHEMA_IPAM_PREFIX_LIST_RESOLVER_ARN;
    private static Schema $SCHEMA_IPAM_ARN;
    private static Schema $SCHEMA_IPAM_REGION;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_ADDRESS_FAMILY;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_LAST_VERSION_CREATION_STATUS;
    private static Schema $SCHEMA_LAST_VERSION_CREATION_STATUS_MESSAGE;

    public readonly ?AddressFamily $addressFamily;
    public readonly ?IpamPrefixListResolverState $state;
    public readonly ?IpamPrefixListResolverVersionCreationStatus $lastVersionCreationStatus;

    /**
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the IPAM prefix list resolver.
     * @param ?string $ipamPrefixListResolverId The ID of the IPAM prefix list resolver.
     * @param ?string $ipamPrefixListResolverArn The Amazon Resource Name (ARN) of the IPAM prefix list resolver.
     * @param ?string $ipamArn The Amazon Resource Name (ARN) of the IPAM associated with this resolver.
     * @param ?string $ipamRegion The Amazon Web Services Region where the associated IPAM is located.
     * @param ?string $description The description of the IPAM prefix list resolver.
     * @param ?AddressFamily $addressFamily The address family (IPv4 or IPv6) for the IPAM prefix list resolver.
     * @param ?IpamPrefixListResolverState $state The current state of the IPAM prefix list resolver. Valid values include
     *        create-in-progress, create-complete, create-failed, modify-in-progress, modify-complete, modify-failed,
     *        delete-in-progress, delete-complete, and delete-failed.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?IpamPrefixListResolverVersionCreationStatus $lastVersionCreationStatus The status for the last time a version
     *        was created. Each version is a snapshot of what CIDRs matched your rules at that moment in time. The version
     * number
     *        increments every time the CIDR list changes due to infrastructure changes.
     * @param ?string $lastVersionCreationStatusMessage The status message for the last time a version was created. Each
     *        version is a snapshot of what CIDRs matched your rules at that moment in time. The version number increments
     * every
     *        time the CIDR list changes due to infrastructure changes.
     */
    public function __construct(
        public readonly ?string $ownerId = null,
        public readonly ?string $ipamPrefixListResolverId = null,
        public readonly ?string $ipamPrefixListResolverArn = null,
        public readonly ?string $ipamArn = null,
        public readonly ?string $ipamRegion = null,
        public readonly ?string $description = null,
        AddressFamily|string|null $addressFamily = null,
        IpamPrefixListResolverState|string|null $state = null,
        public readonly ?array $tags = null,
        IpamPrefixListResolverVersionCreationStatus|string|null $lastVersionCreationStatus = null,
        public readonly ?string $lastVersionCreationStatusMessage = null
    ) {
        $this->addressFamily = $addressFamily === null || $addressFamily instanceof AddressFamily ? $addressFamily : AddressFamily::fromValue($addressFamily);
        $this->state = $state === null || $state instanceof IpamPrefixListResolverState ? $state : IpamPrefixListResolverState::fromValue($state);
        $this->lastVersionCreationStatus = $lastVersionCreationStatus === null || $lastVersionCreationStatus instanceof IpamPrefixListResolverVersionCreationStatus ? $lastVersionCreationStatus : IpamPrefixListResolverVersionCreationStatus::fromValue($lastVersionCreationStatus);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ipamPrefixListResolver();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_OWNER_ID = $m[0];
        self::$SCHEMA_IPAM_PREFIX_LIST_RESOLVER_ID = $m[1];
        self::$SCHEMA_IPAM_PREFIX_LIST_RESOLVER_ARN = $m[2];
        self::$SCHEMA_IPAM_ARN = $m[3];
        self::$SCHEMA_IPAM_REGION = $m[4];
        self::$SCHEMA_DESCRIPTION = $m[5];
        self::$SCHEMA_ADDRESS_FAMILY = $m[6];
        self::$SCHEMA_STATE = $m[7];
        self::$SCHEMA_TAGS = $m[8];
        self::$SCHEMA_LAST_VERSION_CREATION_STATUS = $m[9];
        self::$SCHEMA_LAST_VERSION_CREATION_STATUS_MESSAGE = $m[10];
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
        if (isset($this->ipamPrefixListResolverId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_PREFIX_LIST_RESOLVER_ID, $this->ipamPrefixListResolverId, 1);
        }
        if (isset($this->ipamPrefixListResolverArn)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_PREFIX_LIST_RESOLVER_ARN, $this->ipamPrefixListResolverArn, 2);
        }
        if (isset($this->ipamArn)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_ARN, $this->ipamArn, 3);
        }
        if (isset($this->ipamRegion)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_REGION, $this->ipamRegion, 4);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 5);
        }
        if (isset($this->addressFamily)) {
            $serializer->serializeString(self::$SCHEMA_ADDRESS_FAMILY, $this->addressFamily->value, 6);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 7);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 8);
        }
        if (isset($this->lastVersionCreationStatus)) {
            $serializer->serializeString(self::$SCHEMA_LAST_VERSION_CREATION_STATUS, $this->lastVersionCreationStatus->value, 9);
        }
        if (isset($this->lastVersionCreationStatusMessage)) {
            $serializer->serializeString(self::$SCHEMA_LAST_VERSION_CREATION_STATUS_MESSAGE, $this->lastVersionCreationStatusMessage, 10);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ownerId,
            1 => $this->ipamPrefixListResolverId,
            2 => $this->ipamPrefixListResolverArn,
            3 => $this->ipamArn,
            4 => $this->ipamRegion,
            5 => $this->description,
            6 => $this->addressFamily,
            7 => $this->state,
            8 => $this->tags,
            9 => $this->lastVersionCreationStatus,
            10 => $this->lastVersionCreationStatusMessage,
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
            $this->ipamPrefixListResolverId,
            $this->ipamPrefixListResolverArn,
            $this->ipamArn,
            $this->ipamRegion,
            $this->description,
            $this->addressFamily,
            $this->state,
            $this->tags,
            $this->lastVersionCreationStatus,
            $this->lastVersionCreationStatusMessage
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
