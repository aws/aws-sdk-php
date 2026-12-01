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
 * Information about the volume initialization. For more information, see Initialize Amazon EBS volumes.
 */
final class InitializationStatusDetails implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InitializationStatusDetails';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INITIALIZATION_TYPE;
    private static Schema $SCHEMA_PROGRESS;
    private static Schema $SCHEMA_ESTIMATED_TIME_TO_COMPLETE_IN_SECONDS;

    public readonly ?InitializationType $initializationType;

    /**
     * @param ?InitializationType $initializationType The method used for volume initialization. Possible values include:
     *        default - Volume initialized using the default volume initialization rate or fast snapshot restore.
     * provisioned-rate
     *        - Volume initialized using an Amazon EBS Provisioned Rate for Volume Initialization. volume-copy - Volume copy
     *        initialized at the rate for volume copies.
     * @param ?int $progress The current volume initialization progress as a percentage (0-100). Returns 100 when volume
     *        initialization has completed.
     * @param ?int $estimatedTimeToCompleteInSeconds The estimated remaining time, in seconds, for volume initialization to
     *        complete. Returns 0 when volume initialization has completed. Only available for volumes created with Amazon
     * EBS
     *        Provisioned Rate for Volume Initialization.
     */
    public function __construct(
        InitializationType|string|null $initializationType = null,
        public readonly ?int $progress = null,
        public readonly ?int $estimatedTimeToCompleteInSeconds = null
    ) {
        $this->initializationType = $initializationType === null || $initializationType instanceof InitializationType ? $initializationType : InitializationType::fromValue($initializationType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::initializationStatusDetails();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INITIALIZATION_TYPE = $m[0];
        self::$SCHEMA_PROGRESS = $m[1];
        self::$SCHEMA_ESTIMATED_TIME_TO_COMPLETE_IN_SECONDS = $m[2];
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
        if (isset($this->initializationType)) {
            $serializer->serializeString(self::$SCHEMA_INITIALIZATION_TYPE, $this->initializationType->value, 0);
        }
        if (isset($this->progress)) {
            $serializer->serializeInteger(self::$SCHEMA_PROGRESS, $this->progress, 1);
        }
        if (isset($this->estimatedTimeToCompleteInSeconds)) {
            $serializer->serializeInteger(self::$SCHEMA_ESTIMATED_TIME_TO_COMPLETE_IN_SECONDS, $this->estimatedTimeToCompleteInSeconds, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->initializationType,
            1 => $this->progress,
            2 => $this->estimatedTimeToCompleteInSeconds,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->initializationType,
            $this->progress,
            $this->estimatedTimeToCompleteInSeconds
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
