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
 * An object that contains multi-region endpoint (global-endpoint) properties.
 */
final class MultiRegionEndpoint implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#MultiRegionEndpoint';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ENDPOINT_NAME;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_ENDPOINT_ID;
    private static Schema $SCHEMA_REGIONS;
    private static Schema $SCHEMA_CREATED_TIMESTAMP;
    private static Schema $SCHEMA_LAST_UPDATED_TIMESTAMP;

    public readonly ?Status $status;

    /**
     * @param ?string $endpointName The name of the multi-region endpoint (global-endpoint).
     * @param ?Status $status The status of the multi-region endpoint (global-endpoint). CREATING – The resource is being
     *        provisioned. READY – The resource is ready to use. FAILED – The resource failed to be provisioned.
     * DELETING –
     *        The resource is being deleted as requested.
     * @param ?string $endpointId The ID of the multi-region endpoint (global-endpoint).
     * @param list<string>|null $regions
     * @param ?float $createdTimestamp The time stamp of when the multi-region endpoint (global-endpoint) was created.
     * @param ?float $lastUpdatedTimestamp The time stamp of when the multi-region endpoint (global-endpoint) was last
     *        updated.
     */
    public function __construct(
        public readonly ?string $endpointName = null,
        Status|string|null $status = null,
        public readonly ?string $endpointId = null,
        public readonly ?array $regions = null,
        public readonly ?float $createdTimestamp = null,
        public readonly ?float $lastUpdatedTimestamp = null
    ) {
        $this->status = $status === null || $status instanceof Status ? $status : Status::fromValue($status);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::multiRegionEndpoint();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ENDPOINT_NAME = $m[0];
        self::$SCHEMA_STATUS = $m[1];
        self::$SCHEMA_ENDPOINT_ID = $m[2];
        self::$SCHEMA_REGIONS = $m[3];
        self::$SCHEMA_CREATED_TIMESTAMP = $m[4];
        self::$SCHEMA_LAST_UPDATED_TIMESTAMP = $m[5];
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
        if (isset($this->endpointName)) {
            $serializer->serializeString(self::$SCHEMA_ENDPOINT_NAME, $this->endpointName, 0);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 1);
        }
        if (isset($this->endpointId)) {
            $serializer->serializeString(self::$SCHEMA_ENDPOINT_ID, $this->endpointId, 2);
        }
        if (isset($this->regions)) {
            $serializer->serializeList(self::$SCHEMA_REGIONS, $this->regions, 3);
        }
        if (isset($this->createdTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATED_TIMESTAMP, $this->createdTimestamp, 4);
        }
        if (isset($this->lastUpdatedTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LAST_UPDATED_TIMESTAMP, $this->lastUpdatedTimestamp, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->endpointName,
            1 => $this->status,
            2 => $this->endpointId,
            3 => $this->regions,
            4 => $this->createdTimestamp,
            5 => $this->lastUpdatedTimestamp,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->endpointName,
            $this->status,
            $this->endpointId,
            $this->regions,
            $this->createdTimestamp,
            $this->lastUpdatedTimestamp
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
