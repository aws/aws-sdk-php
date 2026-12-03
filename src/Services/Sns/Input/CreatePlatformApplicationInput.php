<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sns\Input;

use Aws\Services\Sns\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Input for CreatePlatformApplication action.
 */
final class CreatePlatformApplicationInput implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sns#CreatePlatformApplicationInput';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NAME;
    private static Schema $SCHEMA_PLATFORM;
    private static Schema $SCHEMA_ATTRIBUTES;

    /**
     * @param ?string $name Application names must be made up of only uppercase and lowercase ASCII letters, numbers,
     *        underscores, hyphens, and periods, and must be between 1 and 256 characters long.
     * @param ?string $platform The following platforms are supported: ADM (Amazon Device Messaging), APNS (Apple Push
     *        Notification Service), APNS_SANDBOX, and GCM (Firebase Cloud Messaging).
     * @param array<string, string>|null $attributes
     */
    public function __construct(
        public readonly ?string $name = null,
        public readonly ?string $platform = null,
        public readonly ?array $attributes = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createPlatformApplicationInput();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NAME = $m[0];
        self::$SCHEMA_PLATFORM = $m[1];
        self::$SCHEMA_ATTRIBUTES = $m[2];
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
        if (isset($this->name)) {
            $serializer->serializeString(self::$SCHEMA_NAME, $this->name, 0);
        }
        if (isset($this->platform)) {
            $serializer->serializeString(self::$SCHEMA_PLATFORM, $this->platform, 1);
        }
        if (isset($this->attributes)) {
            $serializer->serializeMap(self::$SCHEMA_ATTRIBUTES, $this->attributes, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->name,
            1 => $this->platform,
            2 => $this->attributes,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->name,
            $this->platform,
            $this->attributes
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
