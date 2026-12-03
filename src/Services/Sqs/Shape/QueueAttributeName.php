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

final class QueueAttributeName implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sqs#QueueAttributeName';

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

    public static function policy(): self
    {
        return self::$known['Policy'] ??= new self('Policy');
    }

    public static function visibilityTimeout(): self
    {
        return self::$known['VisibilityTimeout'] ??= new self('VisibilityTimeout');
    }

    public static function maximumMessageSize(): self
    {
        return self::$known['MaximumMessageSize'] ??= new self('MaximumMessageSize');
    }

    public static function messageRetentionPeriod(): self
    {
        return self::$known['MessageRetentionPeriod'] ??= new self('MessageRetentionPeriod');
    }

    public static function approximateNumberOfMessages(): self
    {
        return self::$known['ApproximateNumberOfMessages'] ??= new self('ApproximateNumberOfMessages');
    }

    public static function approximateNumberOfMessagesNotVisible(): self
    {
        return self::$known['ApproximateNumberOfMessagesNotVisible'] ??= new self('ApproximateNumberOfMessagesNotVisible');
    }

    public static function createdTimestamp(): self
    {
        return self::$known['CreatedTimestamp'] ??= new self('CreatedTimestamp');
    }

    public static function lastModifiedTimestamp(): self
    {
        return self::$known['LastModifiedTimestamp'] ??= new self('LastModifiedTimestamp');
    }

    public static function queueArn(): self
    {
        return self::$known['QueueArn'] ??= new self('QueueArn');
    }

    public static function approximateNumberOfMessagesDelayed(): self
    {
        return self::$known['ApproximateNumberOfMessagesDelayed'] ??= new self('ApproximateNumberOfMessagesDelayed');
    }

    public static function delaySeconds(): self
    {
        return self::$known['DelaySeconds'] ??= new self('DelaySeconds');
    }

    public static function receiveMessageWaitTimeSeconds(): self
    {
        return self::$known['ReceiveMessageWaitTimeSeconds'] ??= new self('ReceiveMessageWaitTimeSeconds');
    }

    public static function redrivePolicy(): self
    {
        return self::$known['RedrivePolicy'] ??= new self('RedrivePolicy');
    }

    public static function fifoQueue(): self
    {
        return self::$known['FifoQueue'] ??= new self('FifoQueue');
    }

    public static function contentBasedDeduplication(): self
    {
        return self::$known['ContentBasedDeduplication'] ??= new self('ContentBasedDeduplication');
    }

    public static function kmsMasterKeyId(): self
    {
        return self::$known['KmsMasterKeyId'] ??= new self('KmsMasterKeyId');
    }

    public static function kmsDataKeyReusePeriodSeconds(): self
    {
        return self::$known['KmsDataKeyReusePeriodSeconds'] ??= new self('KmsDataKeyReusePeriodSeconds');
    }

    public static function deduplicationScope(): self
    {
        return self::$known['DeduplicationScope'] ??= new self('DeduplicationScope');
    }

    public static function fifoThroughputLimit(): self
    {
        return self::$known['FifoThroughputLimit'] ??= new self('FifoThroughputLimit');
    }

    public static function redriveAllowPolicy(): self
    {
        return self::$known['RedriveAllowPolicy'] ??= new self('RedriveAllowPolicy');
    }

    public static function sqsManagedSseEnabled(): self
    {
        return self::$known['SqsManagedSseEnabled'] ??= new self('SqsManagedSseEnabled');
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
            'Policy' => self::$known['Policy'] ??= new self('Policy'),
            'VisibilityTimeout' => self::$known['VisibilityTimeout'] ??= new self('VisibilityTimeout'),
            'MaximumMessageSize' => self::$known['MaximumMessageSize'] ??= new self('MaximumMessageSize'),
            'MessageRetentionPeriod' => self::$known['MessageRetentionPeriod'] ??= new self('MessageRetentionPeriod'),
            'ApproximateNumberOfMessages' => self::$known['ApproximateNumberOfMessages'] ??= new self('ApproximateNumberOfMessages'),
            'ApproximateNumberOfMessagesNotVisible' => self::$known['ApproximateNumberOfMessagesNotVisible'] ??= new self('ApproximateNumberOfMessagesNotVisible'),
            'CreatedTimestamp' => self::$known['CreatedTimestamp'] ??= new self('CreatedTimestamp'),
            'LastModifiedTimestamp' => self::$known['LastModifiedTimestamp'] ??= new self('LastModifiedTimestamp'),
            'QueueArn' => self::$known['QueueArn'] ??= new self('QueueArn'),
            'ApproximateNumberOfMessagesDelayed' => self::$known['ApproximateNumberOfMessagesDelayed'] ??= new self('ApproximateNumberOfMessagesDelayed'),
            'DelaySeconds' => self::$known['DelaySeconds'] ??= new self('DelaySeconds'),
            'ReceiveMessageWaitTimeSeconds' => self::$known['ReceiveMessageWaitTimeSeconds'] ??= new self('ReceiveMessageWaitTimeSeconds'),
            'RedrivePolicy' => self::$known['RedrivePolicy'] ??= new self('RedrivePolicy'),
            'FifoQueue' => self::$known['FifoQueue'] ??= new self('FifoQueue'),
            'ContentBasedDeduplication' => self::$known['ContentBasedDeduplication'] ??= new self('ContentBasedDeduplication'),
            'KmsMasterKeyId' => self::$known['KmsMasterKeyId'] ??= new self('KmsMasterKeyId'),
            'KmsDataKeyReusePeriodSeconds' => self::$known['KmsDataKeyReusePeriodSeconds'] ??= new self('KmsDataKeyReusePeriodSeconds'),
            'DeduplicationScope' => self::$known['DeduplicationScope'] ??= new self('DeduplicationScope'),
            'FifoThroughputLimit' => self::$known['FifoThroughputLimit'] ??= new self('FifoThroughputLimit'),
            'RedriveAllowPolicy' => self::$known['RedriveAllowPolicy'] ??= new self('RedriveAllowPolicy'),
            'SqsManagedSseEnabled' => self::$known['SqsManagedSseEnabled'] ??= new self('SqsManagedSseEnabled'),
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
        return [self::all(), self::policy(), self::visibilityTimeout(), self::maximumMessageSize(), self::messageRetentionPeriod(), self::approximateNumberOfMessages(), self::approximateNumberOfMessagesNotVisible(), self::createdTimestamp(), self::lastModifiedTimestamp(), self::queueArn(), self::approximateNumberOfMessagesDelayed(), self::delaySeconds(), self::receiveMessageWaitTimeSeconds(), self::redrivePolicy(), self::fifoQueue(), self::contentBasedDeduplication(), self::kmsMasterKeyId(), self::kmsDataKeyReusePeriodSeconds(), self::deduplicationScope(), self::fifoThroughputLimit(), self::redriveAllowPolicy(), self::sqsManagedSseEnabled()];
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
        return Schemas::queueAttributeName();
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
