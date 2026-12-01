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
final class CreateFleetResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateFleetResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FLEET_ID;
    private static Schema $SCHEMA_ERRORS;
    private static Schema $SCHEMA_INSTANCES;

    /**
     * @param ?string $fleetId The ID of the EC2 Fleet.
     * @param list<\Aws\Services\Ec2\Shape\CreateFleetError>|null $errors
     * @param list<\Aws\Services\Ec2\Shape\CreateFleetInstance>|null $instances
     */
    public function __construct(
        public readonly ?string $fleetId = null,
        public readonly ?array $errors = null,
        public readonly ?array $instances = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createFleetResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FLEET_ID = $m[0];
        self::$SCHEMA_ERRORS = $m[1];
        self::$SCHEMA_INSTANCES = $m[2];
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
        if (isset($this->fleetId)) {
            $serializer->serializeString(self::$SCHEMA_FLEET_ID, $this->fleetId, 0);
        }
        if (isset($this->errors)) {
            $serializer->serializeList(self::$SCHEMA_ERRORS, $this->errors, 1);
        }
        if (isset($this->instances)) {
            $serializer->serializeList(self::$SCHEMA_INSTANCES, $this->instances, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->fleetId,
            1 => $this->errors,
            2 => $this->instances,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->fleetId,
            $this->errors,
            $this->instances
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
