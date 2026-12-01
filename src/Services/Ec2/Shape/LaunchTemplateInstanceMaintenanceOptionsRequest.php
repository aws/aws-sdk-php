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
 * The maintenance options of your instance.
 */
final class LaunchTemplateInstanceMaintenanceOptionsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#LaunchTemplateInstanceMaintenanceOptionsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_AUTO_RECOVERY;

    public readonly ?LaunchTemplateAutoRecoveryState $autoRecovery;

    /**
     * @param ?LaunchTemplateAutoRecoveryState $autoRecovery Disables the automatic recovery behavior of your instance or
     *        sets it to default. For more information, see Simplified automatic recovery.
     */
    public function __construct(
        LaunchTemplateAutoRecoveryState|string|null $autoRecovery = null
    ) {
        $this->autoRecovery = $autoRecovery === null || $autoRecovery instanceof LaunchTemplateAutoRecoveryState ? $autoRecovery : LaunchTemplateAutoRecoveryState::fromValue($autoRecovery);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::launchTemplateInstanceMaintenanceOptionsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_AUTO_RECOVERY = $m[0];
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
        if (isset($this->autoRecovery)) {
            $serializer->serializeString(self::$SCHEMA_AUTO_RECOVERY, $this->autoRecovery->value, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->autoRecovery,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->autoRecovery
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
