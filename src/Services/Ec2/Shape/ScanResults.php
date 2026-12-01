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
 * The Amazon Inspector scan results for an AMI. This information is present only for AMIs that Amazon Inspector has
 * scanned. When you share an AMI with other accounts, organizations, or organizational units (OUs), or make it public,
 * its scan results are available to the accounts that can use the AMI. The fix-available dates are specific to the AMI.
 * Each date reflects when a fix became available for a finding on that AMI, not when the vendor released the fix. As a
 * result, a date can be later than the vendor's release date, and AMIs with the same vulnerability can have different
 * dates.
 */
final class ScanResults implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ScanResults';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_HIGHEST_FINDING_SEVERITY_LABEL;
    private static Schema $SCHEMA_FINDING_SCAN_DATE;
    private static Schema $SCHEMA_INFORMATIONAL_FIX_AVAILABLE_SINCE;
    private static Schema $SCHEMA_LOW_FIX_AVAILABLE_SINCE;
    private static Schema $SCHEMA_MEDIUM_FIX_AVAILABLE_SINCE;
    private static Schema $SCHEMA_HIGH_FIX_AVAILABLE_SINCE;
    private static Schema $SCHEMA_CRITICAL_FIX_AVAILABLE_SINCE;

    public readonly ?SeverityLabel $highestFindingSeverityLabel;

    /**
     * @param ?SeverityLabel $highestFindingSeverityLabel The highest severity among the AMI's Amazon Inspector findings,
     *        whether or not a fix is available. The valid values are the following Amazon Inspector severity levels, which
     *        correspond to CVSS score ranges: informational - CVSS score of 0. low - CVSS score of 0.1 to 3.9. medium -
     * CVSS score
     *        of 4.0 to 6.9. high - CVSS score of 7.0 to 8.9. critical - CVSS score of 9.0 to 10.0. For more information,
     * see
     *        Software package vulnerability severity in the Amazon Inspector User Guide. This value is present only if the
     * AMI has
     *        at least one finding.
     * @param ?float $findingScanDate The date and time, in the ISO 8601 format in the UTC time zone
     *        (YYYY-MM-DDThh:mm:ss.sssZ), of the most recent Amazon Inspector scan of the AMI.
     * @param ?float $informationalFixAvailableSince The earliest date and time, in the ISO 8601 format in the UTC time zone
     *        (YYYY-MM-DDThh:mm:ss.sssZ), at which Amazon Inspector reported a fix as available for an informational
     * severity
     *        finding on the AMI. This value is present only if the AMI has at least one informational severity finding with
     * a fix
     *        available. Amazon Inspector recomputes this value on each scan.
     * @param ?float $lowFixAvailableSince The earliest date and time, in the ISO 8601 format in the UTC time zone
     *        (YYYY-MM-DDThh:mm:ss.sssZ), at which Amazon Inspector reported a fix as available for a low severity finding
     * on the
     *        AMI. This value is present only if the AMI has at least one low severity finding with a fix available. Amazon
     *        Inspector recomputes this value on each scan.
     * @param ?float $mediumFixAvailableSince The earliest date and time, in the ISO 8601 format in the UTC time zone
     *        (YYYY-MM-DDThh:mm:ss.sssZ), at which Amazon Inspector reported a fix as available for a medium severity
     * finding on
     *        the AMI. This value is present only if the AMI has at least one medium severity finding with a fix available.
     * Amazon
     *        Inspector recomputes this value on each scan.
     * @param ?float $highFixAvailableSince The earliest date and time, in the ISO 8601 format in the UTC time zone
     *        (YYYY-MM-DDThh:mm:ss.sssZ), at which Amazon Inspector reported a fix as available for a high severity finding
     * on the
     *        AMI. This value is present only if the AMI has at least one high severity finding with a fix available. Amazon
     *        Inspector recomputes this value on each scan.
     * @param ?float $criticalFixAvailableSince The earliest date and time, in the ISO 8601 format in the UTC time zone
     *        (YYYY-MM-DDThh:mm:ss.sssZ), at which Amazon Inspector reported a fix as available for a critical severity
     * finding on
     *        the AMI. This value is present only if the AMI has at least one critical severity finding with a fix
     * available.
     *        Amazon Inspector recomputes this value on each scan.
     */
    public function __construct(
        SeverityLabel|string|null $highestFindingSeverityLabel = null,
        public readonly ?float $findingScanDate = null,
        public readonly ?float $informationalFixAvailableSince = null,
        public readonly ?float $lowFixAvailableSince = null,
        public readonly ?float $mediumFixAvailableSince = null,
        public readonly ?float $highFixAvailableSince = null,
        public readonly ?float $criticalFixAvailableSince = null
    ) {
        $this->highestFindingSeverityLabel = $highestFindingSeverityLabel === null || $highestFindingSeverityLabel instanceof SeverityLabel ? $highestFindingSeverityLabel : SeverityLabel::fromValue($highestFindingSeverityLabel);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::scanResults();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_HIGHEST_FINDING_SEVERITY_LABEL = $m[0];
        self::$SCHEMA_FINDING_SCAN_DATE = $m[1];
        self::$SCHEMA_INFORMATIONAL_FIX_AVAILABLE_SINCE = $m[2];
        self::$SCHEMA_LOW_FIX_AVAILABLE_SINCE = $m[3];
        self::$SCHEMA_MEDIUM_FIX_AVAILABLE_SINCE = $m[4];
        self::$SCHEMA_HIGH_FIX_AVAILABLE_SINCE = $m[5];
        self::$SCHEMA_CRITICAL_FIX_AVAILABLE_SINCE = $m[6];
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
        if (isset($this->highestFindingSeverityLabel)) {
            $serializer->serializeString(self::$SCHEMA_HIGHEST_FINDING_SEVERITY_LABEL, $this->highestFindingSeverityLabel->value, 0);
        }
        if (isset($this->findingScanDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_FINDING_SCAN_DATE, $this->findingScanDate, 1);
        }
        if (isset($this->informationalFixAvailableSince)) {
            $serializer->serializeTimestamp(self::$SCHEMA_INFORMATIONAL_FIX_AVAILABLE_SINCE, $this->informationalFixAvailableSince, 2);
        }
        if (isset($this->lowFixAvailableSince)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LOW_FIX_AVAILABLE_SINCE, $this->lowFixAvailableSince, 3);
        }
        if (isset($this->mediumFixAvailableSince)) {
            $serializer->serializeTimestamp(self::$SCHEMA_MEDIUM_FIX_AVAILABLE_SINCE, $this->mediumFixAvailableSince, 4);
        }
        if (isset($this->highFixAvailableSince)) {
            $serializer->serializeTimestamp(self::$SCHEMA_HIGH_FIX_AVAILABLE_SINCE, $this->highFixAvailableSince, 5);
        }
        if (isset($this->criticalFixAvailableSince)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CRITICAL_FIX_AVAILABLE_SINCE, $this->criticalFixAvailableSince, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->highestFindingSeverityLabel,
            1 => $this->findingScanDate,
            2 => $this->informationalFixAvailableSince,
            3 => $this->lowFixAvailableSince,
            4 => $this->mediumFixAvailableSince,
            5 => $this->highFixAvailableSince,
            6 => $this->criticalFixAvailableSince,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->highestFindingSeverityLabel,
            $this->findingScanDate,
            $this->informationalFixAvailableSince,
            $this->lowFixAvailableSince,
            $this->mediumFixAvailableSince,
            $this->highFixAvailableSince,
            $this->criticalFixAvailableSince
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
