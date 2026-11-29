<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Output;

use Aws\Services\Sts\Schemas;
use Aws\Services\Sts\Shape\Credentials;
use Aws\Services\Sts\Shape\ScopedSession;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * Contains the response to a successful GetScopedCredentials request, including the scoped-down temporary Amazon Web
 * Services credentials and metadata about the resulting session.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class GetScopedCredentialsResponse implements SerializableStructInterface, \ArrayAccess, JsonSerializable
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sts#GetScopedCredentialsResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CREDENTIALS;
    private static Schema $SCHEMA_SESSION_INFO;
    private static Schema $SCHEMA_SESSION_TOKEN_UTILIZATION;
    private static Schema $SCHEMA_SESSION_TOKEN_SIZE;
    private static Schema $SCHEMA_SCOPED_POLICIES_COUNT;
    private static Schema $SCHEMA_SOURCE_IDENTITY;

    /**
     * @param ?Credentials $credentials The temporary security credentials for the scoped down session, which include an
     *        access key ID, a secret access key, and a security token. The size of the security token that STS API
     * operations
     *        return is not fixed. We strongly recommend that you make no assumptions about the maximum size.
     * @param ?ScopedSession $sessionInfo Metadata about the resulting scoped session, including its identifier and ARN.
     *        Because the identity does not change, the identifiers reflect the same principal and session name as the
     * calling
     *        session.
     * @param ?int $scopedPoliciesCount GetScopedCredentials can be called recursively and ScopedPoliciesCount specifies the
     *        number of scope down policies applied to the session. Each recursive call adds another scope down policy
     * layer. A
     *        maximum of 3 scope down policy layers are allowed per session. If a session already has 3 GetScopedCredentials
     *        scope-down policies, a subsequent GetScopedCredentials call that supplies a Policy (attempting to append a
     * fourth
     *        scope-down policy) is denied.
     * @param ?string $sourceIdentity The source identity of the calling session, carried forward unchanged. This operation
     *        never sets or modifies the source identity; it reflects the value established when the source identity was
     * first set.
     *        For more information, see Monitor and control actions taken with assumed roles in the IAM User Guide.
     */
    public function __construct(
        public readonly ?Credentials $credentials = null,
        public readonly ?ScopedSession $sessionInfo = null,
        public readonly ?int $sessionTokenUtilization = null,
        public readonly ?int $sessionTokenSize = null,
        public readonly ?int $scopedPoliciesCount = null,
        public readonly ?string $sourceIdentity = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getScopedCredentialsResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CREDENTIALS = $m[0];
        self::$SCHEMA_SESSION_INFO = $m[1];
        self::$SCHEMA_SESSION_TOKEN_UTILIZATION = $m[2];
        self::$SCHEMA_SESSION_TOKEN_SIZE = $m[3];
        self::$SCHEMA_SCOPED_POLICIES_COUNT = $m[4];
        self::$SCHEMA_SOURCE_IDENTITY = $m[5];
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
        if (isset($this->sessionInfo)) {
            $serializer->serializeStruct(self::$SCHEMA_SESSION_INFO, $this->sessionInfo, 1);
        }
        if (isset($this->sessionTokenUtilization)) {
            $serializer->serializeInteger(self::$SCHEMA_SESSION_TOKEN_UTILIZATION, $this->sessionTokenUtilization, 2);
        }
        if (isset($this->sessionTokenSize)) {
            $serializer->serializeInteger(self::$SCHEMA_SESSION_TOKEN_SIZE, $this->sessionTokenSize, 3);
        }
        if (isset($this->scopedPoliciesCount)) {
            $serializer->serializeInteger(self::$SCHEMA_SCOPED_POLICIES_COUNT, $this->scopedPoliciesCount, 4);
        }
        if (isset($this->sourceIdentity)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_IDENTITY, $this->sourceIdentity, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->credentials,
            1 => $this->sessionInfo,
            2 => $this->sessionTokenUtilization,
            3 => $this->sessionTokenSize,
            4 => $this->scopedPoliciesCount,
            5 => $this->sourceIdentity,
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
            $this->sessionInfo,
            $this->sessionTokenUtilization,
            $this->sessionTokenSize,
            $this->scopedPoliciesCount,
            $this->sourceIdentity
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
