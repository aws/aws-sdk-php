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
 * Describes an additional key exchange round negotiated for an active VPN tunnel.
 */
final class ActiveVpnTunnelAdditionalKeyExchange implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ActiveVpnTunnelAdditionalKeyExchange';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ADDITIONAL_KEY_EXCHANGE_ROUND;
    private static Schema $SCHEMA_KEY_EXCHANGE_METHOD;

    /**
     * @param ?int $additionalKeyExchangeRound The additional key exchange round number.
     * @param ?int $keyExchangeMethod The key exchange method number negotiated for this round.
     */
    public function __construct(
        public readonly ?int $additionalKeyExchangeRound = null,
        public readonly ?int $keyExchangeMethod = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::activeVpnTunnelAdditionalKeyExchange();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ADDITIONAL_KEY_EXCHANGE_ROUND = $m[0];
        self::$SCHEMA_KEY_EXCHANGE_METHOD = $m[1];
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
        if (isset($this->keyExchangeMethod)) {
            $serializer->serializeInteger(self::$SCHEMA_KEY_EXCHANGE_METHOD, $this->keyExchangeMethod, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->additionalKeyExchangeRound,
            1 => $this->keyExchangeMethod,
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
            $this->keyExchangeMethod
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
