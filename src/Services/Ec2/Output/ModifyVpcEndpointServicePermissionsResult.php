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
final class ModifyVpcEndpointServicePermissionsResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyVpcEndpointServicePermissionsResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ADDED_PRINCIPALS;
    private static Schema $SCHEMA_RETURN_VALUE;

    /**
     * @param list<\Aws\Services\Ec2\Shape\AddedPrincipal>|null $addedPrincipals
     * @param ?bool $returnValue Returns true if the request succeeds; otherwise, it returns an error.
     */
    public function __construct(
        public readonly ?array $addedPrincipals = null,
        public readonly ?bool $returnValue = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyVpcEndpointServicePermissionsResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ADDED_PRINCIPALS = $m[0];
        self::$SCHEMA_RETURN_VALUE = $m[1];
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
        if (isset($this->addedPrincipals)) {
            $serializer->serializeList(self::$SCHEMA_ADDED_PRINCIPALS, $this->addedPrincipals, 0);
        }
        if (isset($this->returnValue)) {
            $serializer->serializeBoolean(self::$SCHEMA_RETURN_VALUE, $this->returnValue, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->addedPrincipals,
            1 => $this->returnValue,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->addedPrincipals,
            $this->returnValue
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
