<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\CreateTransitGatewayPeeringAttachmentRequestOptions;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateTransitGatewayPeeringAttachmentRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateTransitGatewayPeeringAttachmentRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ID;
    private static Schema $SCHEMA_PEER_TRANSIT_GATEWAY_ID;
    private static Schema $SCHEMA_PEER_ACCOUNT_ID;
    private static Schema $SCHEMA_PEER_REGION;
    private static Schema $SCHEMA_OPTIONS;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $transitGatewayId The ID of the transit gateway.
     * @param ?string $peerTransitGatewayId The ID of the peer transit gateway with which to create the peering attachment.
     * @param ?string $peerAccountId The ID of the Amazon Web Services account that owns the peer transit gateway.
     * @param ?string $peerRegion The Region where the peer transit gateway is located.
     * @param ?CreateTransitGatewayPeeringAttachmentRequestOptions $options Requests a transit gateway peering attachment.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $transitGatewayId = null,
        public readonly ?string $peerTransitGatewayId = null,
        public readonly ?string $peerAccountId = null,
        public readonly ?string $peerRegion = null,
        public readonly ?CreateTransitGatewayPeeringAttachmentRequestOptions $options = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?bool $dryRun = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createTransitGatewayPeeringAttachmentRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRANSIT_GATEWAY_ID = $m[0];
        self::$SCHEMA_PEER_TRANSIT_GATEWAY_ID = $m[1];
        self::$SCHEMA_PEER_ACCOUNT_ID = $m[2];
        self::$SCHEMA_PEER_REGION = $m[3];
        self::$SCHEMA_OPTIONS = $m[4];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[5];
        self::$SCHEMA_DRY_RUN = $m[6];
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
        if (isset($this->peerTransitGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_PEER_TRANSIT_GATEWAY_ID, $this->peerTransitGatewayId, 1);
        }
        if (isset($this->peerAccountId)) {
            $serializer->serializeString(self::$SCHEMA_PEER_ACCOUNT_ID, $this->peerAccountId, 2);
        }
        if (isset($this->peerRegion)) {
            $serializer->serializeString(self::$SCHEMA_PEER_REGION, $this->peerRegion, 3);
        }
        if (isset($this->options)) {
            $serializer->serializeStruct(self::$SCHEMA_OPTIONS, $this->options, 4);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 5);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->transitGatewayId,
            1 => $this->peerTransitGatewayId,
            2 => $this->peerAccountId,
            3 => $this->peerRegion,
            4 => $this->options,
            5 => $this->tagSpecifications,
            6 => $this->dryRun,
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
            $this->peerTransitGatewayId,
            $this->peerAccountId,
            $this->peerRegion,
            $this->options,
            $this->tagSpecifications,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
