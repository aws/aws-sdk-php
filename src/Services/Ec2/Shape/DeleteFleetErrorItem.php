<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Describes an EC2 Fleet that was not successfully deleted.
 */
final class DeleteFleetErrorItem implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DeleteFleetErrorItem';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ERROR;
    private static Schema $SCHEMA_FLEET_ID;

    /**
     * @param ?DeleteFleetError $error The error.
     * @param ?string $fleetId The ID of the EC2 Fleet.
     */
    public function __construct(
        public readonly ?DeleteFleetError $error = null,
        public readonly ?string $fleetId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::deleteFleetErrorItem();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ERROR = $m[0];
        self::$SCHEMA_FLEET_ID = $m[1];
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
        if (isset($this->error)) {
            $serializer->serializeStruct(self::$SCHEMA_ERROR, $this->error, 0);
        }
        if (isset($this->fleetId)) {
            $serializer->serializeString(self::$SCHEMA_FLEET_ID, $this->fleetId, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->error,
            1 => $this->fleetId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->error,
            $this->fleetId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
