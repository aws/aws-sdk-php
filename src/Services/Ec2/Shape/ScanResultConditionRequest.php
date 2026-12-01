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
 * The Amazon Inspector scan-result criteria that an AMI must meet to be allowed. The criteria can limit the highest
 * finding severity. They can also limit, for each severity, the days since Amazon Inspector reported a fix as
 * available. The severity limit applies to all findings, whether or not a fix is available. The day limits for each
 * severity apply only to findings that have a fix available. A scanned AMI that has no fix-available finding of a given
 * severity meets that severity's day limit. AMIs that Amazon Inspector has not scanned are not allowed when you specify
 * this condition.
 */
final class ScanResultConditionRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ScanResultConditionRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_MAX_DAYS_SINCE_LAST_FINDING_SCAN;
    private static Schema $SCHEMA_MAXIMUM_SEVERITY_LABEL;
    private static Schema $SCHEMA_MAX_DAYS_SINCE_INFORMATIONAL_FIX_AVAILABLE;
    private static Schema $SCHEMA_MAX_DAYS_SINCE_LOW_FIX_AVAILABLE;
    private static Schema $SCHEMA_MAX_DAYS_SINCE_MEDIUM_FIX_AVAILABLE;
    private static Schema $SCHEMA_MAX_DAYS_SINCE_HIGH_FIX_AVAILABLE;
    private static Schema $SCHEMA_MAX_DAYS_SINCE_CRITICAL_FIX_AVAILABLE;

    public readonly ?SeverityLabel $maximumSeverityLabel;

    /**
     * @param ?int $maxDaysSinceLastFindingScan The maximum number of days that have elapsed since Amazon Inspector last
     *        scanned the AMI. For example, a value of 7 allows AMIs that were scanned within the last 7 days. AMIs that
     * Amazon
     *        Inspector has not scanned are not allowed. Constraints: Minimum value of 0. Maximum value of 2147483647.
     * @param ?SeverityLabel $maximumSeverityLabel The maximum severity that an AMI's Amazon Inspector findings can have for
     *        the AMI to be allowed. Findings count whether or not a fix is available. For example, a value of medium allows
     * AMIs
     *        whose highest severity is informational, low, or medium. The valid values are the following Amazon Inspector
     * severity
     *        levels, which correspond to CVSS score ranges: informational - CVSS score of 0. low - CVSS score of 0.1 to
     * 3.9.
     *        medium - CVSS score of 4.0 to 6.9. high - CVSS score of 7.0 to 8.9. critical - CVSS score of 9.0 to 10.0. For
     * more
     *        information, see Software package vulnerability severity in the Amazon Inspector User Guide. A scanned AMI
     * that has
     *        no findings meets this limit. AMIs that Amazon Inspector has not scanned are not allowed when you specify this
     *        condition.
     * @param ?int $maxDaysSinceInformationalFixAvailable The maximum number of days since Amazon Inspector reported a fix
     *        as available for an informational severity finding on the AMI. For example, a value of 7 does not allow an AMI
     * if
     *        Amazon Inspector reported such a fix more than 7 days ago. A scanned AMI that has no informational severity
     * finding
     *        with a fix available meets this limit. AMIs that Amazon Inspector has not scanned are not allowed.
     * Constraints:
     *        Minimum value of 0. Maximum value of 2147483647.
     * @param ?int $maxDaysSinceLowFixAvailable The maximum number of days since Amazon Inspector reported a fix as
     *        available for a low severity finding on the AMI. For example, a value of 7 does not allow an AMI if Amazon
     * Inspector
     *        reported such a fix more than 7 days ago. A scanned AMI that has no low severity finding with a fix available
     * meets
     *        this limit. AMIs that Amazon Inspector has not scanned are not allowed. Constraints: Minimum value of 0.
     * Maximum
     *        value of 2147483647.
     * @param ?int $maxDaysSinceMediumFixAvailable The maximum number of days since Amazon Inspector reported a fix as
     *        available for a medium severity finding on the AMI. For example, a value of 7 does not allow an AMI if Amazon
     *        Inspector reported such a fix more than 7 days ago. A scanned AMI that has no medium severity finding with a
     * fix
     *        available meets this limit. AMIs that Amazon Inspector has not scanned are not allowed. Constraints: Minimum
     * value of
     *        0. Maximum value of 2147483647.
     * @param ?int $maxDaysSinceHighFixAvailable The maximum number of days since Amazon Inspector reported a fix as
     *        available for a high severity finding on the AMI. For example, a value of 7 does not allow an AMI if Amazon
     * Inspector
     *        reported such a fix more than 7 days ago. A scanned AMI that has no high severity finding with a fix available
     * meets
     *        this limit. AMIs that Amazon Inspector has not scanned are not allowed. Constraints: Minimum value of 0.
     * Maximum
     *        value of 2147483647.
     * @param ?int $maxDaysSinceCriticalFixAvailable The maximum number of days since Amazon Inspector reported a fix as
     *        available for a critical severity finding on the AMI. For example, a value of 7 does not allow an AMI if
     * Amazon
     *        Inspector reported such a fix more than 7 days ago. A scanned AMI that has no critical severity finding with a
     * fix
     *        available meets this limit. AMIs that Amazon Inspector has not scanned are not allowed. Constraints: Minimum
     * value of
     *        0. Maximum value of 2147483647.
     */
    public function __construct(
        public readonly ?int $maxDaysSinceLastFindingScan = null,
        SeverityLabel|string|null $maximumSeverityLabel = null,
        public readonly ?int $maxDaysSinceInformationalFixAvailable = null,
        public readonly ?int $maxDaysSinceLowFixAvailable = null,
        public readonly ?int $maxDaysSinceMediumFixAvailable = null,
        public readonly ?int $maxDaysSinceHighFixAvailable = null,
        public readonly ?int $maxDaysSinceCriticalFixAvailable = null
    ) {
        $this->maximumSeverityLabel = $maximumSeverityLabel === null || $maximumSeverityLabel instanceof SeverityLabel ? $maximumSeverityLabel : SeverityLabel::fromValue($maximumSeverityLabel);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::scanResultConditionRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_MAX_DAYS_SINCE_LAST_FINDING_SCAN = $m[0];
        self::$SCHEMA_MAXIMUM_SEVERITY_LABEL = $m[1];
        self::$SCHEMA_MAX_DAYS_SINCE_INFORMATIONAL_FIX_AVAILABLE = $m[2];
        self::$SCHEMA_MAX_DAYS_SINCE_LOW_FIX_AVAILABLE = $m[3];
        self::$SCHEMA_MAX_DAYS_SINCE_MEDIUM_FIX_AVAILABLE = $m[4];
        self::$SCHEMA_MAX_DAYS_SINCE_HIGH_FIX_AVAILABLE = $m[5];
        self::$SCHEMA_MAX_DAYS_SINCE_CRITICAL_FIX_AVAILABLE = $m[6];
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
        if (isset($this->maxDaysSinceLastFindingScan)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_DAYS_SINCE_LAST_FINDING_SCAN, $this->maxDaysSinceLastFindingScan, 0);
        }
        if (isset($this->maximumSeverityLabel)) {
            $serializer->serializeString(self::$SCHEMA_MAXIMUM_SEVERITY_LABEL, $this->maximumSeverityLabel->value, 1);
        }
        if (isset($this->maxDaysSinceInformationalFixAvailable)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_DAYS_SINCE_INFORMATIONAL_FIX_AVAILABLE, $this->maxDaysSinceInformationalFixAvailable, 2);
        }
        if (isset($this->maxDaysSinceLowFixAvailable)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_DAYS_SINCE_LOW_FIX_AVAILABLE, $this->maxDaysSinceLowFixAvailable, 3);
        }
        if (isset($this->maxDaysSinceMediumFixAvailable)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_DAYS_SINCE_MEDIUM_FIX_AVAILABLE, $this->maxDaysSinceMediumFixAvailable, 4);
        }
        if (isset($this->maxDaysSinceHighFixAvailable)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_DAYS_SINCE_HIGH_FIX_AVAILABLE, $this->maxDaysSinceHighFixAvailable, 5);
        }
        if (isset($this->maxDaysSinceCriticalFixAvailable)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_DAYS_SINCE_CRITICAL_FIX_AVAILABLE, $this->maxDaysSinceCriticalFixAvailable, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->maxDaysSinceLastFindingScan,
            1 => $this->maximumSeverityLabel,
            2 => $this->maxDaysSinceInformationalFixAvailable,
            3 => $this->maxDaysSinceLowFixAvailable,
            4 => $this->maxDaysSinceMediumFixAvailable,
            5 => $this->maxDaysSinceHighFixAvailable,
            6 => $this->maxDaysSinceCriticalFixAvailable,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->maxDaysSinceLastFindingScan,
            $this->maximumSeverityLabel,
            $this->maxDaysSinceInformationalFixAvailable,
            $this->maxDaysSinceLowFixAvailable,
            $this->maxDaysSinceMediumFixAvailable,
            $this->maxDaysSinceHighFixAvailable,
            $this->maxDaysSinceCriticalFixAvailable
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
