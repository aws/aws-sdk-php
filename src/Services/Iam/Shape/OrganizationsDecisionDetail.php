<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Shape;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Contains information about the effect that Organizations has on a policy simulation.
 */
final class OrganizationsDecisionDetail implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#OrganizationsDecisionDetail';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ALLOWED_BY_ORGANIZATIONS;

    public readonly bool $allowedByOrganizations;

    /**
     * @param ?bool $allowedByOrganizations Specifies whether the simulated operation is allowed by the Organizations
     *        service control policies that impact the simulated user's account.
     */
    public function __construct(
        ?bool $allowedByOrganizations = null
    ) {
        $this->allowedByOrganizations = $allowedByOrganizations ?? false;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::organizationsDecisionDetail();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ALLOWED_BY_ORGANIZATIONS = $m[0];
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
        $serializer->serializeBoolean(self::$SCHEMA_ALLOWED_BY_ORGANIZATIONS, $this->allowedByOrganizations, 0);
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->allowedByOrganizations,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->allowedByOrganizations
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
