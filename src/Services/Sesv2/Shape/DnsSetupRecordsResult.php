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
 * The outcome for a single requested record set. The Reason field is present only when Outcome is SKIPPED.
 */
final class DnsSetupRecordsResult implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#DnsSetupRecordsResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_OUTCOME;
    private static Schema $SCHEMA_REASON;

    public readonly ?DnsSetupRecordsOutcome $outcome;
    public readonly ?DnsSetupSkipReason $reason;

    /**
     * @param ?DnsSetupRecordsOutcome $outcome Specifies whether the records for this set are included in the URL.
     * @param ?DnsSetupSkipReason $reason The reason the record set was skipped. This field is present only when Outcome is
     *        SKIPPED.
     */
    public function __construct(
        DnsSetupRecordsOutcome|string|null $outcome = null,
        DnsSetupSkipReason|string|null $reason = null
    ) {
        $this->outcome = $outcome === null || $outcome instanceof DnsSetupRecordsOutcome ? $outcome : DnsSetupRecordsOutcome::fromValue($outcome);
        $this->reason = $reason === null || $reason instanceof DnsSetupSkipReason ? $reason : DnsSetupSkipReason::fromValue($reason);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::dnsSetupRecordsResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_OUTCOME = $m[0];
        self::$SCHEMA_REASON = $m[1];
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
        if (isset($this->outcome)) {
            $serializer->serializeString(self::$SCHEMA_OUTCOME, $this->outcome->value, 0);
        }
        if (isset($this->reason)) {
            $serializer->serializeString(self::$SCHEMA_REASON, $this->reason->value, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->outcome,
            1 => $this->reason,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->outcome,
            $this->reason
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
