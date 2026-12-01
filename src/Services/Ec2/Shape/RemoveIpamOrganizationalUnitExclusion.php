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
 * Remove an Organizational Unit (OU) exclusion to your IPAM. If your IPAM is integrated with Amazon Web Services
 * Organizations and you add an organizational unit (OU) exclusion, IPAM will not manage the IP addresses in accounts in
 * that OU exclusion. There is a limit on the number of exclusions you can create. For more information, see Quotas for
 * your IPAM in the Amazon VPC IPAM User Guide.
 */
final class RemoveIpamOrganizationalUnitExclusion implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#RemoveIpamOrganizationalUnitExclusion';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ORGANIZATIONS_ENTITY_PATH;

    /**
     * @param ?string $organizationsEntityPath An Amazon Web Services Organizations entity path. Build the path for the
     *        OU(s) using Amazon Web Services Organizations IDs separated by a /. Include all child OUs by ending the path
     * with /*.
     *        Example 1 Path to a child OU: o-a1b2c3d4e5/r-f6g7h8i9j0example/ou-ghi0-awsccccc/ou-jkl0-awsddddd/ In this
     * example,
     *        o-a1b2c3d4e5 is the organization ID, r-f6g7h8i9j0example is the root ID , ou-ghi0-awsccccc is an OU ID, and
     *        ou-jkl0-awsddddd is a child OU ID. IPAM will not manage the IP addresses in accounts in the child OU. Example
     * 2 Path
     *        where all child OUs will be part of the exclusion: o-a1b2c3d4e5/r-f6g7h8i9j0example/ou-ghi0-awsccccc/* In this
     *        example, IPAM will not manage the IP addresses in accounts in the OU (ou-ghi0-awsccccc) or in accounts in any
     * OUs
     *        that are children of the OU. For more information on how to construct an entity path, see Understand the
     * Amazon Web
     *        Services Organizations entity path in the Amazon Web Services Identity and Access Management User Guide.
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
        $s = Schemas::removeIpamOrganizationalUnitExclusion();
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
