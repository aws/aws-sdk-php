<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\SsoOidc\Exception;

use Aws\Services\SsoOidc\Schemas;
use Smithy\Core\Exception\ErrorFault;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Indicates that the clientId or clientSecret in the request is invalid. For example, this can occur when a client
 * sends an incorrect clientId or an expired clientSecret.
 */
final class InvalidClientException extends SsoOidcException implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ssooidc#InvalidClientException';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ERROR;
    private static Schema $SCHEMA_ERROR_DESCRIPTION;

    /**
     * @param ?string $error Single error code. For this exception the value will be invalid_client.
     * @param ?string $error_description Human-readable text providing additional information, used to assist the client
     *        developer in understanding the error that occurred.
     */
    public function __construct(
        public readonly ?string $error = null,
        public readonly ?string $error_description = null
    ) {
        parent::__construct('', ErrorFault::Client);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::invalidClientException();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ERROR = $m[0];
        self::$SCHEMA_ERROR_DESCRIPTION = $m[1];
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
        if (isset($this->error)) {
            $serializer->serializeString(self::$SCHEMA_ERROR, $this->error, 0);
        }
        if (isset($this->error_description)) {
            $serializer->serializeString(self::$SCHEMA_ERROR_DESCRIPTION, $this->error_description, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->error,
            1 => $this->error_description,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->error,
            $this->error_description
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
