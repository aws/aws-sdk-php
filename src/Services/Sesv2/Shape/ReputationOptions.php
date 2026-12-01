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
 * Enable or disable collection of reputation metrics for emails that you send using this configuration set in the
 * current Amazon Web Services Region.
 */
final class ReputationOptions implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#ReputationOptions';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_REPUTATION_METRICS_ENABLED;
    private static Schema $SCHEMA_LAST_FRESH_START;

    public readonly bool $reputationMetricsEnabled;

    /**
     * @param ?bool $reputationMetricsEnabled If true, tracking of reputation metrics is enabled for the configuration set.
     *        If false, tracking of reputation metrics is disabled for the configuration set.
     * @param ?float $lastFreshStart The date and time (in Unix time) when the reputation metrics were last given a fresh
     *        start. When your account is given a fresh start, your reputation metrics are calculated starting from the date
     * of the
     *        fresh start.
     */
    public function __construct(
        ?bool $reputationMetricsEnabled = null,
        public readonly ?float $lastFreshStart = null
    ) {
        $this->reputationMetricsEnabled = $reputationMetricsEnabled ?? false;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::reputationOptions();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_REPUTATION_METRICS_ENABLED = $m[0];
        self::$SCHEMA_LAST_FRESH_START = $m[1];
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
        $serializer->serializeBoolean(self::$SCHEMA_REPUTATION_METRICS_ENABLED, $this->reputationMetricsEnabled, 0);
        if (isset($this->lastFreshStart)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LAST_FRESH_START, $this->lastFreshStart, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->reputationMetricsEnabled,
            1 => $this->lastFreshStart,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->reputationMetricsEnabled,
            $this->lastFreshStart
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
