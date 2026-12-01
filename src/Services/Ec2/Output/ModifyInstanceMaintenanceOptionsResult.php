<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\InstanceAutoRecoveryState;
use Aws\Services\Ec2\Shape\InstanceRebootMigrationState;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class ModifyInstanceMaintenanceOptionsResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyInstanceMaintenanceOptionsResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_AUTO_RECOVERY;
    private static Schema $SCHEMA_REBOOT_MIGRATION;

    public readonly ?InstanceAutoRecoveryState $autoRecovery;
    public readonly ?InstanceRebootMigrationState $rebootMigration;

    /**
     * @param ?string $instanceId The ID of the instance.
     * @param ?InstanceAutoRecoveryState $autoRecovery Provides information on the current automatic recovery behavior of
     *        your instance.
     * @param ?InstanceRebootMigrationState $rebootMigration Specifies whether to attempt reboot migration during a
     *        user-initiated reboot of an instance that has a scheduled system-reboot event: default - Amazon EC2 attempts
     * to
     *        migrate the instance to new hardware (reboot migration). If successful, the system-reboot event is cleared. If
     *        unsuccessful, an in-place reboot occurs and the event remains scheduled. disabled - Amazon EC2 keeps the
     * instance on
     *        the same hardware (in-place reboot). The system-reboot event remains scheduled. This setting only applies to
     *        supported instances that have a scheduled reboot event. For more information, see Enable or disable reboot
     * migration
     *        in the Amazon EC2 User Guide.
     */
    public function __construct(
        public readonly ?string $instanceId = null,
        InstanceAutoRecoveryState|string|null $autoRecovery = null,
        InstanceRebootMigrationState|string|null $rebootMigration = null
    ) {
        $this->autoRecovery = $autoRecovery === null || $autoRecovery instanceof InstanceAutoRecoveryState ? $autoRecovery : InstanceAutoRecoveryState::fromValue($autoRecovery);
        $this->rebootMigration = $rebootMigration === null || $rebootMigration instanceof InstanceRebootMigrationState ? $rebootMigration : InstanceRebootMigrationState::fromValue($rebootMigration);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyInstanceMaintenanceOptionsResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_ID = $m[0];
        self::$SCHEMA_AUTO_RECOVERY = $m[1];
        self::$SCHEMA_REBOOT_MIGRATION = $m[2];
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
        if (isset($this->autoRecovery)) {
            $serializer->serializeString(self::$SCHEMA_AUTO_RECOVERY, $this->autoRecovery->value, 1);
        }
        if (isset($this->rebootMigration)) {
            $serializer->serializeString(self::$SCHEMA_REBOOT_MIGRATION, $this->rebootMigration->value, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceId,
            1 => $this->autoRecovery,
            2 => $this->rebootMigration,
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
            $this->autoRecovery,
            $this->rebootMigration
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
