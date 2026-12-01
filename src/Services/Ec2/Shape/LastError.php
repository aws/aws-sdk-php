<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * The last error that occurred for a VPC endpoint.
 */
final class LastError implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#LastError';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_MESSAGE;
    private static Schema $SCHEMA_CODE;

    /**
     * @param ?string $message The error message for the VPC endpoint error.
     * @param ?string $code The error code for the VPC endpoint error.
     */
    public function __construct(
        public readonly ?string $message = null,
        public readonly ?string $code = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::lastError();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_MESSAGE = $m[0];
        self::$SCHEMA_CODE = $m[1];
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
        if (isset($this->message)) {
            $serializer->serializeString(self::$SCHEMA_MESSAGE, $this->message, 0);
        }
        if (isset($this->code)) {
            $serializer->serializeString(self::$SCHEMA_CODE, $this->code, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->message,
            1 => $this->code,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->message,
            $this->code
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
