<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Input;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreatePolicyVersionRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#CreatePolicyVersionRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_POLICY_ARN;
    private static Schema $SCHEMA_POLICY_DOCUMENT;
    private static Schema $SCHEMA_SET_AS_DEFAULT;

    /**
     * @param ?string $policyArn The Amazon Resource Name (ARN) of the IAM policy to which you want to add a new version.
     *        For more information about ARNs, see Amazon Resource Names (ARNs) in the Amazon Web Services General
     * Reference.
     * @param ?string $policyDocument The JSON policy document that you want to use as the content for this new version of
     *        the policy. You must provide policies in JSON format in IAM. However, for CloudFormation templates formatted
     * in YAML,
     *        you can provide the policy in JSON or YAML format. CloudFormation always converts a YAML policy to JSON format
     * before
     *        submitting it to IAM. The maximum length of the policy document that you can pass in this operation, including
     *        whitespace, is listed below. To view the maximum character counts of a managed policy with no whitespaces, see
     * IAM
     *        and STS character quotas. The regex pattern used to validate this parameter is a string of characters
     * consisting of
     *        the following: Any printable ASCII character ranging from the space character (\u0020) through the end of the
     * ASCII
     *        character range The printable characters in the Basic Latin and Latin-1 Supplement character set (through
     * \u00FF) The
     *        special characters tab (\u0009), line feed (\u000A), and carriage return (\u000D)
     * @param ?bool $setAsDefault Specifies whether to set this version as the policy's default version. When this parameter
     *        is true, the new policy version becomes the operative version. That is, it becomes the version that is in
     * effect for
     *        the IAM users, groups, and roles that the policy is attached to. For more information about managed policy
     * versions,
     *        see Versioning for managed policies in the IAM User Guide.
     */
    public function __construct(
        public readonly ?string $policyArn = null,
        public readonly ?string $policyDocument = null,
        public readonly ?bool $setAsDefault = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createPolicyVersionRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_POLICY_ARN = $m[0];
        self::$SCHEMA_POLICY_DOCUMENT = $m[1];
        self::$SCHEMA_SET_AS_DEFAULT = $m[2];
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
        if (isset($this->policyArn)) {
            $serializer->serializeString(self::$SCHEMA_POLICY_ARN, $this->policyArn, 0);
        }
        if (isset($this->policyDocument)) {
            $serializer->serializeString(self::$SCHEMA_POLICY_DOCUMENT, $this->policyDocument, 1);
        }
        if (isset($this->setAsDefault)) {
            $serializer->serializeBoolean(self::$SCHEMA_SET_AS_DEFAULT, $this->setAsDefault, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->policyArn,
            1 => $this->policyDocument,
            2 => $this->setAsDefault,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->policyArn,
            $this->policyDocument,
            $this->setAsDefault
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
