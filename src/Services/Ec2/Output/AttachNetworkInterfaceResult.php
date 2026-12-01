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
 * Contains the output of AttachNetworkInterface.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class AttachNetworkInterfaceResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AttachNetworkInterfaceResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ATTACHMENT_ID;
    private static Schema $SCHEMA_NETWORK_CARD_INDEX;

    /**
     * @param ?string $attachmentId The ID of the network interface attachment.
     * @param ?int $networkCardIndex The index of the network card.
     */
    public function __construct(
        public readonly ?string $attachmentId = null,
        public readonly ?int $networkCardIndex = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::attachNetworkInterfaceResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ATTACHMENT_ID = $m[0];
        self::$SCHEMA_NETWORK_CARD_INDEX = $m[1];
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
        if (isset($this->attachmentId)) {
            $serializer->serializeString(self::$SCHEMA_ATTACHMENT_ID, $this->attachmentId, 0);
        }
        if (isset($this->networkCardIndex)) {
            $serializer->serializeInteger(self::$SCHEMA_NETWORK_CARD_INDEX, $this->networkCardIndex, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->attachmentId,
            1 => $this->networkCardIndex,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->attachmentId,
            $this->networkCardIndex
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
