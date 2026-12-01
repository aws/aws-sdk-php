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
 * Describes a route attachment.
 */
final class TransitGatewayRouteAttachment implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayRouteAttachment';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RESOURCE_ID;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID;
    private static Schema $SCHEMA_RESOURCE_TYPE;

    public readonly ?TransitGatewayAttachmentResourceType $resourceType;

    /**
     * @param ?string $resourceId The ID of the resource.
     * @param ?string $transitGatewayAttachmentId The ID of the attachment.
     * @param ?TransitGatewayAttachmentResourceType $resourceType The resource type. Note that the tgw-peering resource type
     *        has been deprecated.
     */
    public function __construct(
        public readonly ?string $resourceId = null,
        public readonly ?string $transitGatewayAttachmentId = null,
        TransitGatewayAttachmentResourceType|string|null $resourceType = null
    ) {
        $this->resourceType = $resourceType === null || $resourceType instanceof TransitGatewayAttachmentResourceType ? $resourceType : TransitGatewayAttachmentResourceType::fromValue($resourceType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::transitGatewayRouteAttachment();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RESOURCE_ID = $m[0];
        self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID = $m[1];
        self::$SCHEMA_RESOURCE_TYPE = $m[2];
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
        if (isset($this->resourceId)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_ID, $this->resourceId, 0);
        }
        if (isset($this->transitGatewayAttachmentId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID, $this->transitGatewayAttachmentId, 1);
        }
        if (isset($this->resourceType)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_TYPE, $this->resourceType->value, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->resourceId,
            1 => $this->transitGatewayAttachmentId,
            2 => $this->resourceType,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->resourceId,
            $this->transitGatewayAttachmentId,
            $this->resourceType
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
