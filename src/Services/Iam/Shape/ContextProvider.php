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
 * Contains the trusted identity propagation context provider configuration for a SAML or OpenID Connect (OIDC) identity
 * provider. The context provider defines how the subject is derived and how keys from the external identity provider's
 * assertion or token are mapped into trusted context keys. This data type is used as a request parameter in the
 * CreateOpenIDConnectProvider, UpdateOpenIDConnectProvider, CreateSAMLProvider, and UpdateSAMLProvider operations, and
 * as a response element in the GetOpenIDConnectProvider and GetSAMLProvider operations.
 */
final class ContextProvider implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#ContextProvider';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SUBJECT_SOURCE_KEY;
    private static Schema $SCHEMA_KEY_DEFINITION_LIST;
    private static Schema $SCHEMA_SUBJECT_TYPE_VALUE;
    private static Schema $SCHEMA_SUBJECT_TYPE_SOURCE_KEY;

    /**
     * @param ?string $subjectSourceKey The source key that is used to derive the subject for the injected trusted context.
     *        This value identifies the claim or attribute in the external identity provider's assertion or token that
     * supplies the
     *        subject. The key can contain only ASCII letters (A-Z, a-z), numbers (0-9), single spaces, and the following
     *        characters: _ . : / = + - @ #. It can't start or end with a space or contain two spaces in a row.
     * @param list<\Aws\Services\Iam\Shape\ContextProviderKeyDefinition>|null $keyDefinitionList
     * @param ?string $subjectTypeValue A static value for the subject type, such as user or workload. This parameter is
     *        optional and is mutually exclusive with SubjectTypeSourceKey. Specify either SubjectTypeValue or
     *        SubjectTypeSourceKey, but not both.
     * @param ?string $subjectTypeSourceKey The source key that supplies the subject type from the external identity
     *        provider's assertion or token. The key can contain only ASCII letters (A-Z, a-z), numbers (0-9), single
     * spaces, and
     *        the following characters: _ . : / = + - @ #. It can't start or end with a space or contain two spaces in a
     * row. This
     *        parameter is mutually exclusive with SubjectTypeValue. Specify either SubjectTypeSourceKey or
     * SubjectTypeValue, but
     *        not both.
     */
    public function __construct(
        public readonly ?string $subjectSourceKey = null,
        public readonly ?array $keyDefinitionList = null,
        public readonly ?string $subjectTypeValue = null,
        public readonly ?string $subjectTypeSourceKey = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::contextProvider();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SUBJECT_SOURCE_KEY = $m[0];
        self::$SCHEMA_KEY_DEFINITION_LIST = $m[1];
        self::$SCHEMA_SUBJECT_TYPE_VALUE = $m[2];
        self::$SCHEMA_SUBJECT_TYPE_SOURCE_KEY = $m[3];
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
        if (isset($this->subjectSourceKey)) {
            $serializer->serializeString(self::$SCHEMA_SUBJECT_SOURCE_KEY, $this->subjectSourceKey, 0);
        }
        if (isset($this->keyDefinitionList)) {
            $serializer->serializeList(self::$SCHEMA_KEY_DEFINITION_LIST, $this->keyDefinitionList, 1);
        }
        if (isset($this->subjectTypeValue)) {
            $serializer->serializeString(self::$SCHEMA_SUBJECT_TYPE_VALUE, $this->subjectTypeValue, 2);
        }
        if (isset($this->subjectTypeSourceKey)) {
            $serializer->serializeString(self::$SCHEMA_SUBJECT_TYPE_SOURCE_KEY, $this->subjectTypeSourceKey, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->subjectSourceKey,
            1 => $this->keyDefinitionList,
            2 => $this->subjectTypeValue,
            3 => $this->subjectTypeSourceKey,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->subjectSourceKey,
            $this->keyDefinitionList,
            $this->subjectTypeValue,
            $this->subjectTypeSourceKey
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
