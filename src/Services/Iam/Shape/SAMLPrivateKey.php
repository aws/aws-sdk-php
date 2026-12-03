<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Shape;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Contains the private keys for the SAML provider. This data type is used as a response element in the GetSAMLProvider
 * operation.
 */
final class SAMLPrivateKey implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#SAMLPrivateKey';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_KEY_ID;
    private static Schema $SCHEMA_TIMESTAMP;

    /**
     * @param ?string $keyId The unique identifier for the SAML private key.
     * @param ?float $timestamp The date and time, in ISO 8601 date-time format, when the private key was uploaded.
     */
    public function __construct(
        public readonly ?string $keyId = null,
        public readonly ?float $timestamp = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::sAMLPrivateKey();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_KEY_ID = $m[0];
        self::$SCHEMA_TIMESTAMP = $m[1];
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
        if (isset($this->keyId)) {
            $serializer->serializeString(self::$SCHEMA_KEY_ID, $this->keyId, 0);
        }
        if (isset($this->timestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_TIMESTAMP, $this->timestamp, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->keyId,
            1 => $this->timestamp,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->keyId,
            $this->timestamp
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
