<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Input;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class RemoveRoleFromInstanceProfileRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#RemoveRoleFromInstanceProfileRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_PROFILE_NAME;
    private static Schema $SCHEMA_ROLE_NAME;

    /**
     * @param ?string $instanceProfileName The name of the instance profile to update. This parameter allows (through its
     *        regex pattern) a string of characters consisting of upper and lowercase alphanumeric characters with no
     * spaces. You
     *        can also include any of the following characters: _+=,.@-
     * @param ?string $roleName The name of the role to remove. This parameter allows (through its regex pattern) a string
     *        of characters consisting of upper and lowercase alphanumeric characters with no spaces. You can also include
     * any of
     *        the following characters: _+=,.@-
     */
    public function __construct(
        public readonly ?string $instanceProfileName = null,
        public readonly ?string $roleName = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::removeRoleFromInstanceProfileRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_PROFILE_NAME = $m[0];
        self::$SCHEMA_ROLE_NAME = $m[1];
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
        if (isset($this->instanceProfileName)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_PROFILE_NAME, $this->instanceProfileName, 0);
        }
        if (isset($this->roleName)) {
            $serializer->serializeString(self::$SCHEMA_ROLE_NAME, $this->roleName, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceProfileName,
            1 => $this->roleName,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instanceProfileName,
            $this->roleName
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
