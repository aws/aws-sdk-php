<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\TransitGatewayConnectRequestBgpOptions;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateTransitGatewayConnectPeerRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateTransitGatewayConnectPeerRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID;
    private static Schema $SCHEMA_PEER_ADDRESS;
    private static Schema $SCHEMA_INSIDE_CIDR_BLOCKS;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ADDRESS;
    private static Schema $SCHEMA_BGP_OPTIONS;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $transitGatewayAttachmentId The ID of the Connect attachment.
     * @param ?string $peerAddress The peer IP address (GRE outer IP address) on the appliance side of the Connect peer.
     * @param list<string>|null $insideCidrBlocks
     * @param ?string $transitGatewayAddress The peer IP address (GRE outer IP address) on the transit gateway side of the
     *        Connect peer, which must be specified from a transit gateway CIDR block. If not specified, Amazon
     * automatically
     *        assigns the first available IP address from the transit gateway CIDR block.
     * @param ?TransitGatewayConnectRequestBgpOptions $bgpOptions The BGP options for the Connect peer.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $transitGatewayAttachmentId = null,
        public readonly ?string $peerAddress = null,
        public readonly ?array $insideCidrBlocks = null,
        public readonly ?string $transitGatewayAddress = null,
        public readonly ?TransitGatewayConnectRequestBgpOptions $bgpOptions = null,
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
        $s = Schemas::createTransitGatewayConnectPeerRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID = $m[0];
        self::$SCHEMA_PEER_ADDRESS = $m[1];
        self::$SCHEMA_INSIDE_CIDR_BLOCKS = $m[2];
        self::$SCHEMA_TRANSIT_GATEWAY_ADDRESS = $m[3];
        self::$SCHEMA_BGP_OPTIONS = $m[4];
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
        if (isset($this->transitGatewayAttachmentId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID, $this->transitGatewayAttachmentId, 0);
        }
        if (isset($this->peerAddress)) {
            $serializer->serializeString(self::$SCHEMA_PEER_ADDRESS, $this->peerAddress, 1);
        }
        if (isset($this->insideCidrBlocks)) {
            $serializer->serializeList(self::$SCHEMA_INSIDE_CIDR_BLOCKS, $this->insideCidrBlocks, 2);
        }
        if (isset($this->transitGatewayAddress)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ADDRESS, $this->transitGatewayAddress, 3);
        }
        if (isset($this->bgpOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_BGP_OPTIONS, $this->bgpOptions, 4);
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
            0 => $this->transitGatewayAttachmentId,
            1 => $this->peerAddress,
            2 => $this->insideCidrBlocks,
            3 => $this->transitGatewayAddress,
            4 => $this->bgpOptions,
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
            $this->transitGatewayAttachmentId,
            $this->peerAddress,
            $this->insideCidrBlocks,
            $this->transitGatewayAddress,
            $this->bgpOptions,
            $this->tagSpecifications,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
