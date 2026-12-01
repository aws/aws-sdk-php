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
 * The set of DHCP options.
 */
final class DhcpOptions implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DhcpOptions';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_DHCP_OPTIONS_ID;
    private static Schema $SCHEMA_DHCP_CONFIGURATIONS;

    /**
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the DHCP options set.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?string $dhcpOptionsId The ID of the set of DHCP options.
     * @param list<\Aws\Services\Ec2\Shape\DhcpConfiguration>|null $dhcpConfigurations
     */
    public function __construct(
        public readonly ?string $ownerId = null,
        public readonly ?array $tags = null,
        public readonly ?string $dhcpOptionsId = null,
        public readonly ?array $dhcpConfigurations = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::dhcpOptions();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_OWNER_ID = $m[0];
        self::$SCHEMA_TAGS = $m[1];
        self::$SCHEMA_DHCP_OPTIONS_ID = $m[2];
        self::$SCHEMA_DHCP_CONFIGURATIONS = $m[3];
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
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 1);
        }
        if (isset($this->dhcpOptionsId)) {
            $serializer->serializeString(self::$SCHEMA_DHCP_OPTIONS_ID, $this->dhcpOptionsId, 2);
        }
        if (isset($this->dhcpConfigurations)) {
            $serializer->serializeList(self::$SCHEMA_DHCP_CONFIGURATIONS, $this->dhcpConfigurations, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ownerId,
            1 => $this->tags,
            2 => $this->dhcpOptionsId,
            3 => $this->dhcpConfigurations,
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
            $this->tags,
            $this->dhcpOptionsId,
            $this->dhcpConfigurations
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
