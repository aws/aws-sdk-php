<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Contains the parameters for CancelSpotFleetRequests.
 */
final class CancelSpotFleetRequestsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CancelSpotFleetRequestsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SPOT_FLEET_REQUEST_IDS;
    private static Schema $SCHEMA_TERMINATE_INSTANCES;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param list<string>|null $spotFleetRequestIds
     * @param ?bool $terminateInstances Indicates whether to terminate the associated instances when the Spot Fleet request
     *        is canceled. The default is to terminate the instances. To let the instances continue to run after the Spot
     * Fleet
     *        request is canceled, specify no-terminate-instances.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?array $spotFleetRequestIds = null,
        public readonly ?bool $terminateInstances = null,
        public readonly ?bool $dryRun = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::cancelSpotFleetRequestsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SPOT_FLEET_REQUEST_IDS = $m[0];
        self::$SCHEMA_TERMINATE_INSTANCES = $m[1];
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
        if (isset($this->spotFleetRequestIds)) {
            $serializer->serializeList(self::$SCHEMA_SPOT_FLEET_REQUEST_IDS, $this->spotFleetRequestIds, 0);
        }
        if (isset($this->terminateInstances)) {
            $serializer->serializeBoolean(self::$SCHEMA_TERMINATE_INSTANCES, $this->terminateInstances, 1);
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
            0 => $this->spotFleetRequestIds,
            1 => $this->terminateInstances,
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
            $this->spotFleetRequestIds,
            $this->terminateInstances,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
