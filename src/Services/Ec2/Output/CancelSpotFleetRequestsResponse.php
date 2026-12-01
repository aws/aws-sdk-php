<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * Contains the output of CancelSpotFleetRequests.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class CancelSpotFleetRequestsResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CancelSpotFleetRequestsResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SUCCESSFUL_FLEET_REQUESTS;
    private static Schema $SCHEMA_UNSUCCESSFUL_FLEET_REQUESTS;

    /**
     * @param list<\Aws\Services\Ec2\Shape\CancelSpotFleetRequestsSuccessItem>|null $successfulFleetRequests
     * @param list<\Aws\Services\Ec2\Shape\CancelSpotFleetRequestsErrorItem>|null $unsuccessfulFleetRequests
     */
    public function __construct(
        public readonly ?array $successfulFleetRequests = null,
        public readonly ?array $unsuccessfulFleetRequests = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::cancelSpotFleetRequestsResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SUCCESSFUL_FLEET_REQUESTS = $m[0];
        self::$SCHEMA_UNSUCCESSFUL_FLEET_REQUESTS = $m[1];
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
        if (isset($this->successfulFleetRequests)) {
            $serializer->serializeList(self::$SCHEMA_SUCCESSFUL_FLEET_REQUESTS, $this->successfulFleetRequests, 0);
        }
        if (isset($this->unsuccessfulFleetRequests)) {
            $serializer->serializeList(self::$SCHEMA_UNSUCCESSFUL_FLEET_REQUESTS, $this->unsuccessfulFleetRequests, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->successfulFleetRequests,
            1 => $this->unsuccessfulFleetRequests,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->successfulFleetRequests,
            $this->unsuccessfulFleetRequests
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
