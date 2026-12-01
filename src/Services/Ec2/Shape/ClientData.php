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
 * Describes the client-specific data.
 */
final class ClientData implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ClientData';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_COMMENT;
    private static Schema $SCHEMA_UPLOAD_END;
    private static Schema $SCHEMA_UPLOAD_SIZE;
    private static Schema $SCHEMA_UPLOAD_START;

    /**
     * @param ?string $comment A user-defined comment about the disk upload.
     * @param ?float $uploadEnd The time that the disk upload ends.
     * @param ?float $uploadSize The size of the uploaded disk image, in GiB.
     * @param ?float $uploadStart The time that the disk upload starts.
     */
    public function __construct(
        public readonly ?string $comment = null,
        public readonly ?float $uploadEnd = null,
        public readonly ?float $uploadSize = null,
        public readonly ?float $uploadStart = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::clientData();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_COMMENT = $m[0];
        self::$SCHEMA_UPLOAD_END = $m[1];
        self::$SCHEMA_UPLOAD_SIZE = $m[2];
        self::$SCHEMA_UPLOAD_START = $m[3];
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
        if (isset($this->comment)) {
            $serializer->serializeString(self::$SCHEMA_COMMENT, $this->comment, 0);
        }
        if (isset($this->uploadEnd)) {
            $serializer->serializeTimestamp(self::$SCHEMA_UPLOAD_END, $this->uploadEnd, 1);
        }
        if (isset($this->uploadSize)) {
            $serializer->serializeFloat(self::$SCHEMA_UPLOAD_SIZE, $this->uploadSize, 2);
        }
        if (isset($this->uploadStart)) {
            $serializer->serializeTimestamp(self::$SCHEMA_UPLOAD_START, $this->uploadStart, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->comment,
            1 => $this->uploadEnd,
            2 => $this->uploadSize,
            3 => $this->uploadStart,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->comment,
            $this->uploadEnd,
            $this->uploadSize,
            $this->uploadStart
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
