<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class ImportKeyPairResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ImportKeyPairResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_KEY_FINGERPRINT;
    private static Schema $SCHEMA_KEY_NAME;
    private static Schema $SCHEMA_KEY_PAIR_ID;
    private static Schema $SCHEMA_TAGS;

    /**
     * @param ?string $keyFingerprint For RSA key pairs, the key fingerprint is the MD5 public key fingerprint as specified
     *        in section 4 of RFC 4716. For ED25519 key pairs, the key fingerprint is the base64-encoded SHA-256 digest,
     * which is
     *        the default for OpenSSH, starting with OpenSSH 6.8.
     * @param ?string $keyName The key pair name that you provided.
     * @param ?string $keyPairId The ID of the resulting key pair.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $keyFingerprint = null,
        public readonly ?string $keyName = null,
        public readonly ?string $keyPairId = null,
        public readonly ?array $tags = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::importKeyPairResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_KEY_FINGERPRINT = $m[0];
        self::$SCHEMA_KEY_NAME = $m[1];
        self::$SCHEMA_KEY_PAIR_ID = $m[2];
        self::$SCHEMA_TAGS = $m[3];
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
        if (isset($this->keyFingerprint)) {
            $serializer->serializeString(self::$SCHEMA_KEY_FINGERPRINT, $this->keyFingerprint, 0);
        }
        if (isset($this->keyName)) {
            $serializer->serializeString(self::$SCHEMA_KEY_NAME, $this->keyName, 1);
        }
        if (isset($this->keyPairId)) {
            $serializer->serializeString(self::$SCHEMA_KEY_PAIR_ID, $this->keyPairId, 2);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->keyFingerprint,
            1 => $this->keyName,
            2 => $this->keyPairId,
            3 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->keyFingerprint,
            $this->keyName,
            $this->keyPairId,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
