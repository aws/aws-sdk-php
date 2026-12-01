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
 * Describes whether the resource is managed by a service provider and, if so, describes the service provider that
 * manages it.
 */
final class OperatorResponse implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#OperatorResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_MANAGED;
    private static Schema $SCHEMA_PRINCIPAL;
    private static Schema $SCHEMA_HIDDEN_BY_DEFAULT;

    /**
     * @param ?bool $managed If true, the resource is managed by a service provider.
     * @param ?string $principal If managed is true, then the principal is returned. The principal is the service provider
     *        that manages the resource.
     * @param ?bool $hiddenByDefault If true, the resource is hidden by default based on the managed resource visibility
     *        settings for the account.
     */
    public function __construct(
        public readonly ?bool $managed = null,
        public readonly ?string $principal = null,
        public readonly ?bool $hiddenByDefault = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::operatorResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_MANAGED = $m[0];
        self::$SCHEMA_PRINCIPAL = $m[1];
        self::$SCHEMA_HIDDEN_BY_DEFAULT = $m[2];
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
        if (isset($this->managed)) {
            $serializer->serializeBoolean(self::$SCHEMA_MANAGED, $this->managed, 0);
        }
        if (isset($this->principal)) {
            $serializer->serializeString(self::$SCHEMA_PRINCIPAL, $this->principal, 1);
        }
        if (isset($this->hiddenByDefault)) {
            $serializer->serializeBoolean(self::$SCHEMA_HIDDEN_BY_DEFAULT, $this->hiddenByDefault, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->managed,
            1 => $this->principal,
            2 => $this->hiddenByDefault,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->managed,
            $this->principal,
            $this->hiddenByDefault
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
