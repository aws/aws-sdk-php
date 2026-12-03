<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Output;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\Status;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * An HTTP 200 response if the request succeeds, or an error message if the request fails.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class GetMultiRegionEndpointResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#GetMultiRegionEndpointResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ENDPOINT_NAME;
    private static Schema $SCHEMA_ENDPOINT_ID;
    private static Schema $SCHEMA_ROUTES;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_CREATED_TIMESTAMP;
    private static Schema $SCHEMA_LAST_UPDATED_TIMESTAMP;

    public readonly ?Status $status;

    /**
     * @param ?string $endpointName The name of the multi-region endpoint (global-endpoint).
     * @param ?string $endpointId The ID of the multi-region endpoint (global-endpoint).
     * @param list<\Aws\Services\Sesv2\Shape\Route>|null $routes
     * @param ?Status $status The status of the multi-region endpoint (global-endpoint). CREATING – The resource is being
     *        provisioned. READY – The resource is ready to use. FAILED – The resource failed to be provisioned.
     * DELETING –
     *        The resource is being deleted as requested.
     * @param ?float $createdTimestamp The time stamp of when the multi-region endpoint (global-endpoint) was created.
     * @param ?float $lastUpdatedTimestamp The time stamp of when the multi-region endpoint (global-endpoint) was last
     *        updated.
     */
    public function __construct(
        public readonly ?string $endpointName = null,
        public readonly ?string $endpointId = null,
        public readonly ?array $routes = null,
        Status|string|null $status = null,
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
        $s = Schemas::getMultiRegionEndpointResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ENDPOINT_NAME = $m[0];
        self::$SCHEMA_ENDPOINT_ID = $m[1];
        self::$SCHEMA_ROUTES = $m[2];
        self::$SCHEMA_STATUS = $m[3];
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
        if (isset($this->endpointId)) {
            $serializer->serializeString(self::$SCHEMA_ENDPOINT_ID, $this->endpointId, 1);
        }
        if (isset($this->routes)) {
            $serializer->serializeList(self::$SCHEMA_ROUTES, $this->routes, 2);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 3);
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
            1 => $this->endpointId,
            2 => $this->routes,
            3 => $this->status,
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
            $this->endpointId,
            $this->routes,
            $this->status,
            $this->createdTimestamp,
            $this->lastUpdatedTimestamp
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
