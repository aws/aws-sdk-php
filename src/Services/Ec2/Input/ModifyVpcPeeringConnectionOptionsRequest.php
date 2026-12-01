<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\PeeringConnectionOptionsRequest;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyVpcPeeringConnectionOptionsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyVpcPeeringConnectionOptionsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VPC_PEERING_CONNECTION_ID;
    private static Schema $SCHEMA_ACCEPTER_PEERING_CONNECTION_OPTIONS;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_REQUESTER_PEERING_CONNECTION_OPTIONS;

    /**
     * @param ?string $vpcPeeringConnectionId The ID of the VPC peering connection.
     * @param ?PeeringConnectionOptionsRequest $accepterPeeringConnectionOptions The VPC peering connection options for the
     *        accepter VPC.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?PeeringConnectionOptionsRequest $requesterPeeringConnectionOptions The VPC peering connection options for the
     *        requester VPC.
     */
    public function __construct(
        public readonly ?string $vpcPeeringConnectionId = null,
        public readonly ?PeeringConnectionOptionsRequest $accepterPeeringConnectionOptions = null,
        public readonly ?bool $dryRun = null,
        public readonly ?PeeringConnectionOptionsRequest $requesterPeeringConnectionOptions = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyVpcPeeringConnectionOptionsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VPC_PEERING_CONNECTION_ID = $m[0];
        self::$SCHEMA_ACCEPTER_PEERING_CONNECTION_OPTIONS = $m[1];
        self::$SCHEMA_DRY_RUN = $m[2];
        self::$SCHEMA_REQUESTER_PEERING_CONNECTION_OPTIONS = $m[3];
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
        if (isset($this->vpcPeeringConnectionId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_PEERING_CONNECTION_ID, $this->vpcPeeringConnectionId, 0);
        }
        if (isset($this->accepterPeeringConnectionOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_ACCEPTER_PEERING_CONNECTION_OPTIONS, $this->accepterPeeringConnectionOptions, 1);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 2);
        }
        if (isset($this->requesterPeeringConnectionOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_REQUESTER_PEERING_CONNECTION_OPTIONS, $this->requesterPeeringConnectionOptions, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->vpcPeeringConnectionId,
            1 => $this->accepterPeeringConnectionOptions,
            2 => $this->dryRun,
            3 => $this->requesterPeeringConnectionOptions,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->vpcPeeringConnectionId,
            $this->accepterPeeringConnectionOptions,
            $this->dryRun,
            $this->requesterPeeringConnectionOptions
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
