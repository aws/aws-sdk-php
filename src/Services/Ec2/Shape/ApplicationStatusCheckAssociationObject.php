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
 * Information about an application status check association. Each item in the associationSet of a
 * DescribeApplicationStatusCheckAssociations response is of this type.
 */
final class ApplicationStatusCheckAssociationObject implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ApplicationStatusCheckAssociationObject';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_APPLICATION_STATUS_CHECK_ID;
    private static Schema $SCHEMA_ASSOCIATION_TYPE;
    private static Schema $SCHEMA_KEY;
    private static Schema $SCHEMA_VALUE;

    public readonly ?AssociationTypeEnum $associationType;

    /**
     * @param ?string $applicationStatusCheckId The ID of the application status check.
     * @param ?AssociationTypeEnum $associationType The type of target that the application status check is associated with.
     *        Possible values: tag – The check applies to current and future instances with a matching tag key-value pair.
     *        instance-id – The check applies to a specific instance.
     * @param ?string $key The key for the association. This value is present only for tag-based associations, where it
     *        contains the tag key. For instance-based associations, this value is absent.
     * @param ?string $value The value for the association target. For tag-based associations, this is the tag value. For
     *        instance-based associations, this is the instance ID (for example, i-0123456789abcdef0).
     */
    public function __construct(
        public readonly ?string $applicationStatusCheckId = null,
        AssociationTypeEnum|string|null $associationType = null,
        public readonly ?string $key = null,
        public readonly ?string $value = null
    ) {
        $this->associationType = $associationType === null || $associationType instanceof AssociationTypeEnum ? $associationType : AssociationTypeEnum::fromValue($associationType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::applicationStatusCheckAssociationObject();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_APPLICATION_STATUS_CHECK_ID = $m[0];
        self::$SCHEMA_ASSOCIATION_TYPE = $m[1];
        self::$SCHEMA_KEY = $m[2];
        self::$SCHEMA_VALUE = $m[3];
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
            $serializer->serializeString(self::$SCHEMA_ASSOCIATION_TYPE, $this->associationType->value, 1);
        }
        if (isset($this->key)) {
            $serializer->serializeString(self::$SCHEMA_KEY, $this->key, 2);
        }
        if (isset($this->value)) {
            $serializer->serializeString(self::$SCHEMA_VALUE, $this->value, 3);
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
            2 => $this->key,
            3 => $this->value,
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
            $this->key,
            $this->value
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
