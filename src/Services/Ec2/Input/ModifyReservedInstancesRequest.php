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
 * Contains the parameters for ModifyReservedInstances.
 */
final class ModifyReservedInstancesRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyReservedInstancesRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RESERVED_INSTANCES_IDS;
    private static Schema $SCHEMA_TARGET_CONFIGURATIONS;
    private static Schema $SCHEMA_CLIENT_TOKEN;

    /**
     * @param list<string>|null $reservedInstancesIds
     * @param list<\Aws\Services\Ec2\Shape\ReservedInstancesConfiguration>|null $targetConfigurations
     * @param ?string $clientToken A unique, case-sensitive token you provide to ensure idempotency of your modification
     *        request. For more information, see Ensuring Idempotency.
     */
    public function __construct(
        public readonly ?array $reservedInstancesIds = null,
        public readonly ?array $targetConfigurations = null,
        public readonly ?string $clientToken = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyReservedInstancesRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RESERVED_INSTANCES_IDS = $m[0];
        self::$SCHEMA_TARGET_CONFIGURATIONS = $m[1];
        self::$SCHEMA_CLIENT_TOKEN = $m[2];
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
        if (isset($this->reservedInstancesIds)) {
            $serializer->serializeList(self::$SCHEMA_RESERVED_INSTANCES_IDS, $this->reservedInstancesIds, 0);
        }
        if (isset($this->targetConfigurations)) {
            $serializer->serializeList(self::$SCHEMA_TARGET_CONFIGURATIONS, $this->targetConfigurations, 1);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->reservedInstancesIds,
            1 => $this->targetConfigurations,
            2 => $this->clientToken,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->reservedInstancesIds,
            $this->targetConfigurations,
            $this->clientToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
