<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * An object that describes the recipients for an email. Amazon SES does not support the SMTPUTF8 extension, as
 * described in RFC6531. For this reason, the local part of a destination email address (the part of the email address
 * that precedes the @ sign) may only contain 7-bit ASCII characters. If the domain part of an address (the part after
 * the @ sign) contains non-ASCII characters, they must be encoded using Punycode, as described in RFC3492.
 */
final class Destination implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#Destination';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TO_ADDRESSES;
    private static Schema $SCHEMA_CC_ADDRESSES;
    private static Schema $SCHEMA_BCC_ADDRESSES;

    /**
     * @param list<string>|null $toAddresses
     * @param list<string>|null $ccAddresses
     * @param list<string>|null $bccAddresses
     */
    public function __construct(
        public readonly ?array $toAddresses = null,
        public readonly ?array $ccAddresses = null,
        public readonly ?array $bccAddresses = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::destination();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TO_ADDRESSES = $m[0];
        self::$SCHEMA_CC_ADDRESSES = $m[1];
        self::$SCHEMA_BCC_ADDRESSES = $m[2];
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
        if (isset($this->toAddresses)) {
            $serializer->serializeList(self::$SCHEMA_TO_ADDRESSES, $this->toAddresses, 0);
        }
        if (isset($this->ccAddresses)) {
            $serializer->serializeList(self::$SCHEMA_CC_ADDRESSES, $this->ccAddresses, 1);
        }
        if (isset($this->bccAddresses)) {
            $serializer->serializeList(self::$SCHEMA_BCC_ADDRESSES, $this->bccAddresses, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->toAddresses,
            1 => $this->ccAddresses,
            2 => $this->bccAddresses,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->toAddresses,
            $this->ccAddresses,
            $this->bccAddresses
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
