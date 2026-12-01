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

final class DescribeKeyPairsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DescribeKeyPairsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_KEY_NAMES;
    private static Schema $SCHEMA_KEY_PAIR_IDS;
    private static Schema $SCHEMA_INCLUDE_PUBLIC_KEY;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_FILTERS;

    /**
     * @param list<string>|null $keyNames
     * @param list<string>|null $keyPairIds
     * @param ?bool $includePublicKey If true, the public key material is included in the response. Default: false
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param list<\Aws\Services\Ec2\Shape\Filter>|null $filters
     */
    public function __construct(
        public readonly ?array $keyNames = null,
        public readonly ?array $keyPairIds = null,
        public readonly ?bool $includePublicKey = null,
        public readonly ?bool $dryRun = null,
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
        $s = Schemas::describeKeyPairsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_KEY_NAMES = $m[0];
        self::$SCHEMA_KEY_PAIR_IDS = $m[1];
        self::$SCHEMA_INCLUDE_PUBLIC_KEY = $m[2];
        self::$SCHEMA_DRY_RUN = $m[3];
        self::$SCHEMA_FILTERS = $m[4];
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
        if (isset($this->keyNames)) {
            $serializer->serializeList(self::$SCHEMA_KEY_NAMES, $this->keyNames, 0);
        }
        if (isset($this->keyPairIds)) {
            $serializer->serializeList(self::$SCHEMA_KEY_PAIR_IDS, $this->keyPairIds, 1);
        }
        if (isset($this->includePublicKey)) {
            $serializer->serializeBoolean(self::$SCHEMA_INCLUDE_PUBLIC_KEY, $this->includePublicKey, 2);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 3);
        }
        if (isset($this->filters)) {
            $serializer->serializeList(self::$SCHEMA_FILTERS, $this->filters, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->keyNames,
            1 => $this->keyPairIds,
            2 => $this->includePublicKey,
            3 => $this->dryRun,
            4 => $this->filters,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->keyNames,
            $this->keyPairIds,
            $this->includePublicKey,
            $this->dryRun,
            $this->filters
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
