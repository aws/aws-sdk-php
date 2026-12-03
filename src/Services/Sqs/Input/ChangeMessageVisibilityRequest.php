<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sqs\Input;

use Aws\Services\Sqs\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ChangeMessageVisibilityRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sqs#ChangeMessageVisibilityRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_QUEUE_URL;
    private static Schema $SCHEMA_RECEIPT_HANDLE;
    private static Schema $SCHEMA_VISIBILITY_TIMEOUT;

    /**
     * @param ?string $queueUrl The URL of the Amazon SQS queue whose message's visibility is changed. Queue URLs and names
     *        are case-sensitive.
     * @param ?string $receiptHandle The receipt handle associated with the message, whose visibility timeout is changed.
     *        This parameter is returned by the ReceiveMessage action.
     * @param ?int $visibilityTimeout The new value for the message's visibility timeout (in seconds). Values range: 0 to
     *        43200. Maximum: 12 hours.
     */
    public function __construct(
        public readonly ?string $queueUrl = null,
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
        $s = Schemas::changeMessageVisibilityRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_QUEUE_URL = $m[0];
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
        if (isset($this->queueUrl)) {
            $serializer->serializeString(self::$SCHEMA_QUEUE_URL, $this->queueUrl, 0);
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
            0 => $this->queueUrl,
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
            $this->queueUrl,
            $this->receiptHandle,
            $this->visibilityTimeout
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
