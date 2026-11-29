<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Output;

use Aws\Services\Sts\Schemas;
use Aws\Services\Sts\Shape\Credentials;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class GetDelegatedAccessTokenResponse implements SerializableStructInterface, \ArrayAccess, JsonSerializable
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sts#GetDelegatedAccessTokenResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CREDENTIALS;
    private static Schema $SCHEMA_PACKED_POLICY_SIZE;
    private static Schema $SCHEMA_ASSUMED_PRINCIPAL;

    /**
     * @param ?int $packedPolicySize This field is deprecated. It is not populated for GetDelegatedAccessToken.
     * @param ?string $assumedPrincipal The Amazon Resource Name (ARN) of the principal that was assumed when obtaining the
     *        delegated access token. This ARN identifies the IAM entity whose permissions are granted by the temporary
     *        credentials.
     */
    public function __construct(
        public readonly ?Credentials $credentials = null,
        /** @deprecated */
        public readonly ?int $packedPolicySize = null,
        public readonly ?string $assumedPrincipal = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getDelegatedAccessTokenResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CREDENTIALS = $m[0];
        self::$SCHEMA_PACKED_POLICY_SIZE = $m[1];
        self::$SCHEMA_ASSUMED_PRINCIPAL = $m[2];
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
        if (isset($this->credentials)) {
            $serializer->serializeStruct(self::$SCHEMA_CREDENTIALS, $this->credentials, 0);
        }
        if (isset($this->packedPolicySize)) {
            $serializer->serializeInteger(self::$SCHEMA_PACKED_POLICY_SIZE, $this->packedPolicySize, 1);
        }
        if (isset($this->assumedPrincipal)) {
            $serializer->serializeString(self::$SCHEMA_ASSUMED_PRINCIPAL, $this->assumedPrincipal, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->credentials,
            1 => $this->packedPolicySize,
            2 => $this->assumedPrincipal,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->credentials,
            $this->packedPolicySize,
            $this->assumedPrincipal
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
