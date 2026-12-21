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
 * The organization path of the account that owns an AMI, as it was when the AMI was created.
 */
final class OwnerOrganizationPath implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#OwnerOrganizationPath';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PATH;

    /**
     * @param ?string $path The organization path, in the format of the aws:PrincipalOrgPaths condition key. The path starts
     *        with the organization ID and the root ID, followed by the organizational units (OUs) from the root down to the
     *        account's parent, for example o-123/r-xxx/ou-def/ou-abc/.
     */
    public function __construct(
        public readonly ?string $path = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ownerOrganizationPath();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PATH = $m[0];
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
        if (isset($this->path)) {
            $serializer->serializeString(self::$SCHEMA_PATH, $this->path, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->path,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->path
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
