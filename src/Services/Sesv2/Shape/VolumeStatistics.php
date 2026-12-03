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
 * An object that contains information about the amount of email that was delivered to recipients.
 */
final class VolumeStatistics implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#VolumeStatistics';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INBOX_RAW_COUNT;
    private static Schema $SCHEMA_SPAM_RAW_COUNT;
    private static Schema $SCHEMA_PROJECTED_INBOX;
    private static Schema $SCHEMA_PROJECTED_SPAM;

    /**
     * @param ?int $inboxRawCount The total number of emails that arrived in recipients' inboxes.
     * @param ?int $spamRawCount The total number of emails that arrived in recipients' spam or junk mail folders.
     * @param ?int $projectedInbox An estimate of the percentage of emails sent from the current domain that will arrive in
     *        recipients' inboxes.
     * @param ?int $projectedSpam An estimate of the percentage of emails sent from the current domain that will arrive in
     *        recipients' spam or junk mail folders.
     */
    public function __construct(
        public readonly ?int $inboxRawCount = null,
        public readonly ?int $spamRawCount = null,
        public readonly ?int $projectedInbox = null,
        public readonly ?int $projectedSpam = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::volumeStatistics();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INBOX_RAW_COUNT = $m[0];
        self::$SCHEMA_SPAM_RAW_COUNT = $m[1];
        self::$SCHEMA_PROJECTED_INBOX = $m[2];
        self::$SCHEMA_PROJECTED_SPAM = $m[3];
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
        if (isset($this->inboxRawCount)) {
            $serializer->serializeInteger(self::$SCHEMA_INBOX_RAW_COUNT, $this->inboxRawCount, 0);
        }
        if (isset($this->spamRawCount)) {
            $serializer->serializeInteger(self::$SCHEMA_SPAM_RAW_COUNT, $this->spamRawCount, 1);
        }
        if (isset($this->projectedInbox)) {
            $serializer->serializeInteger(self::$SCHEMA_PROJECTED_INBOX, $this->projectedInbox, 2);
        }
        if (isset($this->projectedSpam)) {
            $serializer->serializeInteger(self::$SCHEMA_PROJECTED_SPAM, $this->projectedSpam, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->inboxRawCount,
            1 => $this->spamRawCount,
            2 => $this->projectedInbox,
            3 => $this->projectedSpam,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->inboxRawCount,
            $this->spamRawCount,
            $this->projectedInbox,
            $this->projectedSpam
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
