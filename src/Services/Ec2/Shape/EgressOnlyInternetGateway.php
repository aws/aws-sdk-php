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
 * Describes an egress-only internet gateway.
 */
final class EgressOnlyInternetGateway implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#EgressOnlyInternetGateway';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ATTACHMENTS;
    private static Schema $SCHEMA_EGRESS_ONLY_INTERNET_GATEWAY_ID;
    private static Schema $SCHEMA_TAGS;

    /**
     * @param list<\Aws\Services\Ec2\Shape\InternetGatewayAttachment>|null $attachments
     * @param ?string $egressOnlyInternetGatewayId The ID of the egress-only internet gateway.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?array $attachments = null,
        public readonly ?string $egressOnlyInternetGatewayId = null,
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
        $s = Schemas::egressOnlyInternetGateway();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ATTACHMENTS = $m[0];
        self::$SCHEMA_EGRESS_ONLY_INTERNET_GATEWAY_ID = $m[1];
        self::$SCHEMA_TAGS = $m[2];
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
        if (isset($this->egressOnlyInternetGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_EGRESS_ONLY_INTERNET_GATEWAY_ID, $this->egressOnlyInternetGatewayId, 1);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->attachments,
            1 => $this->egressOnlyInternetGatewayId,
            2 => $this->tags,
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
            $this->egressOnlyInternetGatewayId,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
