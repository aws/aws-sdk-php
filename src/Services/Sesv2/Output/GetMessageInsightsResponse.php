<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Output;

use Aws\Services\Sesv2\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * Information about a message.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class GetMessageInsightsResponse implements SerializableStructInterface, \ArrayAccess, JsonSerializable
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#GetMessageInsightsResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_MESSAGE_ID;
    private static Schema $SCHEMA_FROM_EMAIL_ADDRESS;
    private static Schema $SCHEMA_SUBJECT;
    private static Schema $SCHEMA_EMAIL_TAGS;
    private static Schema $SCHEMA_INSIGHTS;

    /**
     * @param ?string $messageId A unique identifier for the message.
     * @param ?string $fromEmailAddress The from address used to send the message.
     * @param ?string $subject The subject line of the message.
     * @param list<\Aws\Services\Sesv2\Shape\MessageTag>|null $emailTags
     * @param list<\Aws\Services\Sesv2\Shape\EmailInsights>|null $insights
     */
    public function __construct(
        public readonly ?string $messageId = null,
        /** @sensitive */
        public readonly ?string $fromEmailAddress = null,
        /** @sensitive */
        public readonly ?string $subject = null,
        public readonly ?array $emailTags = null,
        public readonly ?array $insights = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getMessageInsightsResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_MESSAGE_ID = $m[0];
        self::$SCHEMA_FROM_EMAIL_ADDRESS = $m[1];
        self::$SCHEMA_SUBJECT = $m[2];
        self::$SCHEMA_EMAIL_TAGS = $m[3];
        self::$SCHEMA_INSIGHTS = $m[4];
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
        if (isset($this->fromEmailAddress)) {
            $serializer->serializeString(self::$SCHEMA_FROM_EMAIL_ADDRESS, $this->fromEmailAddress, 1);
        }
        if (isset($this->subject)) {
            $serializer->serializeString(self::$SCHEMA_SUBJECT, $this->subject, 2);
        }
        if (isset($this->emailTags)) {
            $serializer->serializeList(self::$SCHEMA_EMAIL_TAGS, $this->emailTags, 3);
        }
        if (isset($this->insights)) {
            $serializer->serializeList(self::$SCHEMA_INSIGHTS, $this->insights, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->messageId,
            1 => $this->fromEmailAddress,
            2 => $this->subject,
            3 => $this->emailTags,
            4 => $this->insights,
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
            $this->fromEmailAddress,
            $this->subject,
            $this->emailTags,
            $this->insights
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
