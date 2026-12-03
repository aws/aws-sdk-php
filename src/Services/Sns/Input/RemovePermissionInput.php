<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sns\Input;

use Aws\Services\Sns\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Input for RemovePermission action.
 */
final class RemovePermissionInput implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sns#RemovePermissionInput';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TOPIC_ARN;
    private static Schema $SCHEMA_LABEL;

    /**
     * @param ?string $topicArn The ARN of the topic whose access control policy you wish to modify.
     * @param ?string $label The unique label of the statement you want to remove.
     */
    public function __construct(
        public readonly ?string $topicArn = null,
        public readonly ?string $label = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::removePermissionInput();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TOPIC_ARN = $m[0];
        self::$SCHEMA_LABEL = $m[1];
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
        if (isset($this->topicArn)) {
            $serializer->serializeString(self::$SCHEMA_TOPIC_ARN, $this->topicArn, 0);
        }
        if (isset($this->label)) {
            $serializer->serializeString(self::$SCHEMA_LABEL, $this->label, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->topicArn,
            1 => $this->label,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->topicArn,
            $this->label
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
