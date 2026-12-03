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
 * Represents a request to retrieve information about a specific reputation entity.
 */
final class GetReputationEntityRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#GetReputationEntityRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_REPUTATION_ENTITY_REFERENCE;
    private static Schema $SCHEMA_REPUTATION_ENTITY_TYPE;

    public readonly ?ReputationEntityType $reputationEntityType;

    /**
     * @param ?string $reputationEntityReference The unique identifier for the reputation entity. For resource-type
     *        entities, this is the Amazon Resource Name (ARN) of the resource.
     * @param ?ReputationEntityType $reputationEntityType The type of reputation entity. Currently, only RESOURCE type
     *        entities are supported.
     */
    public function __construct(
        public readonly ?string $reputationEntityReference = null,
        ReputationEntityType|string|null $reputationEntityType = null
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
        $s = Schemas::getReputationEntityRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_REPUTATION_ENTITY_REFERENCE = $m[0];
        self::$SCHEMA_REPUTATION_ENTITY_TYPE = $m[1];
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
        if (isset($this->reputationEntityReference)) {
            $serializer->serializeString(self::$SCHEMA_REPUTATION_ENTITY_REFERENCE, $this->reputationEntityReference, 0);
        }
        if (isset($this->reputationEntityType)) {
            $serializer->serializeString(self::$SCHEMA_REPUTATION_ENTITY_TYPE, $this->reputationEntityType->value, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->reputationEntityReference,
            1 => $this->reputationEntityType,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->reputationEntityReference,
            $this->reputationEntityType
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
