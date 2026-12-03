<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sqs\Shape;

use Aws\Services\Sqs\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Gives a detailed description of the result of an action on each entry in the request.
 */
final class BatchResultErrorEntry implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sqs#BatchResultErrorEntry';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ID;
    private static Schema $SCHEMA_SENDER_FAULT;
    private static Schema $SCHEMA_CODE;
    private static Schema $SCHEMA_MESSAGE;

    public readonly bool $senderFault;

    /**
     * @param ?string $id The Id of an entry in a batch request.
     * @param ?bool $senderFault Specifies whether the error happened due to the caller of the batch API action.
     * @param ?string $code An error code representing why the action failed on this entry.
     * @param ?string $message A message explaining why the action failed on this entry.
     */
    public function __construct(
        public readonly ?string $id = null,
        ?bool $senderFault = null,
        public readonly ?string $code = null,
        public readonly ?string $message = null
    ) {
        $this->senderFault = $senderFault ?? false;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::batchResultErrorEntry();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ID = $m[0];
        self::$SCHEMA_SENDER_FAULT = $m[1];
        self::$SCHEMA_CODE = $m[2];
        self::$SCHEMA_MESSAGE = $m[3];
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
        if (isset($this->id)) {
            $serializer->serializeString(self::$SCHEMA_ID, $this->id, 0);
        }
        $serializer->serializeBoolean(self::$SCHEMA_SENDER_FAULT, $this->senderFault, 1);
        if (isset($this->code)) {
            $serializer->serializeString(self::$SCHEMA_CODE, $this->code, 2);
        }
        if (isset($this->message)) {
            $serializer->serializeString(self::$SCHEMA_MESSAGE, $this->message, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->id,
            1 => $this->senderFault,
            2 => $this->code,
            3 => $this->message,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->id,
            $this->senderFault,
            $this->code,
            $this->message
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
