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
 * An object that contains inbox placement data for an email provider.
 */
final class PlacementStatistics implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#PlacementStatistics';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INBOX_PERCENTAGE;
    private static Schema $SCHEMA_SPAM_PERCENTAGE;
    private static Schema $SCHEMA_MISSING_PERCENTAGE;
    private static Schema $SCHEMA_SPF_PERCENTAGE;
    private static Schema $SCHEMA_DKIM_PERCENTAGE;

    /**
     * @param ?float $inboxPercentage The percentage of emails that arrived in recipients' inboxes during the predictive
     *        inbox placement test.
     * @param ?float $spamPercentage The percentage of emails that arrived in recipients' spam or junk mail folders during
     *        the predictive inbox placement test.
     * @param ?float $missingPercentage The percentage of emails that didn't arrive in recipients' inboxes at all during the
     *        predictive inbox placement test.
     * @param ?float $spfPercentage The percentage of emails that were authenticated by using Sender Policy Framework (SPF)
     *        during the predictive inbox placement test.
     * @param ?float $dkimPercentage The percentage of emails that were authenticated by using DomainKeys Identified Mail
     *        (DKIM) during the predictive inbox placement test.
     */
    public function __construct(
        public readonly ?float $inboxPercentage = null,
        public readonly ?float $spamPercentage = null,
        public readonly ?float $missingPercentage = null,
        public readonly ?float $spfPercentage = null,
        public readonly ?float $dkimPercentage = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::placementStatistics();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INBOX_PERCENTAGE = $m[0];
        self::$SCHEMA_SPAM_PERCENTAGE = $m[1];
        self::$SCHEMA_MISSING_PERCENTAGE = $m[2];
        self::$SCHEMA_SPF_PERCENTAGE = $m[3];
        self::$SCHEMA_DKIM_PERCENTAGE = $m[4];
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
        if (isset($this->inboxPercentage)) {
            $serializer->serializeFloat(self::$SCHEMA_INBOX_PERCENTAGE, $this->inboxPercentage, 0);
        }
        if (isset($this->spamPercentage)) {
            $serializer->serializeFloat(self::$SCHEMA_SPAM_PERCENTAGE, $this->spamPercentage, 1);
        }
        if (isset($this->missingPercentage)) {
            $serializer->serializeFloat(self::$SCHEMA_MISSING_PERCENTAGE, $this->missingPercentage, 2);
        }
        if (isset($this->spfPercentage)) {
            $serializer->serializeFloat(self::$SCHEMA_SPF_PERCENTAGE, $this->spfPercentage, 3);
        }
        if (isset($this->dkimPercentage)) {
            $serializer->serializeFloat(self::$SCHEMA_DKIM_PERCENTAGE, $this->dkimPercentage, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->inboxPercentage,
            1 => $this->spamPercentage,
            2 => $this->missingPercentage,
            3 => $this->spfPercentage,
            4 => $this->dkimPercentage,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->inboxPercentage,
            $this->spamPercentage,
            $this->missingPercentage,
            $this->spfPercentage,
            $this->dkimPercentage
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
