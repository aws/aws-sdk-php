<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sso\Input;

use Aws\Services\Sso\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

final class GetRoleCredentialsRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sso#GetRoleCredentialsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ROLE_NAME;
    private static Schema $SCHEMA_ACCOUNT_ID;
    private static Schema $SCHEMA_ACCESS_TOKEN;

    /**
     * @param ?string $roleName The friendly name of the role that is assigned to the user.
     * @param ?string $accountId The identifier for the AWS account that is assigned to the user.
     * @param ?string $accessToken The token issued by the CreateToken API call. For more information, see CreateToken in
     *        the IAM Identity Center OIDC API Reference Guide.
     */
    public function __construct(
        public readonly ?string $roleName = null,
        public readonly ?string $accountId = null,
        /** @sensitive */
        public readonly ?string $accessToken = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getRoleCredentialsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ROLE_NAME = $m[0];
        self::$SCHEMA_ACCOUNT_ID = $m[1];
        self::$SCHEMA_ACCESS_TOKEN = $m[2];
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
        if (isset($this->roleName)) {
            $serializer->serializeString(self::$SCHEMA_ROLE_NAME, $this->roleName, 0);
        }
        if (isset($this->accountId)) {
            $serializer->serializeString(self::$SCHEMA_ACCOUNT_ID, $this->accountId, 1);
        }
        if (isset($this->accessToken)) {
            $serializer->serializeString(self::$SCHEMA_ACCESS_TOKEN, $this->accessToken, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->roleName,
            1 => $this->accountId,
            2 => $this->accessToken,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->roleName,
            $this->accountId,
            $this->accessToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
