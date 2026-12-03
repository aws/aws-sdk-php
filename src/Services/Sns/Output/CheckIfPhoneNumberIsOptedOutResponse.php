<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sns\Output;

use Aws\Services\Sns\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * The response from the CheckIfPhoneNumberIsOptedOut action.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class CheckIfPhoneNumberIsOptedOutResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sns#CheckIfPhoneNumberIsOptedOutResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IS_OPTED_OUT;

    public readonly bool $isOptedOut;

    /**
     * @param ?bool $isOptedOut Indicates whether the phone number is opted out: true – The phone number is opted out,
     *        meaning you cannot publish SMS messages to it. false – The phone number is opted in, meaning you can publish
     * SMS
     *        messages to it.
     */
    public function __construct(
        ?bool $isOptedOut = null
    ) {
        $this->isOptedOut = $isOptedOut ?? false;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::checkIfPhoneNumberIsOptedOutResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IS_OPTED_OUT = $m[0];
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
        $serializer->serializeBoolean(self::$SCHEMA_IS_OPTED_OUT, $this->isOptedOut, 0);
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->isOptedOut,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->isOptedOut
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
