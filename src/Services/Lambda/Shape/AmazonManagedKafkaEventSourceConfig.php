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
 * Specific configuration settings for an Amazon Managed Streaming for Apache Kafka (Amazon MSK) event source.
 */
final class AmazonManagedKafkaEventSourceConfig implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#AmazonManagedKafkaEventSourceConfig';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CONSUMER_GROUP_ID;
    private static Schema $SCHEMA_SCHEMA_REGISTRY_CONFIG;

    /**
     * @param ?string $consumerGroupId The identifier for the Kafka consumer group to join. The consumer group ID must be
     *        unique among all your Kafka event sources. After creating a Kafka event source mapping with the consumer group
     * ID
     *        specified, you cannot update this value. For more information, see Customizable consumer group ID.
     * @param ?KafkaSchemaRegistryConfig $schemaRegistryConfig Specific configuration settings for a Kafka schema registry.
     */
    public function __construct(
        public readonly ?string $consumerGroupId = null,
        public readonly ?KafkaSchemaRegistryConfig $schemaRegistryConfig = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::amazonManagedKafkaEventSourceConfig();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CONSUMER_GROUP_ID = $m[0];
        self::$SCHEMA_SCHEMA_REGISTRY_CONFIG = $m[1];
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
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->consumerGroupId,
            1 => $this->schemaRegistryConfig,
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
            $this->schemaRegistryConfig
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
