<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Input;

use Aws\Services\Iam\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

final class ChangePasswordRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#ChangePasswordRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_OLD_PASSWORD;
    private static Schema $SCHEMA_NEW_PASSWORD;

    /**
     * @param ?string $oldPassword The IAM user's current password.
     * @param ?string $newPassword The new password. The new password must conform to the Amazon Web Services account's
     *        password policy, if one exists. The regex pattern that is used to validate this parameter is a string of
     * characters.
     *        That string can include almost any printable ASCII character from the space (\u0020) through the end of the
     * ASCII
     *        character range (\u00FF). You can also include the tab (\u0009), line feed (\u000A), and carriage return
     * (\u000D)
     *        characters. Any of these characters are valid in a password. However, many tools, such as the Amazon Web
     * Services
     *        Management Console, might restrict the ability to type certain characters because they have special meaning
     * within
     *        that tool.
     */
    public function __construct(
        /** @sensitive */
        public readonly ?string $oldPassword = null,
        /** @sensitive */
        public readonly ?string $newPassword = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::changePasswordRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_OLD_PASSWORD = $m[0];
        self::$SCHEMA_NEW_PASSWORD = $m[1];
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
        if (isset($this->oldPassword)) {
            $serializer->serializeString(self::$SCHEMA_OLD_PASSWORD, $this->oldPassword, 0);
        }
        if (isset($this->newPassword)) {
            $serializer->serializeString(self::$SCHEMA_NEW_PASSWORD, $this->newPassword, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->oldPassword,
            1 => $this->newPassword,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->oldPassword,
            $this->newPassword
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
