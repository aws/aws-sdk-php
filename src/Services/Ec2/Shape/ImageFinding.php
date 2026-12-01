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
 * Describes an Amazon Inspector vulnerability finding for an AMI.
 */
final class ImageFinding implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ImageFinding';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FIX_AVAILABLE;
    private static Schema $SCHEMA_SCORE;
    private static Schema $SCHEMA_FIRST_OBSERVED_AT;
    private static Schema $SCHEMA_UPDATED_AT;
    private static Schema $SCHEMA_TITLE;
    private static Schema $SCHEMA_PATHS;
    private static Schema $SCHEMA_SEVERITY_LABEL;
    private static Schema $SCHEMA_SNAPSHOT_ID;

    public readonly ?SeverityLabel $severityLabel;

    /**
     * @param ?bool $fixAvailable Specifies whether a fix is available for the finding. This value is true when Amazon
     *        Inspector reports a full or partial fix for the finding.
     * @param ?float $score The Amazon Inspector score for the finding.
     * @param ?float $firstObservedAt The date and time, in the ISO 8601 format in the UTC time zone
     *        (YYYY-MM-DDThh:mm:ss.sssZ), when Amazon Inspector first observed the finding.
     * @param ?float $updatedAt The date and time, in the ISO 8601 format in the UTC time zone (YYYY-MM-DDThh:mm:ss.sssZ),
     *        when Amazon Inspector last updated the finding.
     * @param ?string $title The title of the finding.
     * @param list<string>|null $paths
     * @param ?SeverityLabel $severityLabel The severity of the finding. The valid values are the following Amazon Inspector
     *        severity levels, which correspond to CVSS score ranges: informational - CVSS score of 0. low - CVSS score of
     * 0.1 to
     *        3.9. medium - CVSS score of 4.0 to 6.9. high - CVSS score of 7.0 to 8.9. critical - CVSS score of 9.0 to 10.0.
     * For
     *        more information, see Software package vulnerability severity in the Amazon Inspector User Guide.
     * @param ?string $snapshotId The ID of the Amazon EBS snapshot of the AMI in which the finding was detected.
     */
    public function __construct(
        public readonly ?bool $fixAvailable = null,
        public readonly ?float $score = null,
        public readonly ?float $firstObservedAt = null,
        public readonly ?float $updatedAt = null,
        public readonly ?string $title = null,
        public readonly ?array $paths = null,
        SeverityLabel|string|null $severityLabel = null,
        public readonly ?string $snapshotId = null
    ) {
        $this->severityLabel = $severityLabel === null || $severityLabel instanceof SeverityLabel ? $severityLabel : SeverityLabel::fromValue($severityLabel);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::imageFinding();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FIX_AVAILABLE = $m[0];
        self::$SCHEMA_SCORE = $m[1];
        self::$SCHEMA_FIRST_OBSERVED_AT = $m[2];
        self::$SCHEMA_UPDATED_AT = $m[3];
        self::$SCHEMA_TITLE = $m[4];
        self::$SCHEMA_PATHS = $m[5];
        self::$SCHEMA_SEVERITY_LABEL = $m[6];
        self::$SCHEMA_SNAPSHOT_ID = $m[7];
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
        if (isset($this->fixAvailable)) {
            $serializer->serializeBoolean(self::$SCHEMA_FIX_AVAILABLE, $this->fixAvailable, 0);
        }
        if (isset($this->score)) {
            $serializer->serializeFloat(self::$SCHEMA_SCORE, $this->score, 1);
        }
        if (isset($this->firstObservedAt)) {
            $serializer->serializeTimestamp(self::$SCHEMA_FIRST_OBSERVED_AT, $this->firstObservedAt, 2);
        }
        if (isset($this->updatedAt)) {
            $serializer->serializeTimestamp(self::$SCHEMA_UPDATED_AT, $this->updatedAt, 3);
        }
        if (isset($this->title)) {
            $serializer->serializeString(self::$SCHEMA_TITLE, $this->title, 4);
        }
        if (isset($this->paths)) {
            $serializer->serializeList(self::$SCHEMA_PATHS, $this->paths, 5);
        }
        if (isset($this->severityLabel)) {
            $serializer->serializeString(self::$SCHEMA_SEVERITY_LABEL, $this->severityLabel->value, 6);
        }
        if (isset($this->snapshotId)) {
            $serializer->serializeString(self::$SCHEMA_SNAPSHOT_ID, $this->snapshotId, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->fixAvailable,
            1 => $this->score,
            2 => $this->firstObservedAt,
            3 => $this->updatedAt,
            4 => $this->title,
            5 => $this->paths,
            6 => $this->severityLabel,
            7 => $this->snapshotId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->fixAvailable,
            $this->score,
            $this->firstObservedAt,
            $this->updatedAt,
            $this->title,
            $this->paths,
            $this->severityLabel,
            $this->snapshotId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
