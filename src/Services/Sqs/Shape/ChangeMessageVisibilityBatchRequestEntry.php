<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sqs\Shape;

use Aws\Services\Sqs\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Encloses a receipt handle and an entry ID for each message in ChangeMessageVisibilityBatch.
 */
final class ChangeMessageVisibilityBatchRequestEntry implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sqs#ChangeMessageVisibilityBatchRequestEntry';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ID;
    private static Schema $SCHEMA_RECEIPT_HANDLE;
    private static Schema $SCHEMA_VISIBILITY_TIMEOUT;

    /**
     * @param ?string $id An identifier for this particular receipt handle used to communicate the result. The Ids of a
     *        batch request need to be unique within a request. This identifier can have up to 80 characters. The following
     *        characters are accepted: alphanumeric characters, hyphens(-), and underscores (_).
     * @param ?string $receiptHandle A receipt handle.
     * @param ?int $visibilityTimeout The new value (in seconds) for the message's visibility timeout.
     */
    public function __construct(
        public readonly ?string $id = null,
        public readonly ?string $receiptHandle = null,
        public readonly ?int $visibilityTimeout = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::changeMessageVisibilityBatchRequestEntry();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ID = $m[0];
        self::$SCHEMA_RECEIPT_HANDLE = $m[1];
        self::$SCHEMA_VISIBILITY_TIMEOUT = $m[2];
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
        if (isset($this->receiptHandle)) {
            $serializer->serializeString(self::$SCHEMA_RECEIPT_HANDLE, $this->receiptHandle, 1);
        }
        if (isset($this->visibilityTimeout)) {
            $serializer->serializeInteger(self::$SCHEMA_VISIBILITY_TIMEOUT, $this->visibilityTimeout, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->id,
            1 => $this->receiptHandle,
            2 => $this->visibilityTimeout,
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
            $this->receiptHandle,
            $this->visibilityTimeout
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
