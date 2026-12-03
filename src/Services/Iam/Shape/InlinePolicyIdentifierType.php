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
 * Identifies one or more inline policies that are embedded in IAM users, groups, or roles, by the name of the policy
 * together with the type and name of the entity that it is attached to. Wildcard characters in the entity name can
 * match multiple entities, so a single identifier can select more than one attached inline policy.
 */
final class InlinePolicyIdentifierType implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#InlinePolicyIdentifierType';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_POLICY_NAME;
    private static Schema $SCHEMA_ATTACHMENT_TYPE;
    private static Schema $SCHEMA_ATTACHMENT_NAME;

    public readonly ?AttachmentType $attachmentType;

    /**
     * @param ?string $policyName The name of the inline policy.
     * @param ?AttachmentType $attachmentType The type of IAM entity that the inline policy is attached to.
     * @param ?string $attachmentName The name of the IAM user, group, or role that the inline policy is attached to.
     *        Wildcard characters are supported to match multiple entities: use at most one * (matches any sequence of
     * characters,
     *        including none), and any number of ? (each matches exactly one character).
     */
    public function __construct(
        public readonly ?string $policyName = null,
        AttachmentType|string|null $attachmentType = null,
        public readonly ?string $attachmentName = null
    ) {
        $this->attachmentType = $attachmentType === null || $attachmentType instanceof AttachmentType ? $attachmentType : AttachmentType::fromValue($attachmentType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::inlinePolicyIdentifierType();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_POLICY_NAME = $m[0];
        self::$SCHEMA_ATTACHMENT_TYPE = $m[1];
        self::$SCHEMA_ATTACHMENT_NAME = $m[2];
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
        if (isset($this->attachmentType)) {
            $serializer->serializeString(self::$SCHEMA_ATTACHMENT_TYPE, $this->attachmentType->value, 1);
        }
        if (isset($this->attachmentName)) {
            $serializer->serializeString(self::$SCHEMA_ATTACHMENT_NAME, $this->attachmentName, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->policyName,
            1 => $this->attachmentType,
            2 => $this->attachmentName,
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
            $this->attachmentType,
            $this->attachmentName
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
