<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\ChronologicalOrder;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class GetIpamRoutingPolicyRegistrationDeltasRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#GetIpamRoutingPolicyRegistrationDeltasRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPAM_INTERNET_REGISTRY_ASSOCIATION_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_DELTA_ID;
    private static Schema $SCHEMA_START_TIME;
    private static Schema $SCHEMA_END_TIME;
    private static Schema $SCHEMA_CHRONOLOGICAL_ORDER;
    private static Schema $SCHEMA_MAX_RESULTS;
    private static Schema $SCHEMA_NEXT_TOKEN;

    public readonly ?ChronologicalOrder $chronologicalOrder;

    /**
     * @param ?string $ipamInternetRegistryAssociationId The ID of the IPAM internet registry association.
     * @param ?bool $dryRun Checks whether you have the required permissions for the operation, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $deltaId Filter results to a specific delta ID.
     * @param ?float $startTime The start of the time range to filter deltas by.
     * @param ?float $endTime The end of the time range to filter deltas by.
     * @param ?ChronologicalOrder $chronologicalOrder The chronological order to return results in. Valid values: forward |
     *        reverse.
     * @param ?int $maxResults The maximum number of results to return in a single call. If not specified, all available
     *        results are returned. To retrieve the remaining results, make another call with the returned nextToken value.
     * @param ?string $nextToken The token for the next page of results.
     */
    public function __construct(
        public readonly ?string $ipamInternetRegistryAssociationId = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $deltaId = null,
        public readonly ?float $startTime = null,
        public readonly ?float $endTime = null,
        ChronologicalOrder|string|null $chronologicalOrder = null,
        public readonly ?int $maxResults = null,
        public readonly ?string $nextToken = null
    ) {
        $this->chronologicalOrder = $chronologicalOrder === null || $chronologicalOrder instanceof ChronologicalOrder ? $chronologicalOrder : ChronologicalOrder::fromValue($chronologicalOrder);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getIpamRoutingPolicyRegistrationDeltasRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPAM_INTERNET_REGISTRY_ASSOCIATION_ID = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_DELTA_ID = $m[2];
        self::$SCHEMA_START_TIME = $m[3];
        self::$SCHEMA_END_TIME = $m[4];
        self::$SCHEMA_CHRONOLOGICAL_ORDER = $m[5];
        self::$SCHEMA_MAX_RESULTS = $m[6];
        self::$SCHEMA_NEXT_TOKEN = $m[7];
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
        if (isset($this->ipamInternetRegistryAssociationId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_INTERNET_REGISTRY_ASSOCIATION_ID, $this->ipamInternetRegistryAssociationId, 0);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->deltaId)) {
            $serializer->serializeString(self::$SCHEMA_DELTA_ID, $this->deltaId, 2);
        }
        if (isset($this->startTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_TIME, $this->startTime, 3);
        }
        if (isset($this->endTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_END_TIME, $this->endTime, 4);
        }
        if (isset($this->chronologicalOrder)) {
            $serializer->serializeString(self::$SCHEMA_CHRONOLOGICAL_ORDER, $this->chronologicalOrder->value, 5);
        }
        if (isset($this->maxResults)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_RESULTS, $this->maxResults, 6);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ipamInternetRegistryAssociationId,
            1 => $this->dryRun,
            2 => $this->deltaId,
            3 => $this->startTime,
            4 => $this->endTime,
            5 => $this->chronologicalOrder,
            6 => $this->maxResults,
            7 => $this->nextToken,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ipamInternetRegistryAssociationId,
            $this->dryRun,
            $this->deltaId,
            $this->startTime,
            $this->endTime,
            $this->chronologicalOrder,
            $this->maxResults,
            $this->nextToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
