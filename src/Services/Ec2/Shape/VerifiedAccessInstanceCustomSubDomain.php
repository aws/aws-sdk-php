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
 * Describes a custom subdomain for a network CIDR endpoint for Verified Access.
 */
final class VerifiedAccessInstanceCustomSubDomain implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VerifiedAccessInstanceCustomSubDomain';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SUB_DOMAIN;
    private static Schema $SCHEMA_NAMESERVERS;

    /**
     * @param ?string $subDomain The subdomain.
     * @param list<string>|null $nameservers
     */
    public function __construct(
        public readonly ?string $subDomain = null,
        public readonly ?array $nameservers = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::verifiedAccessInstanceCustomSubDomain();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SUB_DOMAIN = $m[0];
        self::$SCHEMA_NAMESERVERS = $m[1];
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
        if (isset($this->subDomain)) {
            $serializer->serializeString(self::$SCHEMA_SUB_DOMAIN, $this->subDomain, 0);
        }
        if (isset($this->nameservers)) {
            $serializer->serializeList(self::$SCHEMA_NAMESERVERS, $this->nameservers, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->subDomain,
            1 => $this->nameservers,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->subDomain,
            $this->nameservers
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
