<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class DescribeTransitGatewayAttachmentsResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DescribeTransitGatewayAttachmentsResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ATTACHMENTS;
    private static Schema $SCHEMA_NEXT_TOKEN;

    /**
     * @param list<\Aws\Services\Ec2\Shape\TransitGatewayAttachment>|null $transitGatewayAttachments
     * @param ?string $nextToken The token to use to retrieve the next page of results. This value is null when there are no
     *        more results to return.
     */
    public function __construct(
        public readonly ?array $transitGatewayAttachments = null,
        public readonly ?string $nextToken = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::describeTransitGatewayAttachmentsResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENTS = $m[0];
        self::$SCHEMA_NEXT_TOKEN = $m[1];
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
        if (isset($this->transitGatewayAttachments)) {
            $serializer->serializeList(self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENTS, $this->transitGatewayAttachments, 0);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->transitGatewayAttachments,
            1 => $this->nextToken,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->transitGatewayAttachments,
            $this->nextToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
