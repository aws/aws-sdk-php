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
 * Represents a single metric data query to include in a batch.
 */
final class BatchGetMetricDataQuery implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#BatchGetMetricDataQuery';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ID;
    private static Schema $SCHEMA_NAMESPACE;
    private static Schema $SCHEMA_METRIC;
    private static Schema $SCHEMA_START_DATE;
    private static Schema $SCHEMA_END_DATE;
    private static Schema $SCHEMA_DIMENSIONS;

    public readonly ?MetricNamespace $namespace;
    public readonly ?Metric $metric;

    /**
     * @param ?string $id The query identifier.
     * @param ?MetricNamespace $namespace The query namespace - e.g. VDM
     * @param ?Metric $metric The queried metric. This can be one of the following: SEND – Emails sent eligible for
     *        tracking in the VDM dashboard. This excludes emails sent to the mailbox simulator and emails addressed to more
     * than
     *        one recipient. COMPLAINT – Complaints received for your account. This excludes complaints from the mailbox
     *        simulator, those originating from your account-level suppression list (if enabled), and those for emails
     * addressed to
     *        more than one recipient PERMANENT_BOUNCE – Permanent bounces - i.e. feedback received for emails sent to
     *        non-existent mailboxes. Excludes bounces from the mailbox simulator, those originating from your account-level
     *        suppression list (if enabled), and those for emails addressed to more than one recipient. TRANSIENT_BOUNCE –
     *        Transient bounces - i.e. feedback received for delivery failures excluding issues with non-existent mailboxes.
     *        Excludes bounces from the mailbox simulator, and those for emails addressed to more than one recipient. OPEN
     * –
     *        Unique open events for emails including open trackers. Excludes opens for emails addressed to more than one
     *        recipient. CLICK – Unique click events for emails including wrapped links. Excludes clicks for emails
     * addressed to
     *        more than one recipient. DELIVERY – Successful deliveries for email sending attempts. Excludes deliveries to
     * the
     *        mailbox simulator and for emails addressed to more than one recipient. DELIVERY_OPEN – Successful deliveries
     * for
     *        email sending attempts. Excludes deliveries to the mailbox simulator, for emails addressed to more than one
     *        recipient, and emails without open trackers. DELIVERY_CLICK – Successful deliveries for email sending
     * attempts.
     *        Excludes deliveries to the mailbox simulator, for emails addressed to more than one recipient, and emails
     * without
     *        click trackers. DELIVERY_COMPLAINT – Successful deliveries for email sending attempts. Excludes deliveries
     * to the
     *        mailbox simulator, for emails addressed to more than one recipient, and emails addressed to recipients hosted
     * by ISPs
     *        with which Amazon SES does not have a feedback loop agreement.
     * @param ?float $startDate Represents the start date for the query interval.
     * @param ?float $endDate Represents the end date for the query interval.
     * @param array<\Aws\Services\Sesv2\Shape\MetricDimensionName, string>|null $dimensions
     */
    public function __construct(
        public readonly ?string $id = null,
        MetricNamespace|string|null $namespace = null,
        Metric|string|null $metric = null,
        public readonly ?float $startDate = null,
        public readonly ?float $endDate = null,
        public readonly ?array $dimensions = null
    ) {
        $this->namespace = $namespace === null || $namespace instanceof MetricNamespace ? $namespace : MetricNamespace::fromValue($namespace);
        $this->metric = $metric === null || $metric instanceof Metric ? $metric : Metric::fromValue($metric);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::batchGetMetricDataQuery();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ID = $m[0];
        self::$SCHEMA_NAMESPACE = $m[1];
        self::$SCHEMA_METRIC = $m[2];
        self::$SCHEMA_START_DATE = $m[3];
        self::$SCHEMA_END_DATE = $m[4];
        self::$SCHEMA_DIMENSIONS = $m[5];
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
        if (isset($this->id)) {
            $serializer->serializeString(self::$SCHEMA_ID, $this->id, 0);
        }
        if (isset($this->namespace)) {
            $serializer->serializeString(self::$SCHEMA_NAMESPACE, $this->namespace->value, 1);
        }
        if (isset($this->metric)) {
            $serializer->serializeString(self::$SCHEMA_METRIC, $this->metric->value, 2);
        }
        if (isset($this->startDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_DATE, $this->startDate, 3);
        }
        if (isset($this->endDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_END_DATE, $this->endDate, 4);
        }
        if (isset($this->dimensions)) {
            $serializer->serializeMap(self::$SCHEMA_DIMENSIONS, $this->dimensions, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->id,
            1 => $this->namespace,
            2 => $this->metric,
            3 => $this->startDate,
            4 => $this->endDate,
            5 => $this->dimensions,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->id,
            $this->namespace,
            $this->metric,
            $this->startDate,
            $this->endDate,
            $this->dimensions
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
