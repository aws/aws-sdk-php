<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\SsoOidc\Input;

use Aws\Services\SsoOidc\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

final class StartDeviceAuthorizationRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ssooidc#StartDeviceAuthorizationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CLIENT_ID;
    private static Schema $SCHEMA_CLIENT_SECRET;
    private static Schema $SCHEMA_START_URL;

    /**
     * @param ?string $clientId The unique identifier string for the client that is registered with IAM Identity Center.
     *        This value should come from the persisted result of the RegisterClient API operation.
     * @param ?string $clientSecret A secret string that is generated for the client. This value should come from the
     *        persisted result of the RegisterClient API operation.
     * @param ?string $startUrl The URL for the Amazon Web Services access portal. For more information, see Using the
     *        Amazon Web Services access portal in the IAM Identity Center User Guide.
     */
    public function __construct(
        public readonly ?string $clientId = null,
        /** @sensitive */
        public readonly ?string $clientSecret = null,
        public readonly ?string $startUrl = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::startDeviceAuthorizationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CLIENT_ID = $m[0];
        self::$SCHEMA_CLIENT_SECRET = $m[1];
        self::$SCHEMA_START_URL = $m[2];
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
        if (isset($this->clientId)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_ID, $this->clientId, 0);
        }
        if (isset($this->clientSecret)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_SECRET, $this->clientSecret, 1);
        }
        if (isset($this->startUrl)) {
            $serializer->serializeString(self::$SCHEMA_START_URL, $this->startUrl, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->clientId,
            1 => $this->clientSecret,
            2 => $this->startUrl,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->clientId,
            $this->clientSecret,
            $this->startUrl
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
