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

final class CreateVirtualMFADeviceRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#CreateVirtualMFADeviceRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VIRTUAL_MFA_DEVICE_NAME;
    private static Schema $SCHEMA_PATH;
    private static Schema $SCHEMA_TAGS;

    /**
     * @param ?string $virtualMFADeviceName The name of the virtual MFA device, which must be unique. Use with path to
     *        uniquely identify a virtual MFA device. This parameter allows (through its regex pattern) a string of
     * characters
     *        consisting of upper and lowercase alphanumeric characters with no spaces. You can also include any of the
     * following
     *        characters: _+=,.@-
     * @param ?string $path The path for the virtual MFA device. For more information about paths, see IAM identifiers in
     *        the IAM User Guide. This parameter is optional. If it is not included, it defaults to a slash (/). This
     * parameter
     *        allows (through its regex pattern) a string of characters consisting of either a forward slash (/) by itself
     * or a
     *        string that must begin and end with forward slashes. In addition, it can contain any ASCII character from the
     * !
     *        (\u0021) through the DEL character (\u007F), including most punctuation characters, digits, and upper and
     * lowercased
     *        letters.
     * @param list<\Aws\Services\Iam\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $virtualMFADeviceName = null,
        public readonly ?string $path = null,
        public readonly ?array $tags = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createVirtualMFADeviceRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VIRTUAL_MFA_DEVICE_NAME = $m[0];
        self::$SCHEMA_PATH = $m[1];
        self::$SCHEMA_TAGS = $m[2];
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
        if (isset($this->virtualMFADeviceName)) {
            $serializer->serializeString(self::$SCHEMA_VIRTUAL_MFA_DEVICE_NAME, $this->virtualMFADeviceName, 0);
        }
        if (isset($this->path)) {
            $serializer->serializeString(self::$SCHEMA_PATH, $this->path, 1);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->virtualMFADeviceName,
            1 => $this->path,
            2 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->virtualMFADeviceName,
            $this->path,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
