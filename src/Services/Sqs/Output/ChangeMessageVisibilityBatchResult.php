<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sqs\Output;

use Aws\Services\Sqs\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * For each message in the batch, the response contains a ChangeMessageVisibilityBatchResultEntry tag if the message
 * succeeds or a BatchResultErrorEntry tag if the message fails.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class ChangeMessageVisibilityBatchResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sqs#ChangeMessageVisibilityBatchResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SUCCESSFUL;
    private static Schema $SCHEMA_FAILED;

    /**
     * @param list<\Aws\Services\Sqs\Shape\ChangeMessageVisibilityBatchResultEntry>|null $successful
     * @param list<\Aws\Services\Sqs\Shape\BatchResultErrorEntry>|null $failed
     */
    public function __construct(
        public readonly ?array $successful = null,
        public readonly ?array $failed = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::changeMessageVisibilityBatchResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SUCCESSFUL = $m[0];
        self::$SCHEMA_FAILED = $m[1];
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
        if (isset($this->successful)) {
            $serializer->serializeList(self::$SCHEMA_SUCCESSFUL, $this->successful, 0);
        }
        if (isset($this->failed)) {
            $serializer->serializeList(self::$SCHEMA_FAILED, $this->failed, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->successful,
            1 => $this->failed,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->successful,
            $this->failed
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
