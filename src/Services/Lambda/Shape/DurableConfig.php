<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Configuration settings for durable functions, including execution timeout, retention period for execution history,
 * and an optional ARN of the Key Management Service (KMS) customer managed key that is used to encrypt your durable
 * execution's payload data, including input, output, and error payloads.
 */
final class DurableConfig implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#DurableConfig';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_KMS_KEY_ARN;
    private static Schema $SCHEMA_RETENTION_PERIOD_IN_DAYS;
    private static Schema $SCHEMA_EXECUTION_TIMEOUT;

    /**
     * @param ?string $kMSKeyArn The ARN of the Key Management Service (KMS) customer managed key that is used to encrypt
     *        your durable execution's payload data, including input, output, and error payloads.
     * @param ?int $retentionPeriodInDays The number of days to retain execution history after a durable execution
     *        completes. After this period, execution history is no longer available through the GetDurableExecutionHistory
     * API.
     * @param ?int $executionTimeout The maximum time (in seconds) that a durable execution can run before timing out. This
     *        timeout applies to the entire durable execution, not individual function invocations.
     */
    public function __construct(
        public readonly ?string $kMSKeyArn = null,
        public readonly ?int $retentionPeriodInDays = null,
        public readonly ?int $executionTimeout = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::durableConfig();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_KMS_KEY_ARN = $m[0];
        self::$SCHEMA_RETENTION_PERIOD_IN_DAYS = $m[1];
        self::$SCHEMA_EXECUTION_TIMEOUT = $m[2];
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
        if (isset($this->kMSKeyArn)) {
            $serializer->serializeString(self::$SCHEMA_KMS_KEY_ARN, $this->kMSKeyArn, 0);
        }
        if (isset($this->retentionPeriodInDays)) {
            $serializer->serializeInteger(self::$SCHEMA_RETENTION_PERIOD_IN_DAYS, $this->retentionPeriodInDays, 1);
        }
        if (isset($this->executionTimeout)) {
            $serializer->serializeInteger(self::$SCHEMA_EXECUTION_TIMEOUT, $this->executionTimeout, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->kMSKeyArn,
            1 => $this->retentionPeriodInDays,
            2 => $this->executionTimeout,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->kMSKeyArn,
            $this->retentionPeriodInDays,
            $this->executionTimeout
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
