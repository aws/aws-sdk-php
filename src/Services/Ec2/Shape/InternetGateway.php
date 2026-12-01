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
 * Describes an internet gateway.
 */
final class InternetGateway implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InternetGateway';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ATTACHMENTS;
    private static Schema $SCHEMA_INTERNET_GATEWAY_ID;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_TAGS;

    /**
     * @param list<\Aws\Services\Ec2\Shape\InternetGatewayAttachment>|null $attachments
     * @param ?string $internetGatewayId The ID of the internet gateway.
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the internet gateway.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?array $attachments = null,
        public readonly ?string $internetGatewayId = null,
        public readonly ?string $ownerId = null,
        public readonly ?array $tags = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::internetGateway();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ATTACHMENTS = $m[0];
        self::$SCHEMA_INTERNET_GATEWAY_ID = $m[1];
        self::$SCHEMA_OWNER_ID = $m[2];
        self::$SCHEMA_TAGS = $m[3];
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
        if (isset($this->attachments)) {
            $serializer->serializeList(self::$SCHEMA_ATTACHMENTS, $this->attachments, 0);
        }
        if (isset($this->internetGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_INTERNET_GATEWAY_ID, $this->internetGatewayId, 1);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 2);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->attachments,
            1 => $this->internetGatewayId,
            2 => $this->ownerId,
            3 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->attachments,
            $this->internetGatewayId,
            $this->ownerId,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
