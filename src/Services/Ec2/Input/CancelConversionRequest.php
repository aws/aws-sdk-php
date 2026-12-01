<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CancelConversionRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CancelConversionRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CONVERSION_TASK_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_REASON_MESSAGE;

    /**
     * @param ?string $conversionTaskId The ID of the conversion task.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $reasonMessage The reason for canceling the conversion task.
     */
    public function __construct(
        public readonly ?string $conversionTaskId = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $reasonMessage = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::cancelConversionRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CONVERSION_TASK_ID = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_REASON_MESSAGE = $m[2];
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
        if (isset($this->conversionTaskId)) {
            $serializer->serializeString(self::$SCHEMA_CONVERSION_TASK_ID, $this->conversionTaskId, 0);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->reasonMessage)) {
            $serializer->serializeString(self::$SCHEMA_REASON_MESSAGE, $this->reasonMessage, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->conversionTaskId,
            1 => $this->dryRun,
            2 => $this->reasonMessage,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->conversionTaskId,
            $this->dryRun,
            $this->reasonMessage
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
