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

final class DeletePolicyVersionRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#DeletePolicyVersionRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_POLICY_ARN;
    private static Schema $SCHEMA_VERSION_ID;

    /**
     * @param ?string $policyArn The Amazon Resource Name (ARN) of the IAM policy from which you want to delete a version.
     *        For more information about ARNs, see Amazon Resource Names (ARNs) in the Amazon Web Services General
     * Reference.
     * @param ?string $versionId The policy version to delete. This parameter allows (through its regex pattern) a string of
     *        characters that consists of the lowercase letter 'v' followed by one or two digits, and optionally followed by
     * a
     *        period '.' and a string of letters and digits. For more information about managed policy versions, see
     * Versioning for
     *        managed policies in the IAM User Guide.
     */
    public function __construct(
        public readonly ?string $policyArn = null,
        public readonly ?string $versionId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::deletePolicyVersionRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_POLICY_ARN = $m[0];
        self::$SCHEMA_VERSION_ID = $m[1];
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
        if (isset($this->versionId)) {
            $serializer->serializeString(self::$SCHEMA_VERSION_ID, $this->versionId, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->policyArn,
            1 => $this->versionId,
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
            $this->versionId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
