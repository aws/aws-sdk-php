<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sqs\Shape;

use Aws\Services\Sqs\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\EnumInterface;

final class MessageSystemAttributeName implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sqs#MessageSystemAttributeName';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function all(): self
    {
        return self::$known['All'] ??= new self('All');
    }

    public static function senderId(): self
    {
        return self::$known['SenderId'] ??= new self('SenderId');
    }

    public static function sentTimestamp(): self
    {
        return self::$known['SentTimestamp'] ??= new self('SentTimestamp');
    }

    public static function approximateReceiveCount(): self
    {
        return self::$known['ApproximateReceiveCount'] ??= new self('ApproximateReceiveCount');
    }

    public static function approximateFirstReceiveTimestamp(): self
    {
        return self::$known['ApproximateFirstReceiveTimestamp'] ??= new self('ApproximateFirstReceiveTimestamp');
    }

    public static function sequenceNumber(): self
    {
        return self::$known['SequenceNumber'] ??= new self('SequenceNumber');
    }

    public static function messageDeduplicationId(): self
    {
        return self::$known['MessageDeduplicationId'] ??= new self('MessageDeduplicationId');
    }

    public static function messageGroupId(): self
    {
        return self::$known['MessageGroupId'] ??= new self('MessageGroupId');
    }

    public static function aWSTraceHeader(): self
    {
        return self::$known['AWSTraceHeader'] ??= new self('AWSTraceHeader');
    }

    public static function deadLetterQueueSourceArn(): self
    {
        return self::$known['DeadLetterQueueSourceArn'] ??= new self('DeadLetterQueueSourceArn');
    }

    /**
     * Create an instance from a string value.
     *
     * Known values are cached as singletons.
     * Unknown values create a fresh instance
     * for forward-compatibility with newer service versions.
     *
     * @param string $value
     * @return self
     */
    public static function fromValue(string $value): self
    {
        return match ($value) {
            'All' => self::$known['All'] ??= new self('All'),
            'SenderId' => self::$known['SenderId'] ??= new self('SenderId'),
            'SentTimestamp' => self::$known['SentTimestamp'] ??= new self('SentTimestamp'),
            'ApproximateReceiveCount' => self::$known['ApproximateReceiveCount'] ??= new self('ApproximateReceiveCount'),
            'ApproximateFirstReceiveTimestamp' => self::$known['ApproximateFirstReceiveTimestamp'] ??= new self('ApproximateFirstReceiveTimestamp'),
            'SequenceNumber' => self::$known['SequenceNumber'] ??= new self('SequenceNumber'),
            'MessageDeduplicationId' => self::$known['MessageDeduplicationId'] ??= new self('MessageDeduplicationId'),
            'MessageGroupId' => self::$known['MessageGroupId'] ??= new self('MessageGroupId'),
            'AWSTraceHeader' => self::$known['AWSTraceHeader'] ??= new self('AWSTraceHeader'),
            'DeadLetterQueueSourceArn' => self::$known['DeadLetterQueueSourceArn'] ??= new self('DeadLetterQueueSourceArn'),
            default => new self($value),
        };
    }

    /**
     * Returns all known enum values.
     *
     * @return list<self>
     */
    public static function cases(): array
    {
        return [self::all(), self::senderId(), self::sentTimestamp(), self::approximateReceiveCount(), self::approximateFirstReceiveTimestamp(), self::sequenceNumber(), self::messageDeduplicationId(), self::messageGroupId(), self::aWSTraceHeader(), self::deadLetterQueueSourceArn()];
    }

    public function getValue(): string
    {
        return $this->value;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        return Schemas::messageSystemAttributeName();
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
        $serializer->serializeString(self::schema(), $this->value, $idx);
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
