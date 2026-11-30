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
 * The function's SnapStart setting.
 */
final class SnapStartResponse implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#SnapStartResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_APPLY_ON;
    private static Schema $SCHEMA_OPTIMIZATION_STATUS;

    public readonly ?SnapStartApplyOn $applyOn;
    public readonly ?SnapStartOptimizationStatus $optimizationStatus;

    /**
     * @param ?SnapStartApplyOn $applyOn When set to PublishedVersions, Lambda creates a snapshot of the execution
     *        environment when you publish a function version.
     * @param ?SnapStartOptimizationStatus $optimizationStatus When you provide a qualified Amazon Resource Name (ARN), this
     *        response element indicates whether SnapStart is activated for the specified function version.
     */
    public function __construct(
        SnapStartApplyOn|string|null $applyOn = null,
        SnapStartOptimizationStatus|string|null $optimizationStatus = null
    ) {
        $this->applyOn = $applyOn === null || $applyOn instanceof SnapStartApplyOn ? $applyOn : SnapStartApplyOn::fromValue($applyOn);
        $this->optimizationStatus = $optimizationStatus === null || $optimizationStatus instanceof SnapStartOptimizationStatus ? $optimizationStatus : SnapStartOptimizationStatus::fromValue($optimizationStatus);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::snapStartResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_APPLY_ON = $m[0];
        self::$SCHEMA_OPTIMIZATION_STATUS = $m[1];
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
        if (isset($this->applyOn)) {
            $serializer->serializeString(self::$SCHEMA_APPLY_ON, $this->applyOn->value, 0);
        }
        if (isset($this->optimizationStatus)) {
            $serializer->serializeString(self::$SCHEMA_OPTIMIZATION_STATUS, $this->optimizationStatus->value, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->applyOn,
            1 => $this->optimizationStatus,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->applyOn,
            $this->optimizationStatus
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
