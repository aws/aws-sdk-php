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

final class DescribeAddressesRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DescribeAddressesRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PUBLIC_IPS;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_FILTERS;
    private static Schema $SCHEMA_ALLOCATION_IDS;

    /**
     * @param list<string>|null $publicIps
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param list<\Aws\Services\Ec2\Shape\Filter>|null $filters
     * @param list<string>|null $allocationIds
     */
    public function __construct(
        public readonly ?array $publicIps = null,
        public readonly ?bool $dryRun = null,
        public readonly ?array $filters = null,
        public readonly ?array $allocationIds = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::describeAddressesRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PUBLIC_IPS = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_FILTERS = $m[2];
        self::$SCHEMA_ALLOCATION_IDS = $m[3];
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
        if (isset($this->publicIps)) {
            $serializer->serializeList(self::$SCHEMA_PUBLIC_IPS, $this->publicIps, 0);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->filters)) {
            $serializer->serializeList(self::$SCHEMA_FILTERS, $this->filters, 2);
        }
        if (isset($this->allocationIds)) {
            $serializer->serializeList(self::$SCHEMA_ALLOCATION_IDS, $this->allocationIds, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->publicIps,
            1 => $this->dryRun,
            2 => $this->filters,
            3 => $this->allocationIds,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->publicIps,
            $this->dryRun,
            $this->filters,
            $this->allocationIds
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
