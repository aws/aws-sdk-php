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

final class DescribeTrafficMirrorFilterRulesRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DescribeTrafficMirrorFilterRulesRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRAFFIC_MIRROR_FILTER_RULE_IDS;
    private static Schema $SCHEMA_TRAFFIC_MIRROR_FILTER_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_FILTERS;
    private static Schema $SCHEMA_MAX_RESULTS;
    private static Schema $SCHEMA_NEXT_TOKEN;

    /**
     * @param list<string>|null $trafficMirrorFilterRuleIds
     * @param ?string $trafficMirrorFilterId Traffic filter ID.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param list<\Aws\Services\Ec2\Shape\Filter>|null $filters
     * @param ?int $maxResults The maximum number of results to return with a single call. To retrieve the remaining
     *        results, make another call with the returned nextToken value.
     * @param ?string $nextToken The token for the next page of results.
     */
    public function __construct(
        public readonly ?array $trafficMirrorFilterRuleIds = null,
        public readonly ?string $trafficMirrorFilterId = null,
        public readonly ?bool $dryRun = null,
        public readonly ?array $filters = null,
        public readonly ?int $maxResults = null,
        public readonly ?string $nextToken = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::describeTrafficMirrorFilterRulesRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRAFFIC_MIRROR_FILTER_RULE_IDS = $m[0];
        self::$SCHEMA_TRAFFIC_MIRROR_FILTER_ID = $m[1];
        self::$SCHEMA_DRY_RUN = $m[2];
        self::$SCHEMA_FILTERS = $m[3];
        self::$SCHEMA_MAX_RESULTS = $m[4];
        self::$SCHEMA_NEXT_TOKEN = $m[5];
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
        if (isset($this->trafficMirrorFilterRuleIds)) {
            $serializer->serializeList(self::$SCHEMA_TRAFFIC_MIRROR_FILTER_RULE_IDS, $this->trafficMirrorFilterRuleIds, 0);
        }
        if (isset($this->trafficMirrorFilterId)) {
            $serializer->serializeString(self::$SCHEMA_TRAFFIC_MIRROR_FILTER_ID, $this->trafficMirrorFilterId, 1);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 2);
        }
        if (isset($this->filters)) {
            $serializer->serializeList(self::$SCHEMA_FILTERS, $this->filters, 3);
        }
        if (isset($this->maxResults)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_RESULTS, $this->maxResults, 4);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->trafficMirrorFilterRuleIds,
            1 => $this->trafficMirrorFilterId,
            2 => $this->dryRun,
            3 => $this->filters,
            4 => $this->maxResults,
            5 => $this->nextToken,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->trafficMirrorFilterRuleIds,
            $this->trafficMirrorFilterId,
            $this->dryRun,
            $this->filters,
            $this->maxResults,
            $this->nextToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
