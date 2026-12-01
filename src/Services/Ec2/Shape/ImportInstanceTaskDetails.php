<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * Describes an import instance task.
 */
final class ImportInstanceTaskDetails implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ImportInstanceTaskDetails';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_PLATFORM;
    private static Schema $SCHEMA_VOLUMES;

    public readonly ?PlatformValues $platform;

    /**
     * @param ?string $description A description of the task.
     * @param ?string $instanceId The ID of the instance.
     * @param ?PlatformValues $platform The instance operating system.
     * @param list<\Aws\Services\Ec2\Shape\ImportInstanceVolumeDetailItem>|null $volumes
     */
    public function __construct(
        public readonly ?string $description = null,
        public readonly ?string $instanceId = null,
        PlatformValues|string|null $platform = null,
        public readonly ?array $volumes = null
    ) {
        $this->platform = $platform === null || $platform instanceof PlatformValues ? $platform : PlatformValues::fromValue($platform);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::importInstanceTaskDetails();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DESCRIPTION = $m[0];
        self::$SCHEMA_INSTANCE_ID = $m[1];
        self::$SCHEMA_PLATFORM = $m[2];
        self::$SCHEMA_VOLUMES = $m[3];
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
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 0);
        }
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 1);
        }
        if (isset($this->platform)) {
            $serializer->serializeString(self::$SCHEMA_PLATFORM, $this->platform->value, 2);
        }
        if (isset($this->volumes)) {
            $serializer->serializeList(self::$SCHEMA_VOLUMES, $this->volumes, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->description,
            1 => $this->instanceId,
            2 => $this->platform,
            3 => $this->volumes,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->description,
            $this->instanceId,
            $this->platform,
            $this->volumes
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
