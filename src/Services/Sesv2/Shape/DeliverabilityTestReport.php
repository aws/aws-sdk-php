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
 * An object that contains metadata related to a predictive inbox placement test.
 */
final class DeliverabilityTestReport implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#DeliverabilityTestReport';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_REPORT_ID;
    private static Schema $SCHEMA_REPORT_NAME;
    private static Schema $SCHEMA_SUBJECT;
    private static Schema $SCHEMA_FROM_EMAIL_ADDRESS;
    private static Schema $SCHEMA_CREATE_DATE;
    private static Schema $SCHEMA_DELIVERABILITY_TEST_STATUS;

    public readonly ?DeliverabilityTestStatus $deliverabilityTestStatus;

    /**
     * @param ?string $reportId A unique string that identifies the predictive inbox placement test.
     * @param ?string $reportName A name that helps you identify a predictive inbox placement test report.
     * @param ?string $subject The subject line for an email that you submitted in a predictive inbox placement test.
     * @param ?string $fromEmailAddress The sender address that you specified for the predictive inbox placement test.
     * @param ?float $createDate The date and time when the predictive inbox placement test was created.
     * @param ?DeliverabilityTestStatus $deliverabilityTestStatus The status of the predictive inbox placement test. If the
     *        status is IN_PROGRESS, then the predictive inbox placement test is currently running. Predictive inbox
     * placement
     *        tests are usually complete within 24 hours of creating the test. If the status is COMPLETED, then the test is
     *        finished, and you can use the GetDeliverabilityTestReport operation to view the results of the test.
     */
    public function __construct(
        public readonly ?string $reportId = null,
        public readonly ?string $reportName = null,
        public readonly ?string $subject = null,
        public readonly ?string $fromEmailAddress = null,
        public readonly ?float $createDate = null,
        DeliverabilityTestStatus|string|null $deliverabilityTestStatus = null
    ) {
        $this->deliverabilityTestStatus = $deliverabilityTestStatus === null || $deliverabilityTestStatus instanceof DeliverabilityTestStatus ? $deliverabilityTestStatus : DeliverabilityTestStatus::fromValue($deliverabilityTestStatus);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::deliverabilityTestReport();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_REPORT_ID = $m[0];
        self::$SCHEMA_REPORT_NAME = $m[1];
        self::$SCHEMA_SUBJECT = $m[2];
        self::$SCHEMA_FROM_EMAIL_ADDRESS = $m[3];
        self::$SCHEMA_CREATE_DATE = $m[4];
        self::$SCHEMA_DELIVERABILITY_TEST_STATUS = $m[5];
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
        if (isset($this->reportId)) {
            $serializer->serializeString(self::$SCHEMA_REPORT_ID, $this->reportId, 0);
        }
        if (isset($this->reportName)) {
            $serializer->serializeString(self::$SCHEMA_REPORT_NAME, $this->reportName, 1);
        }
        if (isset($this->subject)) {
            $serializer->serializeString(self::$SCHEMA_SUBJECT, $this->subject, 2);
        }
        if (isset($this->fromEmailAddress)) {
            $serializer->serializeString(self::$SCHEMA_FROM_EMAIL_ADDRESS, $this->fromEmailAddress, 3);
        }
        if (isset($this->createDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATE_DATE, $this->createDate, 4);
        }
        if (isset($this->deliverabilityTestStatus)) {
            $serializer->serializeString(self::$SCHEMA_DELIVERABILITY_TEST_STATUS, $this->deliverabilityTestStatus->value, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->reportId,
            1 => $this->reportName,
            2 => $this->subject,
            3 => $this->fromEmailAddress,
            4 => $this->createDate,
            5 => $this->deliverabilityTestStatus,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->reportId,
            $this->reportName,
            $this->subject,
            $this->fromEmailAddress,
            $this->createDate,
            $this->deliverabilityTestStatus
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
