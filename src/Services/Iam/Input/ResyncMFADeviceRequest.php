<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Input;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ResyncMFADeviceRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#ResyncMFADeviceRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_USER_NAME;
    private static Schema $SCHEMA_SERIAL_NUMBER;
    private static Schema $SCHEMA_AUTHENTICATION_CODE1;
    private static Schema $SCHEMA_AUTHENTICATION_CODE2;

    /**
     * @param ?string $userName The name of the user whose MFA device you want to resynchronize. This parameter allows
     *        (through its regex pattern) a string of characters consisting of upper and lowercase alphanumeric characters
     * with no
     *        spaces. You can also include any of the following characters: _+=,.@-
     * @param ?string $serialNumber Serial number that uniquely identifies the MFA device. This parameter allows (through
     *        its regex pattern) a string of characters consisting of upper and lowercase alphanumeric characters with no
     * spaces.
     *        You can also include any of the following characters: _+=,.@-
     * @param ?string $authenticationCode1 An authentication code emitted by the device. The format for this parameter is a
     *        sequence of six digits.
     * @param ?string $authenticationCode2 A subsequent authentication code emitted by the device. The format for this
     *        parameter is a sequence of six digits.
     */
    public function __construct(
        public readonly ?string $userName = null,
        public readonly ?string $serialNumber = null,
        public readonly ?string $authenticationCode1 = null,
        public readonly ?string $authenticationCode2 = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::resyncMFADeviceRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_USER_NAME = $m[0];
        self::$SCHEMA_SERIAL_NUMBER = $m[1];
        self::$SCHEMA_AUTHENTICATION_CODE1 = $m[2];
        self::$SCHEMA_AUTHENTICATION_CODE2 = $m[3];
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
        if (isset($this->userName)) {
            $serializer->serializeString(self::$SCHEMA_USER_NAME, $this->userName, 0);
        }
        if (isset($this->serialNumber)) {
            $serializer->serializeString(self::$SCHEMA_SERIAL_NUMBER, $this->serialNumber, 1);
        }
        if (isset($this->authenticationCode1)) {
            $serializer->serializeString(self::$SCHEMA_AUTHENTICATION_CODE1, $this->authenticationCode1, 2);
        }
        if (isset($this->authenticationCode2)) {
            $serializer->serializeString(self::$SCHEMA_AUTHENTICATION_CODE2, $this->authenticationCode2, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->userName,
            1 => $this->serialNumber,
            2 => $this->authenticationCode1,
            3 => $this->authenticationCode2,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->userName,
            $this->serialNumber,
            $this->authenticationCode1,
            $this->authenticationCode2
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
