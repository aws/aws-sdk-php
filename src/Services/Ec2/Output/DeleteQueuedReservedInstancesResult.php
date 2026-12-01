<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class DeleteQueuedReservedInstancesResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DeleteQueuedReservedInstancesResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SUCCESSFUL_QUEUED_PURCHASE_DELETIONS;
    private static Schema $SCHEMA_FAILED_QUEUED_PURCHASE_DELETIONS;

    /**
     * @param list<\Aws\Services\Ec2\Shape\SuccessfulQueuedPurchaseDeletion>|null $successfulQueuedPurchaseDeletions
     * @param list<\Aws\Services\Ec2\Shape\FailedQueuedPurchaseDeletion>|null $failedQueuedPurchaseDeletions
     */
    public function __construct(
        public readonly ?array $successfulQueuedPurchaseDeletions = null,
        public readonly ?array $failedQueuedPurchaseDeletions = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::deleteQueuedReservedInstancesResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SUCCESSFUL_QUEUED_PURCHASE_DELETIONS = $m[0];
        self::$SCHEMA_FAILED_QUEUED_PURCHASE_DELETIONS = $m[1];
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
        if (isset($this->successfulQueuedPurchaseDeletions)) {
            $serializer->serializeList(self::$SCHEMA_SUCCESSFUL_QUEUED_PURCHASE_DELETIONS, $this->successfulQueuedPurchaseDeletions, 0);
        }
        if (isset($this->failedQueuedPurchaseDeletions)) {
            $serializer->serializeList(self::$SCHEMA_FAILED_QUEUED_PURCHASE_DELETIONS, $this->failedQueuedPurchaseDeletions, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->successfulQueuedPurchaseDeletions,
            1 => $this->failedQueuedPurchaseDeletions,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->successfulQueuedPurchaseDeletions,
            $this->failedQueuedPurchaseDeletions
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
