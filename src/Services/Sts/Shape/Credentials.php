<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Shape;

use Aws\Services\Sts\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * Amazon Web Services credentials for API authentication.
 */
final class Credentials implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sts#Credentials';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ACCESS_KEY_ID;
    private static Schema $SCHEMA_SECRET_ACCESS_KEY;
    private static Schema $SCHEMA_SESSION_TOKEN;
    private static Schema $SCHEMA_EXPIRATION;

    /**
     * @param ?string $accessKeyId The access key ID that identifies the temporary security credentials.
     * @param ?string $secretAccessKey The secret access key that can be used to sign requests.
     * @param ?string $sessionToken The token that users must pass to the service API to use the temporary credentials.
     * @param ?float $expiration The date on which the current credentials expire.
     */
    public function __construct(
        public readonly ?string $accessKeyId = null,
        /** @sensitive */
        public readonly ?string $secretAccessKey = null,
        public readonly ?string $sessionToken = null,
        public readonly ?float $expiration = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::credentials();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ACCESS_KEY_ID = $m[0];
        self::$SCHEMA_SECRET_ACCESS_KEY = $m[1];
        self::$SCHEMA_SESSION_TOKEN = $m[2];
        self::$SCHEMA_EXPIRATION = $m[3];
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
        if (isset($this->accessKeyId)) {
            $serializer->serializeString(self::$SCHEMA_ACCESS_KEY_ID, $this->accessKeyId, 0);
        }
        if (isset($this->secretAccessKey)) {
            $serializer->serializeString(self::$SCHEMA_SECRET_ACCESS_KEY, $this->secretAccessKey, 1);
        }
        if (isset($this->sessionToken)) {
            $serializer->serializeString(self::$SCHEMA_SESSION_TOKEN, $this->sessionToken, 2);
        }
        if (isset($this->expiration)) {
            $serializer->serializeTimestamp(self::$SCHEMA_EXPIRATION, $this->expiration, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->accessKeyId,
            1 => $this->secretAccessKey,
            2 => $this->sessionToken,
            3 => $this->expiration,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->accessKeyId,
            $this->secretAccessKey,
            $this->sessionToken,
            $this->expiration
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
