<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sns\Shape;

use Aws\Services\Sns\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Encloses data related to a successful message in a batch request for topic.
 */
final class PublishBatchResultEntry implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sns#PublishBatchResultEntry';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ID;
    private static Schema $SCHEMA_MESSAGE_ID;
    private static Schema $SCHEMA_SEQUENCE_NUMBER;

    /**
     * @param ?string $id The Id of an entry in a batch request.
     * @param ?string $messageId An identifier for the message.
     * @param ?string $sequenceNumber This parameter applies only to FIFO (first-in-first-out) topics. The large,
     *        non-consecutive number that Amazon SNS assigns to each message. The length of SequenceNumber is 128 bits.
     *        SequenceNumber continues to increase for a particular MessageGroupId.
     */
    public function __construct(
        public readonly ?string $id = null,
        public readonly ?string $messageId = null,
        public readonly ?string $sequenceNumber = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::publishBatchResultEntry();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ID = $m[0];
        self::$SCHEMA_MESSAGE_ID = $m[1];
        self::$SCHEMA_SEQUENCE_NUMBER = $m[2];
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
        if (isset($this->id)) {
            $serializer->serializeString(self::$SCHEMA_ID, $this->id, 0);
        }
        if (isset($this->messageId)) {
            $serializer->serializeString(self::$SCHEMA_MESSAGE_ID, $this->messageId, 1);
        }
        if (isset($this->sequenceNumber)) {
            $serializer->serializeString(self::$SCHEMA_SEQUENCE_NUMBER, $this->sequenceNumber, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->id,
            1 => $this->messageId,
            2 => $this->sequenceNumber,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->id,
            $this->messageId,
            $this->sequenceNumber
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
