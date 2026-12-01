<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\FleetExcessCapacityTerminationPolicy;
use Aws\Services\Ec2\Shape\TargetCapacitySpecificationRequest;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

final class ModifyFleetRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyFleetRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FLEET_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_EXCESS_CAPACITY_TERMINATION_POLICY;
    private static Schema $SCHEMA_LAUNCH_TEMPLATE_CONFIGS;
    private static Schema $SCHEMA_TARGET_CAPACITY_SPECIFICATION;
    private static Schema $SCHEMA_CONTEXT;

    public readonly ?FleetExcessCapacityTerminationPolicy $excessCapacityTerminationPolicy;

    /**
     * @param ?string $fleetId The ID of the EC2 Fleet.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?FleetExcessCapacityTerminationPolicy $excessCapacityTerminationPolicy Indicates whether running instances
     *        should be terminated if the total target capacity of the EC2 Fleet is decreased below the current size of the
     * EC2
     *        Fleet. Supported only for fleets of type maintain.
     * @param list<\Aws\Services\Ec2\Shape\FleetLaunchTemplateConfigRequest>|null $launchTemplateConfigs
     * @param ?TargetCapacitySpecificationRequest $targetCapacitySpecification The size of the EC2 Fleet.
     * @param ?string $context Reserved.
     */
    public function __construct(
        public readonly ?string $fleetId = null,
        public readonly ?bool $dryRun = null,
        FleetExcessCapacityTerminationPolicy|string|null $excessCapacityTerminationPolicy = null,
        public readonly ?array $launchTemplateConfigs = null,
        public readonly ?TargetCapacitySpecificationRequest $targetCapacitySpecification = null,
        public readonly ?string $context = null
    ) {
        $this->excessCapacityTerminationPolicy = $excessCapacityTerminationPolicy === null || $excessCapacityTerminationPolicy instanceof FleetExcessCapacityTerminationPolicy ? $excessCapacityTerminationPolicy : FleetExcessCapacityTerminationPolicy::fromValue($excessCapacityTerminationPolicy);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyFleetRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FLEET_ID = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_EXCESS_CAPACITY_TERMINATION_POLICY = $m[2];
        self::$SCHEMA_LAUNCH_TEMPLATE_CONFIGS = $m[3];
        self::$SCHEMA_TARGET_CAPACITY_SPECIFICATION = $m[4];
        self::$SCHEMA_CONTEXT = $m[5];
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
        if (isset($this->fleetId)) {
            $serializer->serializeString(self::$SCHEMA_FLEET_ID, $this->fleetId, 0);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->excessCapacityTerminationPolicy)) {
            $serializer->serializeString(self::$SCHEMA_EXCESS_CAPACITY_TERMINATION_POLICY, $this->excessCapacityTerminationPolicy->value, 2);
        }
        if (isset($this->launchTemplateConfigs)) {
            $serializer->serializeList(self::$SCHEMA_LAUNCH_TEMPLATE_CONFIGS, $this->launchTemplateConfigs, 3);
        }
        if (isset($this->targetCapacitySpecification)) {
            $serializer->serializeStruct(self::$SCHEMA_TARGET_CAPACITY_SPECIFICATION, $this->targetCapacitySpecification, 4);
        }
        if (isset($this->context)) {
            $serializer->serializeString(self::$SCHEMA_CONTEXT, $this->context, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->fleetId,
            1 => $this->dryRun,
            2 => $this->excessCapacityTerminationPolicy,
            3 => $this->launchTemplateConfigs,
            4 => $this->targetCapacitySpecification,
            5 => $this->context,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->fleetId,
            $this->dryRun,
            $this->excessCapacityTerminationPolicy,
            $this->launchTemplateConfigs,
            $this->targetCapacitySpecification,
            $this->context
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
