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
 * An object that contains inbox placement data for email sent from one of your email domains to a specific email
 * provider.
 */
final class DomainIspPlacement implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#DomainIspPlacement';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ISP_NAME;
    private static Schema $SCHEMA_INBOX_RAW_COUNT;
    private static Schema $SCHEMA_SPAM_RAW_COUNT;
    private static Schema $SCHEMA_INBOX_PERCENTAGE;
    private static Schema $SCHEMA_SPAM_PERCENTAGE;

    /**
     * @param ?string $ispName The name of the email provider that the inbox placement data applies to.
     * @param ?int $inboxRawCount The total number of messages that were sent from the selected domain to the specified
     *        email provider that arrived in recipients' inboxes.
     * @param ?int $spamRawCount The total number of messages that were sent from the selected domain to the specified email
     *        provider that arrived in recipients' spam or junk mail folders.
     * @param ?float $inboxPercentage The percentage of messages that were sent from the selected domain to the specified
     *        email provider that arrived in recipients' inboxes.
     * @param ?float $spamPercentage The percentage of messages that were sent from the selected domain to the specified
     *        email provider that arrived in recipients' spam or junk mail folders.
     */
    public function __construct(
        public readonly ?string $ispName = null,
        public readonly ?int $inboxRawCount = null,
        public readonly ?int $spamRawCount = null,
        public readonly ?float $inboxPercentage = null,
        public readonly ?float $spamPercentage = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::domainIspPlacement();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ISP_NAME = $m[0];
        self::$SCHEMA_INBOX_RAW_COUNT = $m[1];
        self::$SCHEMA_SPAM_RAW_COUNT = $m[2];
        self::$SCHEMA_INBOX_PERCENTAGE = $m[3];
        self::$SCHEMA_SPAM_PERCENTAGE = $m[4];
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
        if (isset($this->ispName)) {
            $serializer->serializeString(self::$SCHEMA_ISP_NAME, $this->ispName, 0);
        }
        if (isset($this->inboxRawCount)) {
            $serializer->serializeInteger(self::$SCHEMA_INBOX_RAW_COUNT, $this->inboxRawCount, 1);
        }
        if (isset($this->spamRawCount)) {
            $serializer->serializeInteger(self::$SCHEMA_SPAM_RAW_COUNT, $this->spamRawCount, 2);
        }
        if (isset($this->inboxPercentage)) {
            $serializer->serializeFloat(self::$SCHEMA_INBOX_PERCENTAGE, $this->inboxPercentage, 3);
        }
        if (isset($this->spamPercentage)) {
            $serializer->serializeFloat(self::$SCHEMA_SPAM_PERCENTAGE, $this->spamPercentage, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ispName,
            1 => $this->inboxRawCount,
            2 => $this->spamRawCount,
            3 => $this->inboxPercentage,
            4 => $this->spamPercentage,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ispName,
            $this->inboxRawCount,
            $this->spamRawCount,
            $this->inboxPercentage,
            $this->spamPercentage
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
