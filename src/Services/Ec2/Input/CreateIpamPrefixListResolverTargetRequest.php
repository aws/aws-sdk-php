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

final class CreateIpamPrefixListResolverTargetRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateIpamPrefixListResolverTargetRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPAM_PREFIX_LIST_RESOLVER_ID;
    private static Schema $SCHEMA_PREFIX_LIST_ID;
    private static Schema $SCHEMA_PREFIX_LIST_REGION;
    private static Schema $SCHEMA_TRACK_LATEST_VERSION;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_DESIRED_VERSION;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_CLIENT_TOKEN;

    /**
     * @param ?string $ipamPrefixListResolverId The ID of the IPAM prefix list resolver that will manage the synchronization
     *        of CIDRs to the target prefix list.
     * @param ?string $prefixListId The ID of the managed prefix list that will be synchronized with CIDRs selected by the
     *        IPAM prefix list resolver. This prefix list becomes an IPAM managed prefix list. An IPAM-managed prefix list
     * is a
     *        customer-managed prefix list that has been associated with an IPAM prefix list resolver target. When a prefix
     * list
     *        becomes IPAM managed, its CIDRs are automatically synchronized based on the IPAM prefix list resolver's CIDR
     *        selection rules, and direct CIDR modifications are restricted.
     * @param ?string $prefixListRegion The Amazon Web Services Region where the prefix list is located. This is required
     *        when referencing a prefix list in a different Region.
     * @param ?bool $trackLatestVersion Indicates whether the resolver target should automatically track the latest version
     *        of the prefix list. When enabled, the target will always synchronize with the most current version of the
     * prefix
     *        list. Choose this for automatic updates when you want your prefix lists to stay current with infrastructure
     * changes
     *        without manual intervention.
     * @param ?bool $dryRun A check for whether you have the required permissions for the action without actually making the
     *        request and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?int $desiredVersion The specific version of the prefix list to target. If not specified, the resolver will
     *        target the latest version.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?string $clientToken A unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see Ensuring idempotency.
     */
    public function __construct(
        public readonly ?string $ipamPrefixListResolverId = null,
        public readonly ?string $prefixListId = null,
        public readonly ?string $prefixListRegion = null,
        public readonly ?bool $trackLatestVersion = null,
        public readonly ?bool $dryRun = null,
        public readonly ?int $desiredVersion = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?string $clientToken = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createIpamPrefixListResolverTargetRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPAM_PREFIX_LIST_RESOLVER_ID = $m[0];
        self::$SCHEMA_PREFIX_LIST_ID = $m[1];
        self::$SCHEMA_PREFIX_LIST_REGION = $m[2];
        self::$SCHEMA_TRACK_LATEST_VERSION = $m[3];
        self::$SCHEMA_DRY_RUN = $m[4];
        self::$SCHEMA_DESIRED_VERSION = $m[5];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[6];
        self::$SCHEMA_CLIENT_TOKEN = $m[7];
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
        if (isset($this->ipamPrefixListResolverId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_PREFIX_LIST_RESOLVER_ID, $this->ipamPrefixListResolverId, 0);
        }
        if (isset($this->prefixListId)) {
            $serializer->serializeString(self::$SCHEMA_PREFIX_LIST_ID, $this->prefixListId, 1);
        }
        if (isset($this->prefixListRegion)) {
            $serializer->serializeString(self::$SCHEMA_PREFIX_LIST_REGION, $this->prefixListRegion, 2);
        }
        if (isset($this->trackLatestVersion)) {
            $serializer->serializeBoolean(self::$SCHEMA_TRACK_LATEST_VERSION, $this->trackLatestVersion, 3);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 4);
        }
        if (isset($this->desiredVersion)) {
            $serializer->serializeInteger(self::$SCHEMA_DESIRED_VERSION, $this->desiredVersion, 5);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 6);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ipamPrefixListResolverId,
            1 => $this->prefixListId,
            2 => $this->prefixListRegion,
            3 => $this->trackLatestVersion,
            4 => $this->dryRun,
            5 => $this->desiredVersion,
            6 => $this->tagSpecifications,
            7 => $this->clientToken,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ipamPrefixListResolverId,
            $this->prefixListId,
            $this->prefixListRegion,
            $this->trackLatestVersion,
            $this->dryRun,
            $this->desiredVersion,
            $this->tagSpecifications,
            $this->clientToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
