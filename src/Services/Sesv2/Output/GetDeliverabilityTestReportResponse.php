<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Output;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\DeliverabilityTestReport;
use Aws\Services\Sesv2\Shape\PlacementStatistics;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * The results of the predictive inbox placement test.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class GetDeliverabilityTestReportResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#GetDeliverabilityTestReportResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DELIVERABILITY_TEST_REPORT;
    private static Schema $SCHEMA_OVERALL_PLACEMENT;
    private static Schema $SCHEMA_ISP_PLACEMENTS;
    private static Schema $SCHEMA_MESSAGE;
    private static Schema $SCHEMA_TAGS;

    /**
     * @param ?DeliverabilityTestReport $deliverabilityTestReport An object that contains the results of the predictive
     *        inbox placement test.
     * @param ?PlacementStatistics $overallPlacement An object that specifies how many test messages that were sent during
     *        the predictive inbox placement test were delivered to recipients' inboxes, how many were sent to recipients'
     * spam
     *        folders, and how many weren't delivered.
     * @param list<\Aws\Services\Sesv2\Shape\IspPlacement>|null $ispPlacements
     * @param ?string $message An object that contains the message that you sent when you performed this predictive inbox
     *        placement test.
     * @param list<\Aws\Services\Sesv2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?DeliverabilityTestReport $deliverabilityTestReport = null,
        public readonly ?PlacementStatistics $overallPlacement = null,
        public readonly ?array $ispPlacements = null,
        public readonly ?string $message = null,
        public readonly ?array $tags = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getDeliverabilityTestReportResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DELIVERABILITY_TEST_REPORT = $m[0];
        self::$SCHEMA_OVERALL_PLACEMENT = $m[1];
        self::$SCHEMA_ISP_PLACEMENTS = $m[2];
        self::$SCHEMA_MESSAGE = $m[3];
        self::$SCHEMA_TAGS = $m[4];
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
        if (isset($this->deliverabilityTestReport)) {
            $serializer->serializeStruct(self::$SCHEMA_DELIVERABILITY_TEST_REPORT, $this->deliverabilityTestReport, 0);
        }
        if (isset($this->overallPlacement)) {
            $serializer->serializeStruct(self::$SCHEMA_OVERALL_PLACEMENT, $this->overallPlacement, 1);
        }
        if (isset($this->ispPlacements)) {
            $serializer->serializeList(self::$SCHEMA_ISP_PLACEMENTS, $this->ispPlacements, 2);
        }
        if (isset($this->message)) {
            $serializer->serializeString(self::$SCHEMA_MESSAGE, $this->message, 3);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->deliverabilityTestReport,
            1 => $this->overallPlacement,
            2 => $this->ispPlacements,
            3 => $this->message,
            4 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->deliverabilityTestReport,
            $this->overallPlacement,
            $this->ispPlacements,
            $this->message,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
