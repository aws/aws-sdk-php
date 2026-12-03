<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Output;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\DeliverabilityTestStatus;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * Information about the predictive inbox placement test that you created.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class CreateDeliverabilityTestReportResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#CreateDeliverabilityTestReportResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_REPORT_ID;
    private static Schema $SCHEMA_DELIVERABILITY_TEST_STATUS;

    public readonly ?DeliverabilityTestStatus $deliverabilityTestStatus;

    /**
     * @param ?string $reportId A unique string that identifies the predictive inbox placement test.
     * @param ?DeliverabilityTestStatus $deliverabilityTestStatus The status of the predictive inbox placement test. If the
     *        status is IN_PROGRESS, then the predictive inbox placement test is currently running. Predictive inbox
     * placement
     *        tests are usually complete within 24 hours of creating the test. If the status is COMPLETED, then the test is
     *        finished, and you can use the GetDeliverabilityTestReport operation to view the results of the test.
     */
    public function __construct(
        public readonly ?string $reportId = null,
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
        $s = Schemas::createDeliverabilityTestReportResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_REPORT_ID = $m[0];
        self::$SCHEMA_DELIVERABILITY_TEST_STATUS = $m[1];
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
        if (isset($this->deliverabilityTestStatus)) {
            $serializer->serializeString(self::$SCHEMA_DELIVERABILITY_TEST_STATUS, $this->deliverabilityTestStatus->value, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->reportId,
            1 => $this->deliverabilityTestStatus,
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
            $this->deliverabilityTestStatus
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
