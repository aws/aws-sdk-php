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
 * If your IPAM is integrated with Amazon Web Services Organizations and you add an organizational unit (OU) exclusion,
 * IPAM will not manage the IP addresses in accounts in that OU exclusion.
 */
final class IpamOrganizationalUnitExclusion implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#IpamOrganizationalUnitExclusion';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ORGANIZATIONS_ENTITY_PATH;

    /**
     * @param ?string $organizationsEntityPath An Amazon Web Services Organizations entity path. For more information on the
     *        entity path, see Understand the Amazon Web Services Organizations entity path in the Amazon Web Services
     * Identity and
     *        Access Management User Guide.
     */
    public function __construct(
        public readonly ?string $organizationsEntityPath = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ipamOrganizationalUnitExclusion();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ORGANIZATIONS_ENTITY_PATH = $m[0];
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
        if (isset($this->organizationsEntityPath)) {
            $serializer->serializeString(self::$SCHEMA_ORGANIZATIONS_ENTITY_PATH, $this->organizationsEntityPath, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->organizationsEntityPath,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->organizationsEntityPath
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
