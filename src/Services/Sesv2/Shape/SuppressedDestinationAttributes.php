<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * An object that contains additional attributes that are related an email address that is on the suppression list for
 * your account or for a specific tenant.
 */
final class SuppressedDestinationAttributes implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#SuppressedDestinationAttributes';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_MESSAGE_ID;
    private static Schema $SCHEMA_FEEDBACK_ID;

    /**
     * @param ?string $messageId The unique identifier of the email message that caused the email address to be added to the
     *        suppression list for your account or for a specific tenant.
     * @param ?string $feedbackId A unique identifier that's generated when an email address is added to the suppression
     *        list for your account or for a specific tenant.
     */
    public function __construct(
        public readonly ?string $messageId = null,
        public readonly ?string $feedbackId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::suppressedDestinationAttributes();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_MESSAGE_ID = $m[0];
        self::$SCHEMA_FEEDBACK_ID = $m[1];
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
        if (isset($this->messageId)) {
            $serializer->serializeString(self::$SCHEMA_MESSAGE_ID, $this->messageId, 0);
        }
        if (isset($this->feedbackId)) {
            $serializer->serializeString(self::$SCHEMA_FEEDBACK_ID, $this->feedbackId, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->messageId,
            1 => $this->feedbackId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->messageId,
            $this->feedbackId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
