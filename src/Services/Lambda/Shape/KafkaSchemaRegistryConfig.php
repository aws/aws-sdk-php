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
 * Specific configuration settings for a Kafka schema registry.
 */
final class KafkaSchemaRegistryConfig implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#KafkaSchemaRegistryConfig';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SCHEMA_REGISTRY_URI;
    private static Schema $SCHEMA_EVENT_RECORD_FORMAT;
    private static Schema $SCHEMA_ACCESS_CONFIGS;
    private static Schema $SCHEMA_SCHEMA_VALIDATION_CONFIGS;

    public readonly ?SchemaRegistryEventRecordFormat $eventRecordFormat;

    /**
     * @param ?string $schemaRegistryURI The URI for your schema registry. The correct URI format depends on the type of
     *        schema registry you're using. For Glue schema registries, use the ARN of the registry. For Confluent schema
     *        registries, use the URL of the registry.
     * @param ?SchemaRegistryEventRecordFormat $eventRecordFormat The record format that Lambda delivers to your function
     *        after schema validation. Choose JSON to have Lambda deliver the record to your function as a standard JSON
     * object.
     *        Choose SOURCE to have Lambda deliver the record to your function in its original source format. Lambda removes
     * all
     *        schema metadata, such as the schema ID, before sending the record to your function.
     * @param list<\Aws\Services\Lambda\Shape\KafkaSchemaRegistryAccessConfig>|null $accessConfigs
     * @param list<\Aws\Services\Lambda\Shape\KafkaSchemaValidationConfig>|null $schemaValidationConfigs
     */
    public function __construct(
        public readonly ?string $schemaRegistryURI = null,
        SchemaRegistryEventRecordFormat|string|null $eventRecordFormat = null,
        public readonly ?array $accessConfigs = null,
        public readonly ?array $schemaValidationConfigs = null
    ) {
        $this->eventRecordFormat = $eventRecordFormat === null || $eventRecordFormat instanceof SchemaRegistryEventRecordFormat ? $eventRecordFormat : SchemaRegistryEventRecordFormat::fromValue($eventRecordFormat);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::kafkaSchemaRegistryConfig();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SCHEMA_REGISTRY_URI = $m[0];
        self::$SCHEMA_EVENT_RECORD_FORMAT = $m[1];
        self::$SCHEMA_ACCESS_CONFIGS = $m[2];
        self::$SCHEMA_SCHEMA_VALIDATION_CONFIGS = $m[3];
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
        if (isset($this->schemaRegistryURI)) {
            $serializer->serializeString(self::$SCHEMA_SCHEMA_REGISTRY_URI, $this->schemaRegistryURI, 0);
        }
        if (isset($this->eventRecordFormat)) {
            $serializer->serializeString(self::$SCHEMA_EVENT_RECORD_FORMAT, $this->eventRecordFormat->value, 1);
        }
        if (isset($this->accessConfigs)) {
            $serializer->serializeList(self::$SCHEMA_ACCESS_CONFIGS, $this->accessConfigs, 2);
        }
        if (isset($this->schemaValidationConfigs)) {
            $serializer->serializeList(self::$SCHEMA_SCHEMA_VALIDATION_CONFIGS, $this->schemaValidationConfigs, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->schemaRegistryURI,
            1 => $this->eventRecordFormat,
            2 => $this->accessConfigs,
            3 => $this->schemaValidationConfigs,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->schemaRegistryURI,
            $this->eventRecordFormat,
            $this->accessConfigs,
            $this->schemaValidationConfigs
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
