<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\ReputationEntityType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Represents a request to update the reputation management policy for a reputation entity.
 */
final class UpdateReputationEntityPolicyRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#UpdateReputationEntityPolicyRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_REPUTATION_ENTITY_TYPE;
    private static Schema $SCHEMA_REPUTATION_ENTITY_REFERENCE;
    private static Schema $SCHEMA_REPUTATION_ENTITY_POLICY;

    public readonly ?ReputationEntityType $reputationEntityType;

    /**
     * @param ?ReputationEntityType $reputationEntityType The type of reputation entity. Currently, only RESOURCE type
     *        entities are supported.
     * @param ?string $reputationEntityReference The unique identifier for the reputation entity. For resource-type
     *        entities, this is the Amazon Resource Name (ARN) of the resource.
     * @param ?string $reputationEntityPolicy The Amazon Resource Name (ARN) of the reputation management policy to apply to
     *        this entity. This is an Amazon Web Services Amazon SES-managed policy.
     */
    public function __construct(
        ReputationEntityType|string|null $reputationEntityType = null,
        public readonly ?string $reputationEntityReference = null,
        public readonly ?string $reputationEntityPolicy = null
    ) {
        $this->reputationEntityType = $reputationEntityType === null || $reputationEntityType instanceof ReputationEntityType ? $reputationEntityType : ReputationEntityType::fromValue($reputationEntityType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::updateReputationEntityPolicyRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_REPUTATION_ENTITY_TYPE = $m[0];
        self::$SCHEMA_REPUTATION_ENTITY_REFERENCE = $m[1];
        self::$SCHEMA_REPUTATION_ENTITY_POLICY = $m[2];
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
        if (isset($this->reputationEntityType)) {
            $serializer->serializeString(self::$SCHEMA_REPUTATION_ENTITY_TYPE, $this->reputationEntityType->value, 0);
        }
        if (isset($this->reputationEntityReference)) {
            $serializer->serializeString(self::$SCHEMA_REPUTATION_ENTITY_REFERENCE, $this->reputationEntityReference, 1);
        }
        if (isset($this->reputationEntityPolicy)) {
            $serializer->serializeString(self::$SCHEMA_REPUTATION_ENTITY_POLICY, $this->reputationEntityPolicy, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->reputationEntityType,
            1 => $this->reputationEntityReference,
            2 => $this->reputationEntityPolicy,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->reputationEntityType,
            $this->reputationEntityReference,
            $this->reputationEntityPolicy
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
