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
final class AssumeRootResponse implements SerializableStructInterface, \ArrayAccess, JsonSerializable
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sts#AssumeRootResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CREDENTIALS;
    private static Schema $SCHEMA_SOURCE_IDENTITY;
    private static Schema $SCHEMA_SESSION_TOKEN_UTILIZATION;
    private static Schema $SCHEMA_SESSION_TOKEN_SIZE;

    /**
     * @param ?Credentials $credentials The temporary security credentials, which include an access key ID, a secret access
     *        key, and a security token. The size of the security token that STS API operations return is not fixed. We
     * strongly
     *        recommend that you make no assumptions about the maximum size.
     * @param ?string $sourceIdentity The source identity specified by the principal that is calling the AssumeRoot
     *        operation. You can use the aws:SourceIdentity condition key to control access based on the value of source
     * identity.
     *        For more information about using source identity, see Monitor and control actions taken with assumed roles in
     * the IAM
     *        User Guide. The regex used to validate this parameter is a string of characters consisting of upper- and
     * lower-case
     *        alphanumeric characters with no spaces. You can also include underscores or any of the following characters:
     * =,.@-
     */
    public function __construct(
        public readonly ?Credentials $credentials = null,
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
        $s = Schemas::assumeRootResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CREDENTIALS = $m[0];
        self::$SCHEMA_SOURCE_IDENTITY = $m[1];
        self::$SCHEMA_SESSION_TOKEN_UTILIZATION = $m[2];
        self::$SCHEMA_SESSION_TOKEN_SIZE = $m[3];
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
        if (isset($this->sourceIdentity)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_IDENTITY, $this->sourceIdentity, 1);
        }
        if (isset($this->sessionTokenUtilization)) {
            $serializer->serializeInteger(self::$SCHEMA_SESSION_TOKEN_UTILIZATION, $this->sessionTokenUtilization, 2);
        }
        if (isset($this->sessionTokenSize)) {
            $serializer->serializeInteger(self::$SCHEMA_SESSION_TOKEN_SIZE, $this->sessionTokenSize, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->credentials,
            1 => $this->sourceIdentity,
            2 => $this->sessionTokenUtilization,
            3 => $this->sessionTokenSize,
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
            $this->sourceIdentity,
            $this->sessionTokenUtilization,
            $this->sessionTokenSize
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
