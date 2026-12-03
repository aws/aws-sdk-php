<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * A request to change the warm-up attributes for a dedicated IP address. This operation is useful when you want to
 * resume the warm-up process for an existing IP address.
 */
final class PutDedicatedIpWarmupAttributesRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#PutDedicatedIpWarmupAttributesRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IP;
    private static Schema $SCHEMA_WARMUP_PERCENTAGE;

    /**
     * @param ?string $ip The dedicated IP address that you want to update the warm-up attributes for.
     * @param ?int $warmupPercentage The warm-up percentage that you want to associate with the dedicated IP address.
     */
    public function __construct(
        public readonly ?string $ip = null,
        public readonly ?int $warmupPercentage = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::putDedicatedIpWarmupAttributesRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IP = $m[0];
        self::$SCHEMA_WARMUP_PERCENTAGE = $m[1];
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
        if (isset($this->ip)) {
            $serializer->serializeString(self::$SCHEMA_IP, $this->ip, 0);
        }
        if (isset($this->warmupPercentage)) {
            $serializer->serializeInteger(self::$SCHEMA_WARMUP_PERCENTAGE, $this->warmupPercentage, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ip,
            1 => $this->warmupPercentage,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ip,
            $this->warmupPercentage
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
