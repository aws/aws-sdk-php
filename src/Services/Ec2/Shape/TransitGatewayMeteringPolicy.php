<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Describes a transit gateway metering policy.
 */
final class TransitGatewayMeteringPolicy implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayMeteringPolicy';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_METERING_POLICY_ID;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ID;
    private static Schema $SCHEMA_MIDDLEBOX_ATTACHMENT_IDS;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_UPDATE_EFFECTIVE_AT;
    private static Schema $SCHEMA_TAGS;

    public readonly ?TransitGatewayMeteringPolicyState $state;

    /**
     * @param ?string $transitGatewayMeteringPolicyId The ID of the transit gateway metering policy.
     * @param ?string $transitGatewayId The ID of the transit gateway associated with the metering policy.
     * @param list<string>|null $middleboxAttachmentIds
     * @param ?TransitGatewayMeteringPolicyState $state The state of the transit gateway metering policy.
     * @param ?float $updateEffectiveAt The date and time when the metering policy update becomes effective.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $transitGatewayMeteringPolicyId = null,
        public readonly ?string $transitGatewayId = null,
        public readonly ?array $middleboxAttachmentIds = null,
        TransitGatewayMeteringPolicyState|string|null $state = null,
        public readonly ?float $updateEffectiveAt = null,
        public readonly ?array $tags = null
    ) {
        $this->state = $state === null || $state instanceof TransitGatewayMeteringPolicyState ? $state : TransitGatewayMeteringPolicyState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::transitGatewayMeteringPolicy();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRANSIT_GATEWAY_METERING_POLICY_ID = $m[0];
        self::$SCHEMA_TRANSIT_GATEWAY_ID = $m[1];
        self::$SCHEMA_MIDDLEBOX_ATTACHMENT_IDS = $m[2];
        self::$SCHEMA_STATE = $m[3];
        self::$SCHEMA_UPDATE_EFFECTIVE_AT = $m[4];
        self::$SCHEMA_TAGS = $m[5];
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
        if (isset($this->transitGatewayMeteringPolicyId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_METERING_POLICY_ID, $this->transitGatewayMeteringPolicyId, 0);
        }
        if (isset($this->transitGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ID, $this->transitGatewayId, 1);
        }
        if (isset($this->middleboxAttachmentIds)) {
            $serializer->serializeList(self::$SCHEMA_MIDDLEBOX_ATTACHMENT_IDS, $this->middleboxAttachmentIds, 2);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 3);
        }
        if (isset($this->updateEffectiveAt)) {
            $serializer->serializeTimestamp(self::$SCHEMA_UPDATE_EFFECTIVE_AT, $this->updateEffectiveAt, 4);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->transitGatewayMeteringPolicyId,
            1 => $this->transitGatewayId,
            2 => $this->middleboxAttachmentIds,
            3 => $this->state,
            4 => $this->updateEffectiveAt,
            5 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->transitGatewayMeteringPolicyId,
            $this->transitGatewayId,
            $this->middleboxAttachmentIds,
            $this->state,
            $this->updateEffectiveAt,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
