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
 * Describes a successful application status check suppression.
 */
final class SuccessfulSuppressionResponseObject implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SuccessfulSuppressionResponseObject';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_SUPPRESS_AT;
    private static Schema $SCHEMA_RESUME_AT;

    /**
     * @param ?string $instanceId The ID of the instance.
     * @param ?float $suppressAt The date and time when suppression started.
     * @param ?float $resumeAt The date and time when suppression ends and health checks resume.
     */
    public function __construct(
        public readonly ?string $instanceId = null,
        public readonly ?float $suppressAt = null,
        public readonly ?float $resumeAt = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::successfulSuppressionResponseObject();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_ID = $m[0];
        self::$SCHEMA_SUPPRESS_AT = $m[1];
        self::$SCHEMA_RESUME_AT = $m[2];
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
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 0);
        }
        if (isset($this->suppressAt)) {
            $serializer->serializeTimestamp(self::$SCHEMA_SUPPRESS_AT, $this->suppressAt, 1);
        }
        if (isset($this->resumeAt)) {
            $serializer->serializeTimestamp(self::$SCHEMA_RESUME_AT, $this->resumeAt, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceId,
            1 => $this->suppressAt,
            2 => $this->resumeAt,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instanceId,
            $this->suppressAt,
            $this->resumeAt
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
