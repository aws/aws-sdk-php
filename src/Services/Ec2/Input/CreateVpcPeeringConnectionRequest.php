<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\CreatePeeringConnectionOptionsRequest;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateVpcPeeringConnectionRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateVpcPeeringConnectionRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VPC_ID;
    private static Schema $SCHEMA_PEER_REGION;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_REQUESTER_PEERING_CONNECTION_OPTIONS;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_PEER_VPC_ID;
    private static Schema $SCHEMA_PEER_OWNER_ID;

    /**
     * @param ?string $vpcId The ID of the requester VPC. You must specify this parameter in the request.
     * @param ?string $peerRegion The Region code for the accepter VPC, if the accepter VPC is located in a Region other
     *        than the Region in which you make the request. Default: The Region in which you make the request.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?CreatePeeringConnectionOptionsRequest $requesterPeeringConnectionOptions The VPC peering connection options
     *        to apply to the requester VPC.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $peerVpcId The ID of the VPC with which you are creating the VPC peering connection. You must specify
     *        this parameter in the request.
     * @param ?string $peerOwnerId The Amazon Web Services account ID of the owner of the accepter VPC. Default: Your Amazon
     *        Web Services account ID
     */
    public function __construct(
        public readonly ?string $vpcId = null,
        public readonly ?string $peerRegion = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?CreatePeeringConnectionOptionsRequest $requesterPeeringConnectionOptions = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $peerVpcId = null,
        public readonly ?string $peerOwnerId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createVpcPeeringConnectionRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VPC_ID = $m[0];
        self::$SCHEMA_PEER_REGION = $m[1];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[2];
        self::$SCHEMA_REQUESTER_PEERING_CONNECTION_OPTIONS = $m[3];
        self::$SCHEMA_DRY_RUN = $m[4];
        self::$SCHEMA_PEER_VPC_ID = $m[5];
        self::$SCHEMA_PEER_OWNER_ID = $m[6];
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
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 0);
        }
        if (isset($this->peerRegion)) {
            $serializer->serializeString(self::$SCHEMA_PEER_REGION, $this->peerRegion, 1);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 2);
        }
        if (isset($this->requesterPeeringConnectionOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_REQUESTER_PEERING_CONNECTION_OPTIONS, $this->requesterPeeringConnectionOptions, 3);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 4);
        }
        if (isset($this->peerVpcId)) {
            $serializer->serializeString(self::$SCHEMA_PEER_VPC_ID, $this->peerVpcId, 5);
        }
        if (isset($this->peerOwnerId)) {
            $serializer->serializeString(self::$SCHEMA_PEER_OWNER_ID, $this->peerOwnerId, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->vpcId,
            1 => $this->peerRegion,
            2 => $this->tagSpecifications,
            3 => $this->requesterPeeringConnectionOptions,
            4 => $this->dryRun,
            5 => $this->peerVpcId,
            6 => $this->peerOwnerId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->vpcId,
            $this->peerRegion,
            $this->tagSpecifications,
            $this->requesterPeeringConnectionOptions,
            $this->dryRun,
            $this->peerVpcId,
            $this->peerOwnerId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
