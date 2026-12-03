<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sns\Input;

use Aws\Services\Sns\Schemas;
use Aws\Services\Sns\Shape\LanguageCodeString;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

final class CreateSMSSandboxPhoneNumberInput implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sns#CreateSMSSandboxPhoneNumberInput';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PHONE_NUMBER;
    private static Schema $SCHEMA_LANGUAGE_CODE;

    public readonly ?LanguageCodeString $languageCode;

    /**
     * @param ?string $phoneNumber The destination phone number to verify. On verification, Amazon SNS adds this phone
     *        number to the list of verified phone numbers that you can send SMS messages to.
     * @param ?LanguageCodeString $languageCode The language to use for sending the OTP. The default value is en-US.
     */
    public function __construct(
        /** @sensitive */
        public readonly ?string $phoneNumber = null,
        LanguageCodeString|string|null $languageCode = null
    ) {
        $this->languageCode = $languageCode === null || $languageCode instanceof LanguageCodeString ? $languageCode : LanguageCodeString::fromValue($languageCode);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createSMSSandboxPhoneNumberInput();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PHONE_NUMBER = $m[0];
        self::$SCHEMA_LANGUAGE_CODE = $m[1];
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
        if (isset($this->phoneNumber)) {
            $serializer->serializeString(self::$SCHEMA_PHONE_NUMBER, $this->phoneNumber, 0);
        }
        if (isset($this->languageCode)) {
            $serializer->serializeString(self::$SCHEMA_LANGUAGE_CODE, $this->languageCode->value, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->phoneNumber,
            1 => $this->languageCode,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->phoneNumber,
            $this->languageCode
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
