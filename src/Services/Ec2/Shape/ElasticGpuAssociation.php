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
 * Amazon Elastic Graphics reached end of life on January 8, 2024. Describes the association between an instance and an
 * Elastic Graphics accelerator.
 */
final class ElasticGpuAssociation implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ElasticGpuAssociation';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ELASTIC_GPU_ID;
    private static Schema $SCHEMA_ELASTIC_GPU_ASSOCIATION_ID;
    private static Schema $SCHEMA_ELASTIC_GPU_ASSOCIATION_STATE;
    private static Schema $SCHEMA_ELASTIC_GPU_ASSOCIATION_TIME;

    /**
     * @param ?string $elasticGpuId The ID of the Elastic Graphics accelerator.
     * @param ?string $elasticGpuAssociationId The ID of the association.
     * @param ?string $elasticGpuAssociationState The state of the association between the instance and the Elastic Graphics
     *        accelerator.
     * @param ?string $elasticGpuAssociationTime The time the Elastic Graphics accelerator was associated with the instance.
     */
    public function __construct(
        public readonly ?string $elasticGpuId = null,
        public readonly ?string $elasticGpuAssociationId = null,
        public readonly ?string $elasticGpuAssociationState = null,
        public readonly ?string $elasticGpuAssociationTime = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::elasticGpuAssociation();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ELASTIC_GPU_ID = $m[0];
        self::$SCHEMA_ELASTIC_GPU_ASSOCIATION_ID = $m[1];
        self::$SCHEMA_ELASTIC_GPU_ASSOCIATION_STATE = $m[2];
        self::$SCHEMA_ELASTIC_GPU_ASSOCIATION_TIME = $m[3];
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
        if (isset($this->elasticGpuAssociationId)) {
            $serializer->serializeString(self::$SCHEMA_ELASTIC_GPU_ASSOCIATION_ID, $this->elasticGpuAssociationId, 1);
        }
        if (isset($this->elasticGpuAssociationState)) {
            $serializer->serializeString(self::$SCHEMA_ELASTIC_GPU_ASSOCIATION_STATE, $this->elasticGpuAssociationState, 2);
        }
        if (isset($this->elasticGpuAssociationTime)) {
            $serializer->serializeString(self::$SCHEMA_ELASTIC_GPU_ASSOCIATION_TIME, $this->elasticGpuAssociationTime, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->elasticGpuId,
            1 => $this->elasticGpuAssociationId,
            2 => $this->elasticGpuAssociationState,
            3 => $this->elasticGpuAssociationTime,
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
            $this->elasticGpuAssociationId,
            $this->elasticGpuAssociationState,
            $this->elasticGpuAssociationTime
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
