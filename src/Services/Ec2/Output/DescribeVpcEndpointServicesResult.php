<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class DescribeVpcEndpointServicesResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DescribeVpcEndpointServicesResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SERVICE_NAMES;
    private static Schema $SCHEMA_SERVICE_DETAILS;
    private static Schema $SCHEMA_NEXT_TOKEN;

    /**
     * @param list<string>|null $serviceNames
     * @param list<\Aws\Services\Ec2\Shape\ServiceDetail>|null $serviceDetails
     * @param ?string $nextToken The token to use when requesting the next set of items. If there are no additional items to
     *        return, the string is empty.
     */
    public function __construct(
        public readonly ?array $serviceNames = null,
        public readonly ?array $serviceDetails = null,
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
        $s = Schemas::describeVpcEndpointServicesResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SERVICE_NAMES = $m[0];
        self::$SCHEMA_SERVICE_DETAILS = $m[1];
        self::$SCHEMA_NEXT_TOKEN = $m[2];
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
        if (isset($this->serviceNames)) {
            $serializer->serializeList(self::$SCHEMA_SERVICE_NAMES, $this->serviceNames, 0);
        }
        if (isset($this->serviceDetails)) {
            $serializer->serializeList(self::$SCHEMA_SERVICE_DETAILS, $this->serviceDetails, 1);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->serviceNames,
            1 => $this->serviceDetails,
            2 => $this->nextToken,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->serviceNames,
            $this->serviceDetails,
            $this->nextToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
