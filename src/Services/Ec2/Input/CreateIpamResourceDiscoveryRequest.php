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

final class CreateIpamResourceDiscoveryRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateIpamResourceDiscoveryRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_OPERATING_REGIONS;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_CLIENT_TOKEN;

    /**
     * @param ?bool $dryRun A check for whether you have the required permissions for the action without actually making the
     *        request and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $description A description for the IPAM resource discovery.
     * @param list<\Aws\Services\Ec2\Shape\AddIpamOperatingRegion>|null $operatingRegions
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?string $clientToken A client token for the IPAM resource discovery.
     */
    public function __construct(
        public readonly ?bool $dryRun = null,
        public readonly ?string $description = null,
        public readonly ?array $operatingRegions = null,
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
        $s = Schemas::createIpamResourceDiscoveryRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DRY_RUN = $m[0];
        self::$SCHEMA_DESCRIPTION = $m[1];
        self::$SCHEMA_OPERATING_REGIONS = $m[2];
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
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 0);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 1);
        }
        if (isset($this->operatingRegions)) {
            $serializer->serializeList(self::$SCHEMA_OPERATING_REGIONS, $this->operatingRegions, 2);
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
            0 => $this->dryRun,
            1 => $this->description,
            2 => $this->operatingRegions,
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
            $this->dryRun,
            $this->description,
            $this->operatingRegions,
            $this->tagSpecifications,
            $this->clientToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
