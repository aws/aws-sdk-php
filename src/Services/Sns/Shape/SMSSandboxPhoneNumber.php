<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sns\Shape;

use Aws\Services\Sns\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * A verified or pending destination phone number in the SMS sandbox. When you start using Amazon SNS to send SMS
 * messages, your Amazon Web Services account is in the SMS sandbox. The SMS sandbox provides a safe environment for you
 * to try Amazon SNS features without risking your reputation as an SMS sender. While your Amazon Web Services account
 * is in the SMS sandbox, you can use all of the features of Amazon SNS. However, you can send SMS messages only to
 * verified destination phone numbers. For more information, including how to move out of the sandbox to send messages
 * without restrictions, see SMS sandbox in the Amazon SNS Developer Guide.
 */
final class SMSSandboxPhoneNumber implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sns#SMSSandboxPhoneNumber';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PHONE_NUMBER;
    private static Schema $SCHEMA_STATUS;

    public readonly ?SMSSandboxPhoneNumberVerificationStatus $status;

    /**
     * @param ?string $phoneNumber The destination phone number.
     * @param ?SMSSandboxPhoneNumberVerificationStatus $status The destination phone number's verification status.
     */
    public function __construct(
        /** @sensitive */
        public readonly ?string $phoneNumber = null,
        SMSSandboxPhoneNumberVerificationStatus|string|null $status = null
    ) {
        $this->status = $status === null || $status instanceof SMSSandboxPhoneNumberVerificationStatus ? $status : SMSSandboxPhoneNumberVerificationStatus::fromValue($status);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::sMSSandboxPhoneNumber();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PHONE_NUMBER = $m[0];
        self::$SCHEMA_STATUS = $m[1];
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
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->phoneNumber,
            1 => $this->status,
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
            $this->status
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
