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
 * Describes an potential intermediate component of a feasible path.
 */
final class AlternatePathHint implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AlternatePathHint';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_COMPONENT_ID;
    private static Schema $SCHEMA_COMPONENT_ARN;

    /**
     * @param ?string $componentId The ID of the component.
     * @param ?string $componentArn The Amazon Resource Name (ARN) of the component.
     */
    public function __construct(
        public readonly ?string $componentId = null,
        public readonly ?string $componentArn = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::alternatePathHint();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_COMPONENT_ID = $m[0];
        self::$SCHEMA_COMPONENT_ARN = $m[1];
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
        if (isset($this->componentId)) {
            $serializer->serializeString(self::$SCHEMA_COMPONENT_ID, $this->componentId, 0);
        }
        if (isset($this->componentArn)) {
            $serializer->serializeString(self::$SCHEMA_COMPONENT_ARN, $this->componentArn, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->componentId,
            1 => $this->componentArn,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->componentId,
            $this->componentArn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
