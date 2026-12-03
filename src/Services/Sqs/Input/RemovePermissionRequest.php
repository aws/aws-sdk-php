<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sqs\Input;

use Aws\Services\Sqs\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 *
 */
final class RemovePermissionRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sqs#RemovePermissionRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_QUEUE_URL;
    private static Schema $SCHEMA_LABEL;

    /**
     * @param ?string $queueUrl The URL of the Amazon SQS queue from which permissions are removed. Queue URLs and names are
     *        case-sensitive.
     * @param ?string $label The identification of the permission to remove. This is the label added using the AddPermission
     *        action.
     */
    public function __construct(
        public readonly ?string $queueUrl = null,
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
        $s = Schemas::removePermissionRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_QUEUE_URL = $m[0];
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
        if (isset($this->queueUrl)) {
            $serializer->serializeString(self::$SCHEMA_QUEUE_URL, $this->queueUrl, 0);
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
            0 => $this->queueUrl,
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
            $this->queueUrl,
            $this->label
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
