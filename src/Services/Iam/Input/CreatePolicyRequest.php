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

final class CreatePolicyRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#CreatePolicyRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_POLICY_NAME;
    private static Schema $SCHEMA_POLICY_DOCUMENT;
    private static Schema $SCHEMA_PATH;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_TAGS;

    /**
     * @param ?string $policyName The friendly name of the policy. IAM user, group, role, and policy names must be unique
     *        within the account. Names are not distinguished by case. For example, you cannot create resources named both
     *        &quot;MyResource&quot; and &quot;myresource&quot;.
     * @param ?string $policyDocument The JSON policy document that you want to use as the content for the new policy. You
     *        must provide policies in JSON format in IAM. However, for CloudFormation templates formatted in YAML, you can
     * provide
     *        the policy in JSON or YAML format. CloudFormation always converts a YAML policy to JSON format before
     * submitting it
     *        to IAM. The maximum length of the policy document that you can pass in this operation, including whitespace,
     * is
     *        listed below. To view the maximum character counts of a managed policy with no whitespaces, see IAM and STS
     * character
     *        quotas. To learn more about JSON policy grammar, see Grammar of the IAM JSON policy language in the IAM User
     * Guide.
     *        The regex pattern used to validate this parameter is a string of characters consisting of the following: Any
     *        printable ASCII character ranging from the space character (\u0020) through the end of the ASCII character
     * range The
     *        printable characters in the Basic Latin and Latin-1 Supplement character set (through \u00FF) The special
     * characters
     *        tab (\u0009), line feed (\u000A), and carriage return (\u000D)
     * @param ?string $path The path for the policy. For more information about paths, see IAM identifiers in the IAM User
     *        Guide. This parameter is optional. If it is not included, it defaults to a slash (/). This parameter allows
     * (through
     *        its regex pattern) a string of characters consisting of either a forward slash (/) by itself or a string that
     * must
     *        begin and end with forward slashes. In addition, it can contain any ASCII character from the ! (\u0021)
     * through the
     *        DEL character (\u007F), including most punctuation characters, digits, and upper and lowercased letters. You
     * cannot
     *        use an asterisk (*) in the path name.
     * @param ?string $description A friendly description of the policy. Typically used to store information about the
     *        permissions defined in the policy. For example, &quot;Grants access to production DynamoDB tables.&quot; The
     * policy description
     *        is immutable. After a value is assigned, it cannot be changed.
     * @param list<\Aws\Services\Iam\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $policyName = null,
        public readonly ?string $policyDocument = null,
        public readonly ?string $path = null,
        public readonly ?string $description = null,
        public readonly ?array $tags = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createPolicyRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_POLICY_NAME = $m[0];
        self::$SCHEMA_POLICY_DOCUMENT = $m[1];
        self::$SCHEMA_PATH = $m[2];
        self::$SCHEMA_DESCRIPTION = $m[3];
        self::$SCHEMA_TAGS = $m[4];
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
        if (isset($this->policyName)) {
            $serializer->serializeString(self::$SCHEMA_POLICY_NAME, $this->policyName, 0);
        }
        if (isset($this->policyDocument)) {
            $serializer->serializeString(self::$SCHEMA_POLICY_DOCUMENT, $this->policyDocument, 1);
        }
        if (isset($this->path)) {
            $serializer->serializeString(self::$SCHEMA_PATH, $this->path, 2);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 3);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->policyName,
            1 => $this->policyDocument,
            2 => $this->path,
            3 => $this->description,
            4 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->policyName,
            $this->policyDocument,
            $this->path,
            $this->description,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
