<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Input;

use Aws\Services\Lambda\Schemas;
use JsonSerializable;
use Psr\Http\Message\StreamInterface;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

final class SendDurableExecutionCallbackSuccessRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#SendDurableExecutionCallbackSuccessRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CALLBACK_ID;
    private static Schema $SCHEMA_RESULT;

    /**
     * @param ?string $callbackId The unique identifier for the callback operation.
     * @param string|StreamInterface|null $result The result data from the successful callback operation. Maximum size is 1
     *        MB.
     */
    public function __construct(
        public readonly ?string $callbackId = null,
        /** @sensitive */
        public readonly string|StreamInterface|null $result = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::sendDurableExecutionCallbackSuccessRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CALLBACK_ID = $m[0];
        self::$SCHEMA_RESULT = $m[1];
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
        if (isset($this->callbackId)) {
            $serializer->serializeString(self::$SCHEMA_CALLBACK_ID, $this->callbackId, 0);
        }
        if (isset($this->result)) {
            $serializer->serializeBlob(self::$SCHEMA_RESULT, $this->result, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->callbackId,
            1 => $this->result,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->callbackId,
            $this->result
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
