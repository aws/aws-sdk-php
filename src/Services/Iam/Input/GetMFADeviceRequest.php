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

final class GetMFADeviceRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#GetMFADeviceRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SERIAL_NUMBER;
    private static Schema $SCHEMA_USER_NAME;

    /**
     * @param ?string $serialNumber Serial number that uniquely identifies the MFA device. For this API, we only accept FIDO
     *        security key ARNs.
     * @param ?string $userName The friendly name identifying the user.
     */
    public function __construct(
        public readonly ?string $serialNumber = null,
        public readonly ?string $userName = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getMFADeviceRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SERIAL_NUMBER = $m[0];
        self::$SCHEMA_USER_NAME = $m[1];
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
        if (isset($this->serialNumber)) {
            $serializer->serializeString(self::$SCHEMA_SERIAL_NUMBER, $this->serialNumber, 0);
        }
        if (isset($this->userName)) {
            $serializer->serializeString(self::$SCHEMA_USER_NAME, $this->userName, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->serialNumber,
            1 => $this->userName,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->serialNumber,
            $this->userName
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
