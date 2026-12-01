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
 * Information about the private DNS name for the service endpoint.
 */
final class PrivateDnsNameConfiguration implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#PrivateDnsNameConfiguration';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_TYPE;
    private static Schema $SCHEMA_VALUE;
    private static Schema $SCHEMA_NAME;

    public readonly ?DnsNameState $state;

    /**
     * @param ?DnsNameState $state The verification state of the VPC endpoint service. Consumers of the endpoint service can
     *        use the private name only when the state is verified.
     * @param ?string $type The endpoint service verification type, for example TXT.
     * @param ?string $value The value the service provider adds to the private DNS name domain record before verification.
     * @param ?string $name The name of the record subdomain the service provider needs to create. The service provider adds
     *        the value text to the name.
     */
    public function __construct(
        DnsNameState|string|null $state = null,
        public readonly ?string $type = null,
        public readonly ?string $value = null,
        public readonly ?string $name = null
    ) {
        $this->state = $state === null || $state instanceof DnsNameState ? $state : DnsNameState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::privateDnsNameConfiguration();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_STATE = $m[0];
        self::$SCHEMA_TYPE = $m[1];
        self::$SCHEMA_VALUE = $m[2];
        self::$SCHEMA_NAME = $m[3];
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
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 0);
        }
        if (isset($this->type)) {
            $serializer->serializeString(self::$SCHEMA_TYPE, $this->type, 1);
        }
        if (isset($this->value)) {
            $serializer->serializeString(self::$SCHEMA_VALUE, $this->value, 2);
        }
        if (isset($this->name)) {
            $serializer->serializeString(self::$SCHEMA_NAME, $this->name, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->state,
            1 => $this->type,
            2 => $this->value,
            3 => $this->name,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->state,
            $this->type,
            $this->value,
            $this->name
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
