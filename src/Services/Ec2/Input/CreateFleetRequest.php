<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\FleetExcessCapacityTerminationPolicy;
use Aws\Services\Ec2\Shape\FleetType;
use Aws\Services\Ec2\Shape\OnDemandOptionsRequest;
use Aws\Services\Ec2\Shape\ReservedCapacityOptionsRequest;
use Aws\Services\Ec2\Shape\SpotOptionsRequest;
use Aws\Services\Ec2\Shape\TargetCapacitySpecificationRequest;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

final class CreateFleetRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateFleetRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_LAUNCH_TEMPLATE_CONFIGS;
    private static Schema $SCHEMA_TARGET_CAPACITY_SPECIFICATION;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_SPOT_OPTIONS;
    private static Schema $SCHEMA_ON_DEMAND_OPTIONS;
    private static Schema $SCHEMA_RESERVED_CAPACITY_OPTIONS;
    private static Schema $SCHEMA_EXCESS_CAPACITY_TERMINATION_POLICY;
    private static Schema $SCHEMA_TERMINATE_INSTANCES_WITH_EXPIRATION;
    private static Schema $SCHEMA_TYPE;
    private static Schema $SCHEMA_VALID_FROM;
    private static Schema $SCHEMA_VALID_UNTIL;
    private static Schema $SCHEMA_REPLACE_UNHEALTHY_INSTANCES;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_CONTEXT;

    public readonly ?FleetExcessCapacityTerminationPolicy $excessCapacityTerminationPolicy;
    public readonly ?FleetType $type;

    /**
     * @param list<\Aws\Services\Ec2\Shape\FleetLaunchTemplateConfigRequest>|null $launchTemplateConfigs
     * @param ?TargetCapacitySpecificationRequest $targetCapacitySpecification The number of units to request.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. If you do not specify a client token, a randomly generated token is used for the request to ensure
     *        idempotency. For more information, see Ensuring idempotency.
     * @param ?SpotOptionsRequest $spotOptions Describes the configuration of Spot Instances in an EC2 Fleet.
     * @param ?OnDemandOptionsRequest $onDemandOptions Describes the configuration of On-Demand Instances in an EC2 Fleet.
     * @param ?ReservedCapacityOptionsRequest $reservedCapacityOptions Defines EC2 Fleet preferences for utilizing reserved
     *        capacity when DefaultTargetCapacityType is set to reserved-capacity. Supported only for fleets of type
     * instant.
     * @param ?FleetExcessCapacityTerminationPolicy $excessCapacityTerminationPolicy Indicates whether running instances
     *        should be terminated if the total target capacity of the EC2 Fleet is decreased below the current size of the
     * EC2
     *        Fleet. Supported only for fleets of type maintain.
     * @param ?bool $terminateInstancesWithExpiration Indicates whether running instances should be terminated when the EC2
     *        Fleet expires.
     * @param ?FleetType $type The fleet type. The default value is maintain. maintain - The EC2 Fleet places an
     *        asynchronous request for your desired capacity, and continues to maintain your desired Spot capacity by
     * replenishing
     *        interrupted Spot Instances. request - The EC2 Fleet places an asynchronous one-time request for your desired
     *        capacity, but does submit Spot requests in alternative capacity pools if Spot capacity is unavailable, and
     * does not
     *        maintain Spot capacity if Spot Instances are interrupted. instant - The EC2 Fleet places a synchronous
     * one-time
     *        request for your desired capacity, and returns errors for any instances that could not be launched. For more
     *        information, see EC2 Fleet request types in the Amazon EC2 User Guide.
     * @param ?float $validFrom The start date and time of the request, in UTC format (for example, YYYY-MM-DDTHH:MM:SSZ).
     *        The default is to start fulfilling the request immediately.
     * @param ?float $validUntil The end date and time of the request, in UTC format (for example, YYYY-MM-DDTHH:MM:SSZ). At
     *        this point, no new EC2 Fleet requests are placed or able to fulfill the request. If no value is specified, the
     *        request remains until you cancel it.
     * @param ?bool $replaceUnhealthyInstances Indicates whether EC2 Fleet should replace unhealthy Spot Instances.
     *        Supported only for fleets of type maintain. For more information, see EC2 Fleet health checks in the Amazon
     * EC2 User
     *        Guide.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?string $context Reserved.
     */
    public function __construct(
        public readonly ?array $launchTemplateConfigs = null,
        public readonly ?TargetCapacitySpecificationRequest $targetCapacitySpecification = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $clientToken = null,
        public readonly ?SpotOptionsRequest $spotOptions = null,
        public readonly ?OnDemandOptionsRequest $onDemandOptions = null,
        public readonly ?ReservedCapacityOptionsRequest $reservedCapacityOptions = null,
        FleetExcessCapacityTerminationPolicy|string|null $excessCapacityTerminationPolicy = null,
        public readonly ?bool $terminateInstancesWithExpiration = null,
        FleetType|string|null $type = null,
        public readonly ?float $validFrom = null,
        public readonly ?float $validUntil = null,
        public readonly ?bool $replaceUnhealthyInstances = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?string $context = null
    ) {
        $this->excessCapacityTerminationPolicy = $excessCapacityTerminationPolicy === null || $excessCapacityTerminationPolicy instanceof FleetExcessCapacityTerminationPolicy ? $excessCapacityTerminationPolicy : FleetExcessCapacityTerminationPolicy::fromValue($excessCapacityTerminationPolicy);
        $this->type = $type === null || $type instanceof FleetType ? $type : FleetType::fromValue($type);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createFleetRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_LAUNCH_TEMPLATE_CONFIGS = $m[0];
        self::$SCHEMA_TARGET_CAPACITY_SPECIFICATION = $m[1];
        self::$SCHEMA_DRY_RUN = $m[2];
        self::$SCHEMA_CLIENT_TOKEN = $m[3];
        self::$SCHEMA_SPOT_OPTIONS = $m[4];
        self::$SCHEMA_ON_DEMAND_OPTIONS = $m[5];
        self::$SCHEMA_RESERVED_CAPACITY_OPTIONS = $m[6];
        self::$SCHEMA_EXCESS_CAPACITY_TERMINATION_POLICY = $m[7];
        self::$SCHEMA_TERMINATE_INSTANCES_WITH_EXPIRATION = $m[8];
        self::$SCHEMA_TYPE = $m[9];
        self::$SCHEMA_VALID_FROM = $m[10];
        self::$SCHEMA_VALID_UNTIL = $m[11];
        self::$SCHEMA_REPLACE_UNHEALTHY_INSTANCES = $m[12];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[13];
        self::$SCHEMA_CONTEXT = $m[14];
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
        if (isset($this->launchTemplateConfigs)) {
            $serializer->serializeList(self::$SCHEMA_LAUNCH_TEMPLATE_CONFIGS, $this->launchTemplateConfigs, 0);
        }
        if (isset($this->targetCapacitySpecification)) {
            $serializer->serializeStruct(self::$SCHEMA_TARGET_CAPACITY_SPECIFICATION, $this->targetCapacitySpecification, 1);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 2);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 3);
        }
        if (isset($this->spotOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_SPOT_OPTIONS, $this->spotOptions, 4);
        }
        if (isset($this->onDemandOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_ON_DEMAND_OPTIONS, $this->onDemandOptions, 5);
        }
        if (isset($this->reservedCapacityOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_RESERVED_CAPACITY_OPTIONS, $this->reservedCapacityOptions, 6);
        }
        if (isset($this->excessCapacityTerminationPolicy)) {
            $serializer->serializeString(self::$SCHEMA_EXCESS_CAPACITY_TERMINATION_POLICY, $this->excessCapacityTerminationPolicy->value, 7);
        }
        if (isset($this->terminateInstancesWithExpiration)) {
            $serializer->serializeBoolean(self::$SCHEMA_TERMINATE_INSTANCES_WITH_EXPIRATION, $this->terminateInstancesWithExpiration, 8);
        }
        if (isset($this->type)) {
            $serializer->serializeString(self::$SCHEMA_TYPE, $this->type->value, 9);
        }
        if (isset($this->validFrom)) {
            $serializer->serializeTimestamp(self::$SCHEMA_VALID_FROM, $this->validFrom, 10);
        }
        if (isset($this->validUntil)) {
            $serializer->serializeTimestamp(self::$SCHEMA_VALID_UNTIL, $this->validUntil, 11);
        }
        if (isset($this->replaceUnhealthyInstances)) {
            $serializer->serializeBoolean(self::$SCHEMA_REPLACE_UNHEALTHY_INSTANCES, $this->replaceUnhealthyInstances, 12);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 13);
        }
        if (isset($this->context)) {
            $serializer->serializeString(self::$SCHEMA_CONTEXT, $this->context, 14);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->launchTemplateConfigs,
            1 => $this->targetCapacitySpecification,
            2 => $this->dryRun,
            3 => $this->clientToken,
            4 => $this->spotOptions,
            5 => $this->onDemandOptions,
            6 => $this->reservedCapacityOptions,
            7 => $this->excessCapacityTerminationPolicy,
            8 => $this->terminateInstancesWithExpiration,
            9 => $this->type,
            10 => $this->validFrom,
            11 => $this->validUntil,
            12 => $this->replaceUnhealthyInstances,
            13 => $this->tagSpecifications,
            14 => $this->context,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->launchTemplateConfigs,
            $this->targetCapacitySpecification,
            $this->dryRun,
            $this->clientToken,
            $this->spotOptions,
            $this->onDemandOptions,
            $this->reservedCapacityOptions,
            $this->excessCapacityTerminationPolicy,
            $this->terminateInstancesWithExpiration,
            $this->type,
            $this->validFrom,
            $this->validUntil,
            $this->replaceUnhealthyInstances,
            $this->tagSpecifications,
            $this->context
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
