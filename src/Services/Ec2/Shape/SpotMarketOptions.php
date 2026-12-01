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
 * The options for Spot Instances.
 */
final class SpotMarketOptions implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SpotMarketOptions';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_MAX_PRICE;
    private static Schema $SCHEMA_SPOT_INSTANCE_TYPE;
    private static Schema $SCHEMA_BLOCK_DURATION_MINUTES;
    private static Schema $SCHEMA_VALID_UNTIL;
    private static Schema $SCHEMA_INSTANCE_INTERRUPTION_BEHAVIOR;

    public readonly ?SpotInstanceType $spotInstanceType;
    public readonly ?InstanceInterruptionBehavior $instanceInterruptionBehavior;

    /**
     * @param ?string $maxPrice The maximum hourly price that you're willing to pay for a Spot Instance. We do not recommend
     *        using this parameter because it can lead to increased interruptions. If you do not specify this parameter, you
     * will
     *        pay the current Spot price. If you specify a maximum price, your Spot Instances will be interrupted more
     * frequently
     *        than if you do not specify this parameter. If you specify a maximum price, it must be more than USD $0.001.
     *        Specifying a value below USD $0.001 will result in an InvalidParameterValue error message.
     * @param ?SpotInstanceType $spotInstanceType The Spot Instance request type. For RunInstances, persistent Spot Instance
     *        requests are only supported when the instance interruption behavior is either hibernate or stop.
     * @param ?int $blockDurationMinutes Deprecated.
     * @param ?float $validUntil The end date of the request, in UTC format (YYYY-MM-DDTHH:MM:SSZ). Supported only for
     *        persistent requests. For a persistent request, the request remains active until the ValidUntil date and time
     * is
     *        reached. Otherwise, the request remains active until you cancel it. For a one-time request, ValidUntil is not
     *        supported. The request remains active until all instances launch or you cancel the request.
     * @param ?InstanceInterruptionBehavior $instanceInterruptionBehavior The behavior when a Spot Instance is interrupted.
     *        If Configured (for HibernationOptions ) is set to true, the InstanceInterruptionBehavior parameter is
     * automatically
     *        set to hibernate. If you set it to stop or terminate, you'll get an error. If Configured (for
     * HibernationOptions ) is
     *        set to false or null, the InstanceInterruptionBehavior parameter is automatically set to terminate. You can
     * also set
     *        it to stop or hibernate. For more information, see Interruption behavior in the Amazon EC2 User Guide.
     */
    public function __construct(
        public readonly ?string $maxPrice = null,
        SpotInstanceType|string|null $spotInstanceType = null,
        public readonly ?int $blockDurationMinutes = null,
        public readonly ?float $validUntil = null,
        InstanceInterruptionBehavior|string|null $instanceInterruptionBehavior = null
    ) {
        $this->spotInstanceType = $spotInstanceType === null || $spotInstanceType instanceof SpotInstanceType ? $spotInstanceType : SpotInstanceType::fromValue($spotInstanceType);
        $this->instanceInterruptionBehavior = $instanceInterruptionBehavior === null || $instanceInterruptionBehavior instanceof InstanceInterruptionBehavior ? $instanceInterruptionBehavior : InstanceInterruptionBehavior::fromValue($instanceInterruptionBehavior);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::spotMarketOptions();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_MAX_PRICE = $m[0];
        self::$SCHEMA_SPOT_INSTANCE_TYPE = $m[1];
        self::$SCHEMA_BLOCK_DURATION_MINUTES = $m[2];
        self::$SCHEMA_VALID_UNTIL = $m[3];
        self::$SCHEMA_INSTANCE_INTERRUPTION_BEHAVIOR = $m[4];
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
        if (isset($this->maxPrice)) {
            $serializer->serializeString(self::$SCHEMA_MAX_PRICE, $this->maxPrice, 0);
        }
        if (isset($this->spotInstanceType)) {
            $serializer->serializeString(self::$SCHEMA_SPOT_INSTANCE_TYPE, $this->spotInstanceType->value, 1);
        }
        if (isset($this->blockDurationMinutes)) {
            $serializer->serializeInteger(self::$SCHEMA_BLOCK_DURATION_MINUTES, $this->blockDurationMinutes, 2);
        }
        if (isset($this->validUntil)) {
            $serializer->serializeTimestamp(self::$SCHEMA_VALID_UNTIL, $this->validUntil, 3);
        }
        if (isset($this->instanceInterruptionBehavior)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_INTERRUPTION_BEHAVIOR, $this->instanceInterruptionBehavior->value, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->maxPrice,
            1 => $this->spotInstanceType,
            2 => $this->blockDurationMinutes,
            3 => $this->validUntil,
            4 => $this->instanceInterruptionBehavior,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->maxPrice,
            $this->spotInstanceType,
            $this->blockDurationMinutes,
            $this->validUntil,
            $this->instanceInterruptionBehavior
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
