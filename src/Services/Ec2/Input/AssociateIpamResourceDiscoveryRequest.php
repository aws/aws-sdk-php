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

final class AssociateIpamResourceDiscoveryRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AssociateIpamResourceDiscoveryRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPAM_ID;
    private static Schema $SCHEMA_IPAM_RESOURCE_DISCOVERY_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_CLIENT_TOKEN;

    /**
     * @param ?string $ipamId An IPAM ID.
     * @param ?string $ipamResourceDiscoveryId A resource discovery ID.
     * @param ?bool $dryRun A check for whether you have the required permissions for the action without actually making the
     *        request and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?string $clientToken A client token.
     */
    public function __construct(
        public readonly ?string $ipamId = null,
        public readonly ?string $ipamResourceDiscoveryId = null,
        public readonly ?bool $dryRun = null,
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
        $s = Schemas::associateIpamResourceDiscoveryRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPAM_ID = $m[0];
        self::$SCHEMA_IPAM_RESOURCE_DISCOVERY_ID = $m[1];
        self::$SCHEMA_DRY_RUN = $m[2];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[3];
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
        if (isset($this->ipamId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_ID, $this->ipamId, 0);
        }
        if (isset($this->ipamResourceDiscoveryId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_RESOURCE_DISCOVERY_ID, $this->ipamResourceDiscoveryId, 1);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 2);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 3);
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
            0 => $this->ipamId,
            1 => $this->ipamResourceDiscoveryId,
            2 => $this->dryRun,
            3 => $this->tagSpecifications,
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
            $this->ipamId,
            $this->ipamResourceDiscoveryId,
            $this->dryRun,
            $this->tagSpecifications,
            $this->clientToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
