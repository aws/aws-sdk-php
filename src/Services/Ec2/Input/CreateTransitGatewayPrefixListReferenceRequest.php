<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateTransitGatewayPrefixListReferenceRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateTransitGatewayPrefixListReferenceRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ROUTE_TABLE_ID;
    private static Schema $SCHEMA_PREFIX_LIST_ID;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID;
    private static Schema $SCHEMA_BLACKHOLE;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $transitGatewayRouteTableId The ID of the transit gateway route table.
     * @param ?string $prefixListId The ID of the prefix list that is used for destination matches.
     * @param ?string $transitGatewayAttachmentId The ID of the attachment to which traffic is routed.
     * @param ?bool $blackhole Indicates whether to drop traffic that matches this route.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $transitGatewayRouteTableId = null,
        public readonly ?string $prefixListId = null,
        public readonly ?string $transitGatewayAttachmentId = null,
        public readonly ?bool $blackhole = null,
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
        $s = Schemas::createTransitGatewayPrefixListReferenceRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRANSIT_GATEWAY_ROUTE_TABLE_ID = $m[0];
        self::$SCHEMA_PREFIX_LIST_ID = $m[1];
        self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID = $m[2];
        self::$SCHEMA_BLACKHOLE = $m[3];
        self::$SCHEMA_DRY_RUN = $m[4];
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
        if (isset($this->transitGatewayRouteTableId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ROUTE_TABLE_ID, $this->transitGatewayRouteTableId, 0);
        }
        if (isset($this->prefixListId)) {
            $serializer->serializeString(self::$SCHEMA_PREFIX_LIST_ID, $this->prefixListId, 1);
        }
        if (isset($this->transitGatewayAttachmentId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID, $this->transitGatewayAttachmentId, 2);
        }
        if (isset($this->blackhole)) {
            $serializer->serializeBoolean(self::$SCHEMA_BLACKHOLE, $this->blackhole, 3);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->transitGatewayRouteTableId,
            1 => $this->prefixListId,
            2 => $this->transitGatewayAttachmentId,
            3 => $this->blackhole,
            4 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->transitGatewayRouteTableId,
            $this->prefixListId,
            $this->transitGatewayAttachmentId,
            $this->blackhole,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
