<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Output;

use Aws\Services\Lambda\Schemas;
use Aws\Services\Lambda\Shape\ProvisionedConcurrencyStatusEnum;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class GetProvisionedConcurrencyConfigResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#GetProvisionedConcurrencyConfigResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_REQUESTED_PROVISIONED_CONCURRENT_EXECUTIONS;
    private static Schema $SCHEMA_AVAILABLE_PROVISIONED_CONCURRENT_EXECUTIONS;
    private static Schema $SCHEMA_ALLOCATED_PROVISIONED_CONCURRENT_EXECUTIONS;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_STATUS_REASON;
    private static Schema $SCHEMA_LAST_MODIFIED;

    public readonly ?ProvisionedConcurrencyStatusEnum $status;

    /**
     * @param ?int $requestedProvisionedConcurrentExecutions The amount of provisioned concurrency requested.
     * @param ?int $availableProvisionedConcurrentExecutions The amount of provisioned concurrency available.
     * @param ?int $allocatedProvisionedConcurrentExecutions The amount of provisioned concurrency allocated. When a
     *        weighted alias is used during linear and canary deployments, this value fluctuates depending on the amount of
     *        concurrency that is provisioned for the function versions.
     * @param ?ProvisionedConcurrencyStatusEnum $status The status of the allocation process.
     * @param ?string $statusReason For failed allocations, the reason that provisioned concurrency could not be allocated.
     * @param ?string $lastModified The date and time that a user last updated the configuration, in ISO 8601 format.
     */
    public function __construct(
        public readonly ?int $requestedProvisionedConcurrentExecutions = null,
        public readonly ?int $availableProvisionedConcurrentExecutions = null,
        public readonly ?int $allocatedProvisionedConcurrentExecutions = null,
        ProvisionedConcurrencyStatusEnum|string|null $status = null,
        public readonly ?string $statusReason = null,
        public readonly ?string $lastModified = null
    ) {
        $this->status = $status === null || $status instanceof ProvisionedConcurrencyStatusEnum ? $status : ProvisionedConcurrencyStatusEnum::fromValue($status);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getProvisionedConcurrencyConfigResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_REQUESTED_PROVISIONED_CONCURRENT_EXECUTIONS = $m[0];
        self::$SCHEMA_AVAILABLE_PROVISIONED_CONCURRENT_EXECUTIONS = $m[1];
        self::$SCHEMA_ALLOCATED_PROVISIONED_CONCURRENT_EXECUTIONS = $m[2];
        self::$SCHEMA_STATUS = $m[3];
        self::$SCHEMA_STATUS_REASON = $m[4];
        self::$SCHEMA_LAST_MODIFIED = $m[5];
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
        if (isset($this->requestedProvisionedConcurrentExecutions)) {
            $serializer->serializeInteger(self::$SCHEMA_REQUESTED_PROVISIONED_CONCURRENT_EXECUTIONS, $this->requestedProvisionedConcurrentExecutions, 0);
        }
        if (isset($this->availableProvisionedConcurrentExecutions)) {
            $serializer->serializeInteger(self::$SCHEMA_AVAILABLE_PROVISIONED_CONCURRENT_EXECUTIONS, $this->availableProvisionedConcurrentExecutions, 1);
        }
        if (isset($this->allocatedProvisionedConcurrentExecutions)) {
            $serializer->serializeInteger(self::$SCHEMA_ALLOCATED_PROVISIONED_CONCURRENT_EXECUTIONS, $this->allocatedProvisionedConcurrentExecutions, 2);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 3);
        }
        if (isset($this->statusReason)) {
            $serializer->serializeString(self::$SCHEMA_STATUS_REASON, $this->statusReason, 4);
        }
        if (isset($this->lastModified)) {
            $serializer->serializeString(self::$SCHEMA_LAST_MODIFIED, $this->lastModified, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->requestedProvisionedConcurrentExecutions,
            1 => $this->availableProvisionedConcurrentExecutions,
            2 => $this->allocatedProvisionedConcurrentExecutions,
            3 => $this->status,
            4 => $this->statusReason,
            5 => $this->lastModified,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->requestedProvisionedConcurrentExecutions,
            $this->availableProvisionedConcurrentExecutions,
            $this->allocatedProvisionedConcurrentExecutions,
            $this->status,
            $this->statusReason,
            $this->lastModified
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
