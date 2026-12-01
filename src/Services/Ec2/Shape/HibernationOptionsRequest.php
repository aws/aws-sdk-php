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
 * Indicates whether your instance is configured for hibernation. This parameter is valid only if the instance meets the
 * hibernation prerequisites. For more information, see Hibernate your Amazon EC2 instance in the Amazon EC2 User Guide.
 */
final class HibernationOptionsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#HibernationOptionsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CONFIGURED;

    /**
     * @param ?bool $configured Set to true to enable your instance for hibernation. For Spot Instances, if you set
     *        Configured to true, either omit the InstanceInterruptionBehavior parameter (for SpotMarketOptions ), or set it
     * to
     *        hibernate. When Configured is true: If you omit InstanceInterruptionBehavior, it defaults to hibernate. If you
     * set
     *        InstanceInterruptionBehavior to a value other than hibernate, you'll get an error. Default: false
     */
    public function __construct(
        public readonly ?bool $configured = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::hibernationOptionsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CONFIGURED = $m[0];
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
        if (isset($this->configured)) {
            $serializer->serializeBoolean(self::$SCHEMA_CONFIGURED, $this->configured, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->configured,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->configured
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
