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
 * The Amazon Web Services Organizations target for an IPAM policy.
 */
final class IpamPolicyOrganizationTarget implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#IpamPolicyOrganizationTarget';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ORGANIZATION_TARGET_ID;

    /**
     * @param ?string $organizationTargetId The ID of the Amazon Web Services Organizations target. A target can be an
     *        individual Amazon Web Services account or an entity within an Amazon Web Services Organization to which an
     * IPAM
     *        policy can be applied.
     */
    public function __construct(
        public readonly ?string $organizationTargetId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ipamPolicyOrganizationTarget();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ORGANIZATION_TARGET_ID = $m[0];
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
        if (isset($this->organizationTargetId)) {
            $serializer->serializeString(self::$SCHEMA_ORGANIZATION_TARGET_ID, $this->organizationTargetId, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->organizationTargetId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->organizationTargetId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
