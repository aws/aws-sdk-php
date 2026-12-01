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
 * Describes a VPC attachment.
 */
final class TransitGatewayVpcAttachment implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayVpcAttachment';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ID;
    private static Schema $SCHEMA_VPC_ID;
    private static Schema $SCHEMA_VPC_OWNER_ID;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_SUBNET_IDS;
    private static Schema $SCHEMA_CREATION_TIME;
    private static Schema $SCHEMA_OPTIONS;
    private static Schema $SCHEMA_TAGS;

    public readonly ?TransitGatewayAttachmentState $state;

    /**
     * @param ?string $transitGatewayAttachmentId The ID of the attachment.
     * @param ?string $transitGatewayId The ID of the transit gateway.
     * @param ?string $vpcId The ID of the VPC.
     * @param ?string $vpcOwnerId The ID of the Amazon Web Services account that owns the VPC.
     * @param ?TransitGatewayAttachmentState $state The state of the VPC attachment. Note that the initiating state has been
     *        deprecated.
     * @param list<string>|null $subnetIds
     * @param ?float $creationTime The creation time.
     * @param ?TransitGatewayVpcAttachmentOptions $options The VPC attachment options.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $transitGatewayAttachmentId = null,
        public readonly ?string $transitGatewayId = null,
        public readonly ?string $vpcId = null,
        public readonly ?string $vpcOwnerId = null,
        TransitGatewayAttachmentState|string|null $state = null,
        public readonly ?array $subnetIds = null,
        public readonly ?float $creationTime = null,
        public readonly ?TransitGatewayVpcAttachmentOptions $options = null,
        public readonly ?array $tags = null
    ) {
        $this->state = $state === null || $state instanceof TransitGatewayAttachmentState ? $state : TransitGatewayAttachmentState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::transitGatewayVpcAttachment();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID = $m[0];
        self::$SCHEMA_TRANSIT_GATEWAY_ID = $m[1];
        self::$SCHEMA_VPC_ID = $m[2];
        self::$SCHEMA_VPC_OWNER_ID = $m[3];
        self::$SCHEMA_STATE = $m[4];
        self::$SCHEMA_SUBNET_IDS = $m[5];
        self::$SCHEMA_CREATION_TIME = $m[6];
        self::$SCHEMA_OPTIONS = $m[7];
        self::$SCHEMA_TAGS = $m[8];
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
        if (isset($this->transitGatewayAttachmentId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID, $this->transitGatewayAttachmentId, 0);
        }
        if (isset($this->transitGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ID, $this->transitGatewayId, 1);
        }
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 2);
        }
        if (isset($this->vpcOwnerId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_OWNER_ID, $this->vpcOwnerId, 3);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 4);
        }
        if (isset($this->subnetIds)) {
            $serializer->serializeList(self::$SCHEMA_SUBNET_IDS, $this->subnetIds, 5);
        }
        if (isset($this->creationTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATION_TIME, $this->creationTime, 6);
        }
        if (isset($this->options)) {
            $serializer->serializeStruct(self::$SCHEMA_OPTIONS, $this->options, 7);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->transitGatewayAttachmentId,
            1 => $this->transitGatewayId,
            2 => $this->vpcId,
            3 => $this->vpcOwnerId,
            4 => $this->state,
            5 => $this->subnetIds,
            6 => $this->creationTime,
            7 => $this->options,
            8 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->transitGatewayAttachmentId,
            $this->transitGatewayId,
            $this->vpcId,
            $this->vpcOwnerId,
            $this->state,
            $this->subnetIds,
            $this->creationTime,
            $this->options,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
