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
 * Contains an inline policy template that the service embeds in roles that you create from a role template.
 */
final class InlinePolicy implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#InlinePolicy';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_POLICY_NAME;
    private static Schema $SCHEMA_POLICY_DOCUMENT;

    /**
     * @param ?string $policyName The name of the inline policy.
     * @param ?string $policyDocument The inline policy document.
     */
    public function __construct(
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
        $s = Schemas::inlinePolicy();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_POLICY_NAME = $m[0];
        self::$SCHEMA_POLICY_DOCUMENT = $m[1];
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
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->policyName,
            1 => $this->policyDocument,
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
            $this->policyDocument
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
