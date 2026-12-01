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
 * Describes a transit gateway.
 */
final class TransitGateway implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGateway';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ID;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ARN;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_CREATION_TIME;
    private static Schema $SCHEMA_OPTIONS;
    private static Schema $SCHEMA_TAGS;

    public readonly ?TransitGatewayState $state;

    /**
     * @param ?string $transitGatewayId The ID of the transit gateway.
     * @param ?string $transitGatewayArn The Amazon Resource Name (ARN) of the transit gateway.
     * @param ?TransitGatewayState $state The state of the transit gateway.
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the transit gateway.
     * @param ?string $description The description of the transit gateway.
     * @param ?float $creationTime The creation time.
     * @param ?TransitGatewayOptions $options The transit gateway options.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $transitGatewayId = null,
        public readonly ?string $transitGatewayArn = null,
        TransitGatewayState|string|null $state = null,
        public readonly ?string $ownerId = null,
        public readonly ?string $description = null,
        public readonly ?float $creationTime = null,
        public readonly ?TransitGatewayOptions $options = null,
        public readonly ?array $tags = null
    ) {
        $this->state = $state === null || $state instanceof TransitGatewayState ? $state : TransitGatewayState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::transitGateway();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRANSIT_GATEWAY_ID = $m[0];
        self::$SCHEMA_TRANSIT_GATEWAY_ARN = $m[1];
        self::$SCHEMA_STATE = $m[2];
        self::$SCHEMA_OWNER_ID = $m[3];
        self::$SCHEMA_DESCRIPTION = $m[4];
        self::$SCHEMA_CREATION_TIME = $m[5];
        self::$SCHEMA_OPTIONS = $m[6];
        self::$SCHEMA_TAGS = $m[7];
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
        if (isset($this->transitGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ID, $this->transitGatewayId, 0);
        }
        if (isset($this->transitGatewayArn)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ARN, $this->transitGatewayArn, 1);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 2);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 3);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 4);
        }
        if (isset($this->creationTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATION_TIME, $this->creationTime, 5);
        }
        if (isset($this->options)) {
            $serializer->serializeStruct(self::$SCHEMA_OPTIONS, $this->options, 6);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->transitGatewayId,
            1 => $this->transitGatewayArn,
            2 => $this->state,
            3 => $this->ownerId,
            4 => $this->description,
            5 => $this->creationTime,
            6 => $this->options,
            7 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->transitGatewayId,
            $this->transitGatewayArn,
            $this->state,
            $this->ownerId,
            $this->description,
            $this->creationTime,
            $this->options,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
