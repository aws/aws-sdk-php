<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Shape;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Contains information about a version of a managed policy. This data type is used as a response element in the
 * CreatePolicyVersion, GetPolicyVersion, ListPolicyVersions, and GetAccountAuthorizationDetails operations. For more
 * information about managed policies, refer to Managed policies and inline policies in the IAM User Guide.
 */
final class PolicyVersion implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#PolicyVersion';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IS_DEFAULT_VERSION;
    private static Schema $SCHEMA_DOCUMENT;
    private static Schema $SCHEMA_VERSION_ID;
    private static Schema $SCHEMA_CREATE_DATE;

    public readonly bool $isDefaultVersion;

    /**
     * @param ?bool $isDefaultVersion Specifies whether the policy version is set as the policy's default version.
     * @param ?string $document The policy document. The policy document is returned in the response to the GetPolicyVersion
     *        and GetAccountAuthorizationDetails operations. It is not returned in the response to the CreatePolicyVersion
     * or
     *        ListPolicyVersions operations. The policy document returned in this structure is URL-encoded compliant with
     * RFC 3986.
     *        You can use a URL decoding method to convert the policy back to plain JSON text. For example, if you use Java,
     * you
     *        can use the decode method of the java.net.URLDecoder utility class in the Java SDK. Other languages and SDKs
     * provide
     *        similar functionality.
     * @param ?string $versionId The identifier for the policy version. Policy version identifiers always begin with v
     *        (always lowercase). When a policy is created, the first policy version is v1.
     * @param ?float $createDate The date and time, in ISO 8601 date-time format, when the policy version was created.
     */
    public function __construct(
        ?bool $isDefaultVersion = null,
        public readonly ?string $document = null,
        public readonly ?string $versionId = null,
        public readonly ?float $createDate = null
    ) {
        $this->isDefaultVersion = $isDefaultVersion ?? false;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::policyVersion();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IS_DEFAULT_VERSION = $m[0];
        self::$SCHEMA_DOCUMENT = $m[1];
        self::$SCHEMA_VERSION_ID = $m[2];
        self::$SCHEMA_CREATE_DATE = $m[3];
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
        $serializer->serializeBoolean(self::$SCHEMA_IS_DEFAULT_VERSION, $this->isDefaultVersion, 0);
        if (isset($this->document)) {
            $serializer->serializeString(self::$SCHEMA_DOCUMENT, $this->document, 1);
        }
        if (isset($this->versionId)) {
            $serializer->serializeString(self::$SCHEMA_VERSION_ID, $this->versionId, 2);
        }
        if (isset($this->createDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATE_DATE, $this->createDate, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->isDefaultVersion,
            1 => $this->document,
            2 => $this->versionId,
            3 => $this->createDate,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->isDefaultVersion,
            $this->document,
            $this->versionId,
            $this->createDate
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
