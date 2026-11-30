<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sso\Shape;

use Aws\Services\Sso\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * Provides information about the role credentials that are assigned to the user.
 */
final class RoleCredentials implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sso#RoleCredentials';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_EXPIRATION;
    private static Schema $SCHEMA_ACCESS_KEY_ID;
    private static Schema $SCHEMA_SECRET_ACCESS_KEY;
    private static Schema $SCHEMA_SESSION_TOKEN;

    public readonly int $expiration;

    /**
     * @param ?int $expiration The date on which temporary security credentials expire.
     * @param ?string $accessKeyId The identifier used for the temporary security credentials. For more information, see
     *        Using Temporary Security Credentials to Request Access to AWS Resources in the AWS IAM User Guide.
     * @param ?string $secretAccessKey The key that is used to sign the request. For more information, see Using Temporary
     *        Security Credentials to Request Access to AWS Resources in the AWS IAM User Guide.
     * @param ?string $sessionToken The token used for temporary credentials. For more information, see Using Temporary
     *        Security Credentials to Request Access to AWS Resources in the AWS IAM User Guide.
     */
    public function __construct(
        ?int $expiration = null,
        public readonly ?string $accessKeyId = null,
        /** @sensitive */
        public readonly ?string $secretAccessKey = null,
        /** @sensitive */
        public readonly ?string $sessionToken = null
    ) {
        $this->expiration = $expiration ?? 0;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::roleCredentials();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_EXPIRATION = $m[0];
        self::$SCHEMA_ACCESS_KEY_ID = $m[1];
        self::$SCHEMA_SECRET_ACCESS_KEY = $m[2];
        self::$SCHEMA_SESSION_TOKEN = $m[3];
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
        $serializer->serializeInteger(self::$SCHEMA_EXPIRATION, $this->expiration, 0);
        if (isset($this->accessKeyId)) {
            $serializer->serializeString(self::$SCHEMA_ACCESS_KEY_ID, $this->accessKeyId, 1);
        }
        if (isset($this->secretAccessKey)) {
            $serializer->serializeString(self::$SCHEMA_SECRET_ACCESS_KEY, $this->secretAccessKey, 2);
        }
        if (isset($this->sessionToken)) {
            $serializer->serializeString(self::$SCHEMA_SESSION_TOKEN, $this->sessionToken, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->expiration,
            1 => $this->accessKeyId,
            2 => $this->secretAccessKey,
            3 => $this->sessionToken,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->expiration,
            $this->accessKeyId,
            $this->secretAccessKey,
            $this->sessionToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
