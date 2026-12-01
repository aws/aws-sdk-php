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
 * Amazon Elastic Inference is no longer available. Describes the association between an instance and an elastic
 * inference accelerator.
 */
final class ElasticInferenceAcceleratorAssociation implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ElasticInferenceAcceleratorAssociation';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ELASTIC_INFERENCE_ACCELERATOR_ARN;
    private static Schema $SCHEMA_ELASTIC_INFERENCE_ACCELERATOR_ASSOCIATION_ID;
    private static Schema $SCHEMA_ELASTIC_INFERENCE_ACCELERATOR_ASSOCIATION_STATE;
    private static Schema $SCHEMA_ELASTIC_INFERENCE_ACCELERATOR_ASSOCIATION_TIME;

    /**
     * @param ?string $elasticInferenceAcceleratorArn The Amazon Resource Name (ARN) of the elastic inference accelerator.
     * @param ?string $elasticInferenceAcceleratorAssociationId The ID of the association.
     * @param ?string $elasticInferenceAcceleratorAssociationState The state of the elastic inference accelerator.
     * @param ?float $elasticInferenceAcceleratorAssociationTime The time at which the elastic inference accelerator is
     *        associated with an instance.
     */
    public function __construct(
        public readonly ?string $elasticInferenceAcceleratorArn = null,
        public readonly ?string $elasticInferenceAcceleratorAssociationId = null,
        public readonly ?string $elasticInferenceAcceleratorAssociationState = null,
        public readonly ?float $elasticInferenceAcceleratorAssociationTime = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::elasticInferenceAcceleratorAssociation();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ELASTIC_INFERENCE_ACCELERATOR_ARN = $m[0];
        self::$SCHEMA_ELASTIC_INFERENCE_ACCELERATOR_ASSOCIATION_ID = $m[1];
        self::$SCHEMA_ELASTIC_INFERENCE_ACCELERATOR_ASSOCIATION_STATE = $m[2];
        self::$SCHEMA_ELASTIC_INFERENCE_ACCELERATOR_ASSOCIATION_TIME = $m[3];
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
        if (isset($this->elasticInferenceAcceleratorArn)) {
            $serializer->serializeString(self::$SCHEMA_ELASTIC_INFERENCE_ACCELERATOR_ARN, $this->elasticInferenceAcceleratorArn, 0);
        }
        if (isset($this->elasticInferenceAcceleratorAssociationId)) {
            $serializer->serializeString(self::$SCHEMA_ELASTIC_INFERENCE_ACCELERATOR_ASSOCIATION_ID, $this->elasticInferenceAcceleratorAssociationId, 1);
        }
        if (isset($this->elasticInferenceAcceleratorAssociationState)) {
            $serializer->serializeString(self::$SCHEMA_ELASTIC_INFERENCE_ACCELERATOR_ASSOCIATION_STATE, $this->elasticInferenceAcceleratorAssociationState, 2);
        }
        if (isset($this->elasticInferenceAcceleratorAssociationTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_ELASTIC_INFERENCE_ACCELERATOR_ASSOCIATION_TIME, $this->elasticInferenceAcceleratorAssociationTime, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->elasticInferenceAcceleratorArn,
            1 => $this->elasticInferenceAcceleratorAssociationId,
            2 => $this->elasticInferenceAcceleratorAssociationState,
            3 => $this->elasticInferenceAcceleratorAssociationTime,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->elasticInferenceAcceleratorArn,
            $this->elasticInferenceAcceleratorAssociationId,
            $this->elasticInferenceAcceleratorAssociationState,
            $this->elasticInferenceAcceleratorAssociationTime
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
