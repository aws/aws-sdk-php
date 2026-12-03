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
 * An object that contains information about the start of authority (SOA) record associated with the identity.
 */
final class SOARecord implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#SOARecord';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SERIAL_NUMBER;
    private static Schema $SCHEMA_PRIMARY_NAME_SERVER;
    private static Schema $SCHEMA_ADMIN_EMAIL;

    public readonly int $serialNumber;

    /**
     * @param ?int $serialNumber Serial number from the SOA record.
     * @param ?string $primaryNameServer Primary name server specified in the SOA record.
     * @param ?string $adminEmail Administrative contact email from the SOA record.
     */
    public function __construct(
        ?int $serialNumber = null,
        public readonly ?string $primaryNameServer = null,
        public readonly ?string $adminEmail = null
    ) {
        $this->serialNumber = $serialNumber ?? 0;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::sOARecord();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SERIAL_NUMBER = $m[0];
        self::$SCHEMA_PRIMARY_NAME_SERVER = $m[1];
        self::$SCHEMA_ADMIN_EMAIL = $m[2];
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
        $serializer->serializeInteger(self::$SCHEMA_SERIAL_NUMBER, $this->serialNumber, 0);
        if (isset($this->primaryNameServer)) {
            $serializer->serializeString(self::$SCHEMA_PRIMARY_NAME_SERVER, $this->primaryNameServer, 1);
        }
        if (isset($this->adminEmail)) {
            $serializer->serializeString(self::$SCHEMA_ADMIN_EMAIL, $this->adminEmail, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->serialNumber,
            1 => $this->primaryNameServer,
            2 => $this->adminEmail,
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
            $this->primaryNameServer,
            $this->adminEmail
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
