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
 * Amazon Elastic Graphics reached end of life on January 8, 2024. Describes an Elastic Graphics accelerator.
 */
final class ElasticGpus implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ElasticGpus';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ELASTIC_GPU_ID;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_ELASTIC_GPU_TYPE;
    private static Schema $SCHEMA_ELASTIC_GPU_HEALTH;
    private static Schema $SCHEMA_ELASTIC_GPU_STATE;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_TAGS;

    public readonly ?ElasticGpuState $elasticGpuState;

    /**
     * @param ?string $elasticGpuId The ID of the Elastic Graphics accelerator.
     * @param ?string $availabilityZone The Availability Zone in the which the Elastic Graphics accelerator resides.
     * @param ?string $elasticGpuType The type of Elastic Graphics accelerator.
     * @param ?ElasticGpuHealth $elasticGpuHealth The status of the Elastic Graphics accelerator.
     * @param ?ElasticGpuState $elasticGpuState The state of the Elastic Graphics accelerator.
     * @param ?string $instanceId The ID of the instance to which the Elastic Graphics accelerator is attached.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $elasticGpuId = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?string $elasticGpuType = null,
        public readonly ?ElasticGpuHealth $elasticGpuHealth = null,
        ElasticGpuState|string|null $elasticGpuState = null,
        public readonly ?string $instanceId = null,
        public readonly ?array $tags = null
    ) {
        $this->elasticGpuState = $elasticGpuState === null || $elasticGpuState instanceof ElasticGpuState ? $elasticGpuState : ElasticGpuState::fromValue($elasticGpuState);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::elasticGpus();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ELASTIC_GPU_ID = $m[0];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[1];
        self::$SCHEMA_ELASTIC_GPU_TYPE = $m[2];
        self::$SCHEMA_ELASTIC_GPU_HEALTH = $m[3];
        self::$SCHEMA_ELASTIC_GPU_STATE = $m[4];
        self::$SCHEMA_INSTANCE_ID = $m[5];
        self::$SCHEMA_TAGS = $m[6];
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
        if (isset($this->elasticGpuId)) {
            $serializer->serializeString(self::$SCHEMA_ELASTIC_GPU_ID, $this->elasticGpuId, 0);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 1);
        }
        if (isset($this->elasticGpuType)) {
            $serializer->serializeString(self::$SCHEMA_ELASTIC_GPU_TYPE, $this->elasticGpuType, 2);
        }
        if (isset($this->elasticGpuHealth)) {
            $serializer->serializeStruct(self::$SCHEMA_ELASTIC_GPU_HEALTH, $this->elasticGpuHealth, 3);
        }
        if (isset($this->elasticGpuState)) {
            $serializer->serializeString(self::$SCHEMA_ELASTIC_GPU_STATE, $this->elasticGpuState->value, 4);
        }
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 5);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->elasticGpuId,
            1 => $this->availabilityZone,
            2 => $this->elasticGpuType,
            3 => $this->elasticGpuHealth,
            4 => $this->elasticGpuState,
            5 => $this->instanceId,
            6 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->elasticGpuId,
            $this->availabilityZone,
            $this->elasticGpuType,
            $this->elasticGpuHealth,
            $this->elasticGpuState,
            $this->instanceId,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
