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
 * The Autonomous System Number (ASN) and BYOIP CIDR association.
 */
final class Byoasn implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#Byoasn';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ASN;
    private static Schema $SCHEMA_IPAM_ID;
    private static Schema $SCHEMA_STATUS_MESSAGE;
    private static Schema $SCHEMA_STATE;

    public readonly ?AsnState $state;

    /**
     * @param ?string $asn A public 2-byte or 4-byte ASN.
     * @param ?string $ipamId An IPAM ID.
     * @param ?string $statusMessage The status message.
     * @param ?AsnState $state The provisioning state of the BYOASN.
     */
    public function __construct(
        public readonly ?string $asn = null,
        public readonly ?string $ipamId = null,
        public readonly ?string $statusMessage = null,
        AsnState|string|null $state = null
    ) {
        $this->state = $state === null || $state instanceof AsnState ? $state : AsnState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::byoasn();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ASN = $m[0];
        self::$SCHEMA_IPAM_ID = $m[1];
        self::$SCHEMA_STATUS_MESSAGE = $m[2];
        self::$SCHEMA_STATE = $m[3];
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
        if (isset($this->asn)) {
            $serializer->serializeString(self::$SCHEMA_ASN, $this->asn, 0);
        }
        if (isset($this->ipamId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_ID, $this->ipamId, 1);
        }
        if (isset($this->statusMessage)) {
            $serializer->serializeString(self::$SCHEMA_STATUS_MESSAGE, $this->statusMessage, 2);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->asn,
            1 => $this->ipamId,
            2 => $this->statusMessage,
            3 => $this->state,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->asn,
            $this->ipamId,
            $this->statusMessage,
            $this->state
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
