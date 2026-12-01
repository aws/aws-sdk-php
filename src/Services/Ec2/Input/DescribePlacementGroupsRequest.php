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

final class DescribePlacementGroupsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DescribePlacementGroupsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_GROUP_IDS;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_GROUP_NAMES;
    private static Schema $SCHEMA_FILTERS;

    /**
     * @param list<string>|null $groupIds
     * @param ?bool $dryRun Checks whether you have the required permissions for the operation, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param list<string>|null $groupNames
     * @param list<\Aws\Services\Ec2\Shape\Filter>|null $filters
     */
    public function __construct(
        public readonly ?array $groupIds = null,
        public readonly ?bool $dryRun = null,
        public readonly ?array $groupNames = null,
        public readonly ?array $filters = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::describePlacementGroupsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_GROUP_IDS = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_GROUP_NAMES = $m[2];
        self::$SCHEMA_FILTERS = $m[3];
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
        if (isset($this->groupIds)) {
            $serializer->serializeList(self::$SCHEMA_GROUP_IDS, $this->groupIds, 0);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->groupNames)) {
            $serializer->serializeList(self::$SCHEMA_GROUP_NAMES, $this->groupNames, 2);
        }
        if (isset($this->filters)) {
            $serializer->serializeList(self::$SCHEMA_FILTERS, $this->filters, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->groupIds,
            1 => $this->dryRun,
            2 => $this->groupNames,
            3 => $this->filters,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->groupIds,
            $this->dryRun,
            $this->groupNames,
            $this->filters
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
