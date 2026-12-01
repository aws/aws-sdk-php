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
 * Describes the transit gateway multicast domain.
 */
final class TransitGatewayMulticastDomain implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayMulticastDomain';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_MULTICAST_DOMAIN_ID;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ID;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_MULTICAST_DOMAIN_ARN;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_OPTIONS;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_CREATION_TIME;
    private static Schema $SCHEMA_TAGS;

    public readonly ?TransitGatewayMulticastDomainState $state;

    /**
     * @param ?string $transitGatewayMulticastDomainId The ID of the transit gateway multicast domain.
     * @param ?string $transitGatewayId The ID of the transit gateway.
     * @param ?string $transitGatewayMulticastDomainArn The Amazon Resource Name (ARN) of the transit gateway multicast
     *        domain.
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the transit gateway multicast domain.
     * @param ?TransitGatewayMulticastDomainOptions $options The options for the transit gateway multicast domain.
     * @param ?TransitGatewayMulticastDomainState $state The state of the transit gateway multicast domain.
     * @param ?float $creationTime The time the transit gateway multicast domain was created.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $transitGatewayMulticastDomainId = null,
        public readonly ?string $transitGatewayId = null,
        public readonly ?string $transitGatewayMulticastDomainArn = null,
        public readonly ?string $ownerId = null,
        public readonly ?TransitGatewayMulticastDomainOptions $options = null,
        TransitGatewayMulticastDomainState|string|null $state = null,
        public readonly ?float $creationTime = null,
        public readonly ?array $tags = null
    ) {
        $this->state = $state === null || $state instanceof TransitGatewayMulticastDomainState ? $state : TransitGatewayMulticastDomainState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::transitGatewayMulticastDomain();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRANSIT_GATEWAY_MULTICAST_DOMAIN_ID = $m[0];
        self::$SCHEMA_TRANSIT_GATEWAY_ID = $m[1];
        self::$SCHEMA_TRANSIT_GATEWAY_MULTICAST_DOMAIN_ARN = $m[2];
        self::$SCHEMA_OWNER_ID = $m[3];
        self::$SCHEMA_OPTIONS = $m[4];
        self::$SCHEMA_STATE = $m[5];
        self::$SCHEMA_CREATION_TIME = $m[6];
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
        if (isset($this->transitGatewayMulticastDomainId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_MULTICAST_DOMAIN_ID, $this->transitGatewayMulticastDomainId, 0);
        }
        if (isset($this->transitGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ID, $this->transitGatewayId, 1);
        }
        if (isset($this->transitGatewayMulticastDomainArn)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_MULTICAST_DOMAIN_ARN, $this->transitGatewayMulticastDomainArn, 2);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 3);
        }
        if (isset($this->options)) {
            $serializer->serializeStruct(self::$SCHEMA_OPTIONS, $this->options, 4);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 5);
        }
        if (isset($this->creationTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATION_TIME, $this->creationTime, 6);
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
            0 => $this->transitGatewayMulticastDomainId,
            1 => $this->transitGatewayId,
            2 => $this->transitGatewayMulticastDomainArn,
            3 => $this->ownerId,
            4 => $this->options,
            5 => $this->state,
            6 => $this->creationTime,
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
            $this->transitGatewayMulticastDomainId,
            $this->transitGatewayId,
            $this->transitGatewayMulticastDomainArn,
            $this->ownerId,
            $this->options,
            $this->state,
            $this->creationTime,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
