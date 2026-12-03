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

final class PutGroupPolicyRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#PutGroupPolicyRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_GROUP_NAME;
    private static Schema $SCHEMA_POLICY_NAME;
    private static Schema $SCHEMA_POLICY_DOCUMENT;

    /**
     * @param ?string $groupName The name of the group to associate the policy with. This parameter allows (through its
     *        regex pattern) a string of characters consisting of upper and lowercase alphanumeric characters with no
     * spaces. You
     *        can also include any of the following characters: _+=,.@-.
     * @param ?string $policyName The name of the policy document. This parameter allows (through its regex pattern) a
     *        string of characters consisting of upper and lowercase alphanumeric characters with no spaces. You can also
     * include
     *        any of the following characters: _+=,.@-
     * @param ?string $policyDocument The policy document. You must provide policies in JSON format in IAM. However, for
     *        CloudFormation templates formatted in YAML, you can provide the policy in JSON or YAML format. CloudFormation
     * always
     *        converts a YAML policy to JSON format before submitting it to IAM. The regex pattern used to validate this
     * parameter
     *        is a string of characters consisting of the following: Any printable ASCII character ranging from the space
     * character
     *        (\u0020) through the end of the ASCII character range The printable characters in the Basic Latin and Latin-1
     *        Supplement character set (through \u00FF) The special characters tab (\u0009), line feed (\u000A), and
     * carriage
     *        return (\u000D)
     */
    public function __construct(
        public readonly ?string $groupName = null,
        public readonly ?string $policyName = null,
        public readonly ?string $policyDocument = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::putGroupPolicyRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_GROUP_NAME = $m[0];
        self::$SCHEMA_POLICY_NAME = $m[1];
        self::$SCHEMA_POLICY_DOCUMENT = $m[2];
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
        if (isset($this->groupName)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_NAME, $this->groupName, 0);
        }
        if (isset($this->policyName)) {
            $serializer->serializeString(self::$SCHEMA_POLICY_NAME, $this->policyName, 1);
        }
        if (isset($this->policyDocument)) {
            $serializer->serializeString(self::$SCHEMA_POLICY_DOCUMENT, $this->policyDocument, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->groupName,
            1 => $this->policyName,
            2 => $this->policyDocument,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->groupName,
            $this->policyName,
            $this->policyDocument
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
