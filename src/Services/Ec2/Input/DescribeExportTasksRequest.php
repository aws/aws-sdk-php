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

final class DescribeExportTasksRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DescribeExportTasksRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FILTERS;
    private static Schema $SCHEMA_EXPORT_TASK_IDS;

    /**
     * @param list<\Aws\Services\Ec2\Shape\Filter>|null $filters
     * @param list<string>|null $exportTaskIds
     */
    public function __construct(
        public readonly ?array $filters = null,
        public readonly ?array $exportTaskIds = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::describeExportTasksRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FILTERS = $m[0];
        self::$SCHEMA_EXPORT_TASK_IDS = $m[1];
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
        if (isset($this->filters)) {
            $serializer->serializeList(self::$SCHEMA_FILTERS, $this->filters, 0);
        }
        if (isset($this->exportTaskIds)) {
            $serializer->serializeList(self::$SCHEMA_EXPORT_TASK_IDS, $this->exportTaskIds, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->filters,
            1 => $this->exportTaskIds,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->filters,
            $this->exportTaskIds
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
