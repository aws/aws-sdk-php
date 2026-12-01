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

final class ModifyIpamPrefixListResolverTargetRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyIpamPrefixListResolverTargetRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPAM_PREFIX_LIST_RESOLVER_TARGET_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_DESIRED_VERSION;
    private static Schema $SCHEMA_TRACK_LATEST_VERSION;
    private static Schema $SCHEMA_CLIENT_TOKEN;

    /**
     * @param ?string $ipamPrefixListResolverTargetId The ID of the IPAM prefix list resolver target to modify.
     * @param ?bool $dryRun A check for whether you have the required permissions for the action without actually making the
     *        request and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?int $desiredVersion The desired version of the prefix list to target. This allows you to pin the target to a
     *        specific version.
     * @param ?bool $trackLatestVersion Indicates whether the resolver target should automatically track the latest version
     *        of the prefix list. When enabled, the target will always synchronize with the most current version. Choose
     * this for
     *        automatic updates when you want your prefix lists to stay current with infrastructure changes without manual
     *        intervention.
     * @param ?string $clientToken A unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see Ensuring idempotency.
     */
    public function __construct(
        public readonly ?string $ipamPrefixListResolverTargetId = null,
        public readonly ?bool $dryRun = null,
        public readonly ?int $desiredVersion = null,
        public readonly ?bool $trackLatestVersion = null,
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
        $s = Schemas::modifyIpamPrefixListResolverTargetRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPAM_PREFIX_LIST_RESOLVER_TARGET_ID = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_DESIRED_VERSION = $m[2];
        self::$SCHEMA_TRACK_LATEST_VERSION = $m[3];
        self::$SCHEMA_CLIENT_TOKEN = $m[4];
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
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->desiredVersion)) {
            $serializer->serializeInteger(self::$SCHEMA_DESIRED_VERSION, $this->desiredVersion, 2);
        }
        if (isset($this->trackLatestVersion)) {
            $serializer->serializeBoolean(self::$SCHEMA_TRACK_LATEST_VERSION, $this->trackLatestVersion, 3);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ipamPrefixListResolverTargetId,
            1 => $this->dryRun,
            2 => $this->desiredVersion,
            3 => $this->trackLatestVersion,
            4 => $this->clientToken,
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
            $this->dryRun,
            $this->desiredVersion,
            $this->trackLatestVersion,
            $this->clientToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
