<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\AwsOrganizationsFeature;
use Aws\Services\Ec2\Shape\AwsOrganizationsFeatureStateValue;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class GetAwsOrganizationsFeatureStateResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#GetAwsOrganizationsFeatureStateResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FEATURE;
    private static Schema $SCHEMA_STATE;

    public readonly ?AwsOrganizationsFeature $feature;
    public readonly ?AwsOrganizationsFeatureStateValue $state;

    /**
     * @param ?AwsOrganizationsFeature $feature The feature whose state is returned.
     * @param ?AwsOrganizationsFeatureStateValue $state The state of the feature in the specified Amazon Web Services
     *        Region.
     */
    public function __construct(
        AwsOrganizationsFeature|string|null $feature = null,
        AwsOrganizationsFeatureStateValue|string|null $state = null
    ) {
        $this->feature = $feature === null || $feature instanceof AwsOrganizationsFeature ? $feature : AwsOrganizationsFeature::fromValue($feature);
        $this->state = $state === null || $state instanceof AwsOrganizationsFeatureStateValue ? $state : AwsOrganizationsFeatureStateValue::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getAwsOrganizationsFeatureStateResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FEATURE = $m[0];
        self::$SCHEMA_STATE = $m[1];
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
        if (isset($this->feature)) {
            $serializer->serializeString(self::$SCHEMA_FEATURE, $this->feature->value, 0);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->feature,
            1 => $this->state,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->feature,
            $this->state
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
