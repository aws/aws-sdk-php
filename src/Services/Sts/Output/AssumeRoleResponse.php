<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Output;

use Aws\Services\Sts\Schemas;
use Aws\Services\Sts\Shape\AssumedRoleUser;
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
 * Contains the response to a successful AssumeRole request, including temporary Amazon Web Services credentials that
 * can be used to make Amazon Web Services requests.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class AssumeRoleResponse implements SerializableStructInterface, \ArrayAccess, JsonSerializable
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sts#AssumeRoleResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CREDENTIALS;
    private static Schema $SCHEMA_ASSUMED_ROLE_USER;
    private static Schema $SCHEMA_PACKED_POLICY_SIZE;
    private static Schema $SCHEMA_SOURCE_IDENTITY;
    private static Schema $SCHEMA_SESSION_TOKEN_UTILIZATION;
    private static Schema $SCHEMA_SESSION_TOKEN_SIZE;

    /**
     * @param ?Credentials $credentials The temporary security credentials, which include an access key ID, a secret access
     *        key, and a security (or session) token. The size of the security token that STS API operations return is not
     * fixed.
     *        We strongly recommend that you make no assumptions about the maximum size.
     * @param ?AssumedRoleUser $assumedRoleUser The Amazon Resource Name (ARN) and the assumed role ID, which are
     *        identifiers that you can use to refer to the resulting temporary security credentials. For example, you can
     * reference
     *        these credentials as a principal in a resource-based policy by using the ARN or assumed role ID. The ARN and
     * ID
     *        include the RoleSessionName that you specified when you called AssumeRole.
     * @param ?int $packedPolicySize The percentage (0-100) of the maximum allowed session token size that the returned
     *        session token consumes. This field is deprecated. Use SessionTokenUtilization instead.
     * @param ?string $sourceIdentity The source identity specified by the principal that is calling the AssumeRole
     *        operation. You can require users to specify a source identity when they assume a role. You do this by using
     * the
     *        sts:SourceIdentity condition key in a role trust policy. You can use source identity information in CloudTrail
     * logs
     *        to determine who took actions with a role. You can use the aws:SourceIdentity condition key to further control
     * access
     *        to Amazon Web Services resources based on the value of source identity. For more information about using
     * source
     *        identity, see Monitor and control actions taken with assumed roles in the IAM User Guide. The regex used to
     * validate
     *        this parameter is a string of characters consisting of upper- and lower-case alphanumeric characters with no
     * spaces.
     *        You can also include underscores or any of the following characters: =,.@-
     */
    public function __construct(
        public readonly ?Credentials $credentials = null,
        public readonly ?AssumedRoleUser $assumedRoleUser = null,
        /** @deprecated */
        public readonly ?int $packedPolicySize = null,
        public readonly ?string $sourceIdentity = null,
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
        $s = Schemas::assumeRoleResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CREDENTIALS = $m[0];
        self::$SCHEMA_ASSUMED_ROLE_USER = $m[1];
        self::$SCHEMA_PACKED_POLICY_SIZE = $m[2];
        self::$SCHEMA_SOURCE_IDENTITY = $m[3];
        self::$SCHEMA_SESSION_TOKEN_UTILIZATION = $m[4];
        self::$SCHEMA_SESSION_TOKEN_SIZE = $m[5];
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
        if (isset($this->assumedRoleUser)) {
            $serializer->serializeStruct(self::$SCHEMA_ASSUMED_ROLE_USER, $this->assumedRoleUser, 1);
        }
        if (isset($this->packedPolicySize)) {
            $serializer->serializeInteger(self::$SCHEMA_PACKED_POLICY_SIZE, $this->packedPolicySize, 2);
        }
        if (isset($this->sourceIdentity)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_IDENTITY, $this->sourceIdentity, 3);
        }
        if (isset($this->sessionTokenUtilization)) {
            $serializer->serializeInteger(self::$SCHEMA_SESSION_TOKEN_UTILIZATION, $this->sessionTokenUtilization, 4);
        }
        if (isset($this->sessionTokenSize)) {
            $serializer->serializeInteger(self::$SCHEMA_SESSION_TOKEN_SIZE, $this->sessionTokenSize, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->credentials,
            1 => $this->assumedRoleUser,
            2 => $this->packedPolicySize,
            3 => $this->sourceIdentity,
            4 => $this->sessionTokenUtilization,
            5 => $this->sessionTokenSize,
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
            $this->assumedRoleUser,
            $this->packedPolicySize,
            $this->sourceIdentity,
            $this->sessionTokenUtilization,
            $this->sessionTokenSize
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
