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
 * Specifies an additional key exchange round for the VPN tunnel, as defined in RFC 9370.
 */
final class VpnAdditionalKeyExchangeRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VpnAdditionalKeyExchangeRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ADDITIONAL_KEY_EXCHANGE_ROUND;
    private static Schema $SCHEMA_KEY_EXCHANGE_METHODS;
    private static Schema $SCHEMA_REQUIREMENT;

    public readonly ?AdditionalKeyExchangeRequirement $requirement;

    /**
     * @param ?int $additionalKeyExchangeRound The additional key exchange round number. Valid range: Minimum value of 1.
     *        Maximum value of 7.
     * @param list<\Aws\Services\Ec2\Shape\AdditionalKeyExchangeMethodsRequestListValue>|null $keyExchangeMethods
     * @param ?AdditionalKeyExchangeRequirement $requirement Indicates whether this round is mandatory. If required, the
     *        tunnel isn't established unless the customer gateway device negotiates this round. If optional, the round is
     *        negotiated only if the customer gateway device supports it. Valid values: required | optional Default:
     * required
     */
    public function __construct(
        public readonly ?int $additionalKeyExchangeRound = null,
        public readonly ?array $keyExchangeMethods = null,
        AdditionalKeyExchangeRequirement|string|null $requirement = null
    ) {
        $this->requirement = $requirement === null || $requirement instanceof AdditionalKeyExchangeRequirement ? $requirement : AdditionalKeyExchangeRequirement::fromValue($requirement);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::vpnAdditionalKeyExchangeRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ADDITIONAL_KEY_EXCHANGE_ROUND = $m[0];
        self::$SCHEMA_KEY_EXCHANGE_METHODS = $m[1];
        self::$SCHEMA_REQUIREMENT = $m[2];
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
        if (isset($this->additionalKeyExchangeRound)) {
            $serializer->serializeInteger(self::$SCHEMA_ADDITIONAL_KEY_EXCHANGE_ROUND, $this->additionalKeyExchangeRound, 0);
        }
        if (isset($this->keyExchangeMethods)) {
            $serializer->serializeList(self::$SCHEMA_KEY_EXCHANGE_METHODS, $this->keyExchangeMethods, 1);
        }
        if (isset($this->requirement)) {
            $serializer->serializeString(self::$SCHEMA_REQUIREMENT, $this->requirement->value, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->additionalKeyExchangeRound,
            1 => $this->keyExchangeMethods,
            2 => $this->requirement,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->additionalKeyExchangeRound,
            $this->keyExchangeMethods,
            $this->requirement
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
