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
 * Describes an unsuccessful application status check association.
 */
final class UnsuccessfulAssociationResponseObject implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#UnsuccessfulAssociationResponseObject';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_APPLICATION_STATUS_CHECK_ID;
    private static Schema $SCHEMA_ASSOCIATION_TYPE;
    private static Schema $SCHEMA_ASSOCIATION_VALUE;
    private static Schema $SCHEMA_REASON;

    /**
     * @param ?string $applicationStatusCheckId The ID of the application status check.
     * @param ?string $associationType The type of association. Valid values: EC2TAG and INSTANCE_ID.
     * @param ?string $associationValue The association value. For EC2TAG, the value is formatted as key=value. For
     *        INSTANCE_ID, the value is the instance ID.
     * @param ?string $reason The reason the association failed.
     */
    public function __construct(
        public readonly ?string $applicationStatusCheckId = null,
        public readonly ?string $associationType = null,
        public readonly ?string $associationValue = null,
        public readonly ?string $reason = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::unsuccessfulAssociationResponseObject();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_APPLICATION_STATUS_CHECK_ID = $m[0];
        self::$SCHEMA_ASSOCIATION_TYPE = $m[1];
        self::$SCHEMA_ASSOCIATION_VALUE = $m[2];
        self::$SCHEMA_REASON = $m[3];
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
        if (isset($this->applicationStatusCheckId)) {
            $serializer->serializeString(self::$SCHEMA_APPLICATION_STATUS_CHECK_ID, $this->applicationStatusCheckId, 0);
        }
        if (isset($this->associationType)) {
            $serializer->serializeString(self::$SCHEMA_ASSOCIATION_TYPE, $this->associationType, 1);
        }
        if (isset($this->associationValue)) {
            $serializer->serializeString(self::$SCHEMA_ASSOCIATION_VALUE, $this->associationValue, 2);
        }
        if (isset($this->reason)) {
            $serializer->serializeString(self::$SCHEMA_REASON, $this->reason, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->applicationStatusCheckId,
            1 => $this->associationType,
            2 => $this->associationValue,
            3 => $this->reason,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->applicationStatusCheckId,
            $this->associationType,
            $this->associationValue,
            $this->reason
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
