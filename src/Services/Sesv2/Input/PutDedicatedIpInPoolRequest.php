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
 * A request to move a dedicated IP address to a dedicated IP pool.
 */
final class PutDedicatedIpInPoolRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#PutDedicatedIpInPoolRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IP;
    private static Schema $SCHEMA_DESTINATION_POOL_NAME;

    /**
     * @param ?string $ip The IP address that you want to move to the dedicated IP pool. The value you specify has to be a
     *        dedicated IP address that's associated with your Amazon Web Services account.
     * @param ?string $destinationPoolName The name of the IP pool that you want to add the dedicated IP address to. You
     *        have to specify an IP pool that already exists.
     */
    public function __construct(
        public readonly ?string $ip = null,
        public readonly ?string $destinationPoolName = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::putDedicatedIpInPoolRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IP = $m[0];
        self::$SCHEMA_DESTINATION_POOL_NAME = $m[1];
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
        if (isset($this->destinationPoolName)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_POOL_NAME, $this->destinationPoolName, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ip,
            1 => $this->destinationPoolName,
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
            $this->destinationPoolName
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
