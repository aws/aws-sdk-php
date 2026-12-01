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
 * Information about an AMI that is currently in the Recycle Bin.
 */
final class ImageRecycleBinInfo implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ImageRecycleBinInfo';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IMAGE_ID;
    private static Schema $SCHEMA_NAME;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_RECYCLE_BIN_ENTER_TIME;
    private static Schema $SCHEMA_RECYCLE_BIN_EXIT_TIME;

    /**
     * @param ?string $imageId The ID of the AMI.
     * @param ?string $name The name of the AMI.
     * @param ?string $description The description of the AMI.
     * @param ?float $recycleBinEnterTime The date and time when the AMI entered the Recycle Bin.
     * @param ?float $recycleBinExitTime The date and time when the AMI is to be permanently deleted from the Recycle Bin.
     */
    public function __construct(
        public readonly ?string $imageId = null,
        public readonly ?string $name = null,
        public readonly ?string $description = null,
        public readonly ?float $recycleBinEnterTime = null,
        public readonly ?float $recycleBinExitTime = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::imageRecycleBinInfo();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IMAGE_ID = $m[0];
        self::$SCHEMA_NAME = $m[1];
        self::$SCHEMA_DESCRIPTION = $m[2];
        self::$SCHEMA_RECYCLE_BIN_ENTER_TIME = $m[3];
        self::$SCHEMA_RECYCLE_BIN_EXIT_TIME = $m[4];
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
        if (isset($this->imageId)) {
            $serializer->serializeString(self::$SCHEMA_IMAGE_ID, $this->imageId, 0);
        }
        if (isset($this->name)) {
            $serializer->serializeString(self::$SCHEMA_NAME, $this->name, 1);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 2);
        }
        if (isset($this->recycleBinEnterTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_RECYCLE_BIN_ENTER_TIME, $this->recycleBinEnterTime, 3);
        }
        if (isset($this->recycleBinExitTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_RECYCLE_BIN_EXIT_TIME, $this->recycleBinExitTime, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->imageId,
            1 => $this->name,
            2 => $this->description,
            3 => $this->recycleBinEnterTime,
            4 => $this->recycleBinExitTime,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->imageId,
            $this->name,
            $this->description,
            $this->recycleBinEnterTime,
            $this->recycleBinExitTime
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
