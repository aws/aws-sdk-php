<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Output;

use Aws\Services\Sts\Schemas;
use Aws\Services\Sts\Shape\Credentials;
use Aws\Services\Sts\Shape\FederatedUser;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * Contains the response to a successful GetFederationToken request, including temporary Amazon Web Services credentials
 * that can be used to make Amazon Web Services requests.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class GetFederationTokenResponse implements SerializableStructInterface, \ArrayAccess, JsonSerializable
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sts#GetFederationTokenResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CREDENTIALS;
    private static Schema $SCHEMA_FEDERATED_USER;
    private static Schema $SCHEMA_PACKED_POLICY_SIZE;
    private static Schema $SCHEMA_SESSION_TOKEN_UTILIZATION;
    private static Schema $SCHEMA_SESSION_TOKEN_SIZE;

    /**
     * @param ?Credentials $credentials The temporary security credentials, which include an access key ID, a secret access
     *        key, and a security (or session) token. The size of the security token that STS API operations return is not
     * fixed.
     *        We strongly recommend that you make no assumptions about the maximum size.
     * @param ?FederatedUser $federatedUser Identifiers for the federated user associated with the credentials (such as
     *        arn:aws:sts::123456789012:federated-user/Bob or 123456789012:Bob). You can use the federated user's ARN in
     * your
     *        resource-based policies, such as an Amazon S3 bucket policy.
     * @param ?int $packedPolicySize The percentage (0-100) of the maximum allowed session token size that the returned
     *        session token consumes. This field is deprecated. Use SessionTokenUtilization instead.
     */
    public function __construct(
        public readonly ?Credentials $credentials = null,
        public readonly ?FederatedUser $federatedUser = null,
        /** @deprecated */
        public readonly ?int $packedPolicySize = null,
        public readonly ?int $sessionTokenUtilization = null,
        public readonly ?int $sessionTokenSize = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getFederationTokenResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CREDENTIALS = $m[0];
        self::$SCHEMA_FEDERATED_USER = $m[1];
        self::$SCHEMA_PACKED_POLICY_SIZE = $m[2];
        self::$SCHEMA_SESSION_TOKEN_UTILIZATION = $m[3];
        self::$SCHEMA_SESSION_TOKEN_SIZE = $m[4];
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
        if (isset($this->federatedUser)) {
            $serializer->serializeStruct(self::$SCHEMA_FEDERATED_USER, $this->federatedUser, 1);
        }
        if (isset($this->packedPolicySize)) {
            $serializer->serializeInteger(self::$SCHEMA_PACKED_POLICY_SIZE, $this->packedPolicySize, 2);
        }
        if (isset($this->sessionTokenUtilization)) {
            $serializer->serializeInteger(self::$SCHEMA_SESSION_TOKEN_UTILIZATION, $this->sessionTokenUtilization, 3);
        }
        if (isset($this->sessionTokenSize)) {
            $serializer->serializeInteger(self::$SCHEMA_SESSION_TOKEN_SIZE, $this->sessionTokenSize, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->credentials,
            1 => $this->federatedUser,
            2 => $this->packedPolicySize,
            3 => $this->sessionTokenUtilization,
            4 => $this->sessionTokenSize,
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
            $this->federatedUser,
            $this->packedPolicySize,
            $this->sessionTokenUtilization,
            $this->sessionTokenSize
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
