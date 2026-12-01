<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * The cross-origin resource sharing (CORS) settings for your Lambda function URL. Use CORS to grant access to your
 * function URL from any origin. You can also use CORS to control access for specific HTTP headers and methods in
 * requests to your function URL.
 */
final class Cors implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#Cors';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ALLOW_CREDENTIALS;
    private static Schema $SCHEMA_ALLOW_HEADERS;
    private static Schema $SCHEMA_ALLOW_METHODS;
    private static Schema $SCHEMA_ALLOW_ORIGINS;
    private static Schema $SCHEMA_EXPOSE_HEADERS;
    private static Schema $SCHEMA_MAX_AGE;

    /**
     * @param ?bool $allowCredentials Whether to allow cookies or other credentials in requests to your function URL. The
     *        default is false.
     * @param list<string>|null $allowHeaders
     * @param list<string>|null $allowMethods
     * @param list<string>|null $allowOrigins
     * @param list<string>|null $exposeHeaders
     * @param ?int $maxAge The maximum amount of time, in seconds, that web browsers can cache results of a preflight
     *        request. By default, this is set to 0, which means that the browser doesn't cache results.
     */
    public function __construct(
        public readonly ?bool $allowCredentials = null,
        public readonly ?array $allowHeaders = null,
        public readonly ?array $allowMethods = null,
        public readonly ?array $allowOrigins = null,
        public readonly ?array $exposeHeaders = null,
        public readonly ?int $maxAge = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::cors();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ALLOW_CREDENTIALS = $m[0];
        self::$SCHEMA_ALLOW_HEADERS = $m[1];
        self::$SCHEMA_ALLOW_METHODS = $m[2];
        self::$SCHEMA_ALLOW_ORIGINS = $m[3];
        self::$SCHEMA_EXPOSE_HEADERS = $m[4];
        self::$SCHEMA_MAX_AGE = $m[5];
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
        if (isset($this->allowCredentials)) {
            $serializer->serializeBoolean(self::$SCHEMA_ALLOW_CREDENTIALS, $this->allowCredentials, 0);
        }
        if (isset($this->allowHeaders)) {
            $serializer->serializeList(self::$SCHEMA_ALLOW_HEADERS, $this->allowHeaders, 1);
        }
        if (isset($this->allowMethods)) {
            $serializer->serializeList(self::$SCHEMA_ALLOW_METHODS, $this->allowMethods, 2);
        }
        if (isset($this->allowOrigins)) {
            $serializer->serializeList(self::$SCHEMA_ALLOW_ORIGINS, $this->allowOrigins, 3);
        }
        if (isset($this->exposeHeaders)) {
            $serializer->serializeList(self::$SCHEMA_EXPOSE_HEADERS, $this->exposeHeaders, 4);
        }
        if (isset($this->maxAge)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_AGE, $this->maxAge, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->allowCredentials,
            1 => $this->allowHeaders,
            2 => $this->allowMethods,
            3 => $this->allowOrigins,
            4 => $this->exposeHeaders,
            5 => $this->maxAge,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->allowCredentials,
            $this->allowHeaders,
            $this->allowMethods,
            $this->allowOrigins,
            $this->exposeHeaders,
            $this->maxAge
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
