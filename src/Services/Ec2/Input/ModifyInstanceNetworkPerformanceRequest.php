<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\InstanceBandwidthWeighting;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyInstanceNetworkPerformanceRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyInstanceNetworkPerformanceRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_BANDWIDTH_WEIGHTING;
    private static Schema $SCHEMA_DRY_RUN;

    public readonly ?InstanceBandwidthWeighting $bandwidthWeighting;

    /**
     * @param ?string $instanceId The ID of the instance to update.
     * @param ?InstanceBandwidthWeighting $bandwidthWeighting Specify the bandwidth weighting option to boost the associated
     *        type of baseline bandwidth, as follows: default This option uses the standard bandwidth configuration for your
     *        instance type. vpc-1 This option boosts your networking baseline bandwidth and reduces your EBS baseline
     * bandwidth.
     *        ebs-1 This option boosts your EBS baseline bandwidth and reduces your networking baseline bandwidth.
     * @param ?bool $dryRun Checks whether you have the required permissions for the operation, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $instanceId = null,
        InstanceBandwidthWeighting|string|null $bandwidthWeighting = null,
        public readonly ?bool $dryRun = null
    ) {
        $this->bandwidthWeighting = $bandwidthWeighting === null || $bandwidthWeighting instanceof InstanceBandwidthWeighting ? $bandwidthWeighting : InstanceBandwidthWeighting::fromValue($bandwidthWeighting);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyInstanceNetworkPerformanceRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_ID = $m[0];
        self::$SCHEMA_BANDWIDTH_WEIGHTING = $m[1];
        self::$SCHEMA_DRY_RUN = $m[2];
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
        if (isset($this->bandwidthWeighting)) {
            $serializer->serializeString(self::$SCHEMA_BANDWIDTH_WEIGHTING, $this->bandwidthWeighting->value, 1);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceId,
            1 => $this->bandwidthWeighting,
            2 => $this->dryRun,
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
            $this->bandwidthWeighting,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
