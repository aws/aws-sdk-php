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
 * An object that contains the deliverability data for a specific campaign. This data is available for a campaign only
 * if the campaign sent email by using a domain that the Deliverability dashboard is enabled for
 * (PutDeliverabilityDashboardOption operation).
 */
final class DomainDeliverabilityCampaign implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#DomainDeliverabilityCampaign';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAMPAIGN_ID;
    private static Schema $SCHEMA_IMAGE_URL;
    private static Schema $SCHEMA_SUBJECT;
    private static Schema $SCHEMA_FROM_ADDRESS;
    private static Schema $SCHEMA_SENDING_IPS;
    private static Schema $SCHEMA_FIRST_SEEN_DATE_TIME;
    private static Schema $SCHEMA_LAST_SEEN_DATE_TIME;
    private static Schema $SCHEMA_INBOX_COUNT;
    private static Schema $SCHEMA_SPAM_COUNT;
    private static Schema $SCHEMA_READ_RATE;
    private static Schema $SCHEMA_DELETE_RATE;
    private static Schema $SCHEMA_READ_DELETE_RATE;
    private static Schema $SCHEMA_PROJECTED_VOLUME;
    private static Schema $SCHEMA_ESPS;

    /**
     * @param ?string $campaignId The unique identifier for the campaign. The Deliverability dashboard automatically
     *        generates and assigns this identifier to a campaign.
     * @param ?string $imageUrl The URL of an image that contains a snapshot of the email message that was sent.
     * @param ?string $subject The subject line, or title, of the email message.
     * @param ?string $fromAddress The verified email address that the email message was sent from.
     * @param list<string>|null $sendingIps
     * @param ?float $firstSeenDateTime The first time when the email message was delivered to any recipient's inbox. This
     *        value can help you determine how long it took for a campaign to deliver an email message.
     * @param ?float $lastSeenDateTime The last time when the email message was delivered to any recipient's inbox. This
     *        value can help you determine how long it took for a campaign to deliver an email message.
     * @param ?int $inboxCount The number of email messages that were delivered to recipients’ inboxes.
     * @param ?int $spamCount The number of email messages that were delivered to recipients' spam or junk mail folders.
     * @param ?float $readRate The percentage of email messages that were opened by recipients. Due to technical
     *        limitations, this value only includes recipients who opened the message by using an email client that supports
     *        images.
     * @param ?float $deleteRate The percentage of email messages that were deleted by recipients, without being opened
     *        first. Due to technical limitations, this value only includes recipients who opened the message by using an
     * email
     *        client that supports images.
     * @param ?float $readDeleteRate The percentage of email messages that were opened and then deleted by recipients. Due
     *        to technical limitations, this value only includes recipients who opened the message by using an email client
     * that
     *        supports images.
     * @param ?int $projectedVolume The projected number of recipients that the email message was sent to.
     * @param list<string>|null $esps
     */
    public function __construct(
        public readonly ?string $campaignId = null,
        public readonly ?string $imageUrl = null,
        public readonly ?string $subject = null,
        public readonly ?string $fromAddress = null,
        public readonly ?array $sendingIps = null,
        public readonly ?float $firstSeenDateTime = null,
        public readonly ?float $lastSeenDateTime = null,
        public readonly ?int $inboxCount = null,
        public readonly ?int $spamCount = null,
        public readonly ?float $readRate = null,
        public readonly ?float $deleteRate = null,
        public readonly ?float $readDeleteRate = null,
        public readonly ?int $projectedVolume = null,
        public readonly ?array $esps = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::domainDeliverabilityCampaign();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAMPAIGN_ID = $m[0];
        self::$SCHEMA_IMAGE_URL = $m[1];
        self::$SCHEMA_SUBJECT = $m[2];
        self::$SCHEMA_FROM_ADDRESS = $m[3];
        self::$SCHEMA_SENDING_IPS = $m[4];
        self::$SCHEMA_FIRST_SEEN_DATE_TIME = $m[5];
        self::$SCHEMA_LAST_SEEN_DATE_TIME = $m[6];
        self::$SCHEMA_INBOX_COUNT = $m[7];
        self::$SCHEMA_SPAM_COUNT = $m[8];
        self::$SCHEMA_READ_RATE = $m[9];
        self::$SCHEMA_DELETE_RATE = $m[10];
        self::$SCHEMA_READ_DELETE_RATE = $m[11];
        self::$SCHEMA_PROJECTED_VOLUME = $m[12];
        self::$SCHEMA_ESPS = $m[13];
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
        if (isset($this->campaignId)) {
            $serializer->serializeString(self::$SCHEMA_CAMPAIGN_ID, $this->campaignId, 0);
        }
        if (isset($this->imageUrl)) {
            $serializer->serializeString(self::$SCHEMA_IMAGE_URL, $this->imageUrl, 1);
        }
        if (isset($this->subject)) {
            $serializer->serializeString(self::$SCHEMA_SUBJECT, $this->subject, 2);
        }
        if (isset($this->fromAddress)) {
            $serializer->serializeString(self::$SCHEMA_FROM_ADDRESS, $this->fromAddress, 3);
        }
        if (isset($this->sendingIps)) {
            $serializer->serializeList(self::$SCHEMA_SENDING_IPS, $this->sendingIps, 4);
        }
        if (isset($this->firstSeenDateTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_FIRST_SEEN_DATE_TIME, $this->firstSeenDateTime, 5);
        }
        if (isset($this->lastSeenDateTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LAST_SEEN_DATE_TIME, $this->lastSeenDateTime, 6);
        }
        if (isset($this->inboxCount)) {
            $serializer->serializeInteger(self::$SCHEMA_INBOX_COUNT, $this->inboxCount, 7);
        }
        if (isset($this->spamCount)) {
            $serializer->serializeInteger(self::$SCHEMA_SPAM_COUNT, $this->spamCount, 8);
        }
        if (isset($this->readRate)) {
            $serializer->serializeFloat(self::$SCHEMA_READ_RATE, $this->readRate, 9);
        }
        if (isset($this->deleteRate)) {
            $serializer->serializeFloat(self::$SCHEMA_DELETE_RATE, $this->deleteRate, 10);
        }
        if (isset($this->readDeleteRate)) {
            $serializer->serializeFloat(self::$SCHEMA_READ_DELETE_RATE, $this->readDeleteRate, 11);
        }
        if (isset($this->projectedVolume)) {
            $serializer->serializeInteger(self::$SCHEMA_PROJECTED_VOLUME, $this->projectedVolume, 12);
        }
        if (isset($this->esps)) {
            $serializer->serializeList(self::$SCHEMA_ESPS, $this->esps, 13);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->campaignId,
            1 => $this->imageUrl,
            2 => $this->subject,
            3 => $this->fromAddress,
            4 => $this->sendingIps,
            5 => $this->firstSeenDateTime,
            6 => $this->lastSeenDateTime,
            7 => $this->inboxCount,
            8 => $this->spamCount,
            9 => $this->readRate,
            10 => $this->deleteRate,
            11 => $this->readDeleteRate,
            12 => $this->projectedVolume,
            13 => $this->esps,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->campaignId,
            $this->imageUrl,
            $this->subject,
            $this->fromAddress,
            $this->sendingIps,
            $this->firstSeenDateTime,
            $this->lastSeenDateTime,
            $this->inboxCount,
            $this->spamCount,
            $this->readRate,
            $this->deleteRate,
            $this->readDeleteRate,
            $this->projectedVolume,
            $this->esps
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
