<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Specific configuration settings for a self-managed Apache Kafka event source.
 */
final class SelfManagedKafkaEventSourceConfig implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#SelfManagedKafkaEventSourceConfig';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CONSUMER_GROUP_ID;
    private static Schema $SCHEMA_SCHEMA_REGISTRY_CONFIG;
    private static Schema $SCHEMA_CONSUMPTION_MODE;

    public readonly ?KafkaEventSourceMappingConsumptionMode $consumptionMode;

    /**
     * @param ?string $consumerGroupId The identifier for the Kafka consumer group to join. The consumer group ID must be
     *        unique among all your Kafka event sources. After creating a Kafka event source mapping with the consumer group
     * ID
     *        specified, you cannot update this value. For more information, see Customizable consumer group ID.
     * @param ?KafkaSchemaRegistryConfig $schemaRegistryConfig Specific configuration settings for a Kafka schema registry.
     * @param ?KafkaEventSourceMappingConsumptionMode $consumptionMode The mode that Lambda uses to consume records from
     *        your self-managed Apache Kafka topic. Valid values are the following: Stream (default) – Lambda consumes
     * records
     *        using a Kafka consumer group and preserves the order of records within each partition. Queue – Lambda
     * consumes
     *        records using a Kafka share group. Multiple consumers can process records from the same partition
     * concurrently, so
     *        Lambda doesn't preserve per-partition order. To use Queue mode, your cluster must run Apache Kafka version 4.2
     * or
     *        later with share groups enabled. If you omit this parameter, Lambda uses Stream. You cannot change
     * ConsumptionMode
     *        after you create the event source mapping. To use a different consumption mode, create a new event source
     * mapping.
     *        When ConsumptionMode is Queue, the StartingPosition, StartingPositionTimestamp, and
     * MaximumBatchingWindowInSeconds
     *        parameters are not supported.
     */
    public function __construct(
        public readonly ?string $consumerGroupId = null,
        public readonly ?KafkaSchemaRegistryConfig $schemaRegistryConfig = null,
        KafkaEventSourceMappingConsumptionMode|string|null $consumptionMode = null
    ) {
        $this->consumptionMode = $consumptionMode === null || $consumptionMode instanceof KafkaEventSourceMappingConsumptionMode ? $consumptionMode : KafkaEventSourceMappingConsumptionMode::fromValue($consumptionMode);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::selfManagedKafkaEventSourceConfig();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CONSUMER_GROUP_ID = $m[0];
        self::$SCHEMA_SCHEMA_REGISTRY_CONFIG = $m[1];
        self::$SCHEMA_CONSUMPTION_MODE = $m[2];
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
        if (isset($this->consumerGroupId)) {
            $serializer->serializeString(self::$SCHEMA_CONSUMER_GROUP_ID, $this->consumerGroupId, 0);
        }
        if (isset($this->schemaRegistryConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_SCHEMA_REGISTRY_CONFIG, $this->schemaRegistryConfig, 1);
        }
        if (isset($this->consumptionMode)) {
            $serializer->serializeString(self::$SCHEMA_CONSUMPTION_MODE, $this->consumptionMode->value, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->consumerGroupId,
            1 => $this->schemaRegistryConfig,
            2 => $this->consumptionMode,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->consumerGroupId,
            $this->schemaRegistryConfig,
            $this->consumptionMode
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
