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
 * Contains the key hashes that are associated with a SAML identity provider issuer. This data type is used as a
 * response element in the GetSAMLProvider operation.
 */
final class SAMLKeyHashEntry implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#SAMLKeyHashEntry';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ISSUER_URL;
    private static Schema $SCHEMA_KEY_HASHES;

    /**
     * @param ?string $issuerURL The issuer URL of the SAML identity provider that the key hashes are associated with.
     * @param list<string>|null $keyHashes
     */
    public function __construct(
        public readonly ?string $issuerURL = null,
        public readonly ?array $keyHashes = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::sAMLKeyHashEntry();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ISSUER_URL = $m[0];
        self::$SCHEMA_KEY_HASHES = $m[1];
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
        if (isset($this->issuerURL)) {
            $serializer->serializeString(self::$SCHEMA_ISSUER_URL, $this->issuerURL, 0);
        }
        if (isset($this->keyHashes)) {
            $serializer->serializeList(self::$SCHEMA_KEY_HASHES, $this->keyHashes, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->issuerURL,
            1 => $this->keyHashes,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->issuerURL,
            $this->keyHashes
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
