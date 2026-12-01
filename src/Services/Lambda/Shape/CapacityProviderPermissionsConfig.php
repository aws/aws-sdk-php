<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Configuration that specifies the permissions required for the capacity provider to manage compute resources.
 */
final class CapacityProviderPermissionsConfig implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#CapacityProviderPermissionsConfig';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAPACITY_PROVIDER_OPERATOR_ROLE_ARN;

    /**
     * @param ?string $capacityProviderOperatorRoleArn The ARN of the IAM role that the capacity provider uses to manage
     *        compute instances and other Amazon Web Services resources.
     */
    public function __construct(
        public readonly ?string $capacityProviderOperatorRoleArn = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::capacityProviderPermissionsConfig();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAPACITY_PROVIDER_OPERATOR_ROLE_ARN = $m[0];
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
        if (isset($this->capacityProviderOperatorRoleArn)) {
            $serializer->serializeString(self::$SCHEMA_CAPACITY_PROVIDER_OPERATOR_ROLE_ARN, $this->capacityProviderOperatorRoleArn, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->capacityProviderOperatorRoleArn,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->capacityProviderOperatorRoleArn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
