<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class GetConsoleScreenshotResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#GetConsoleScreenshotResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IMAGE_DATA;
    private static Schema $SCHEMA_INSTANCE_ID;

    /**
     * @param ?string $imageData The data that comprises the image.
     * @param ?string $instanceId The ID of the instance.
     */
    public function __construct(
        public readonly ?string $imageData = null,
        public readonly ?string $instanceId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getConsoleScreenshotResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IMAGE_DATA = $m[0];
        self::$SCHEMA_INSTANCE_ID = $m[1];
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
        if (isset($this->imageData)) {
            $serializer->serializeString(self::$SCHEMA_IMAGE_DATA, $this->imageData, 0);
        }
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->imageData,
            1 => $this->instanceId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->imageData,
            $this->instanceId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
