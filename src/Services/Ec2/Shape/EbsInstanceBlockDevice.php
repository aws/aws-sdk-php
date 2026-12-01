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
 * Describes a parameter used to set up an EBS volume in a block device mapping.
 */
final class EbsInstanceBlockDevice implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#EbsInstanceBlockDevice';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ATTACH_TIME;
    private static Schema $SCHEMA_DELETE_ON_TERMINATION;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_VOLUME_ID;
    private static Schema $SCHEMA_ASSOCIATED_RESOURCE;
    private static Schema $SCHEMA_VOLUME_OWNER_ID;
    private static Schema $SCHEMA_OPERATOR;
    private static Schema $SCHEMA_EBS_CARD_INDEX;

    public readonly ?AttachmentStatus $status;

    /**
     * @param ?float $attachTime The time stamp when the attachment initiated.
     * @param ?bool $deleteOnTermination Indicates whether the volume is deleted on instance termination.
     * @param ?AttachmentStatus $status The attachment state.
     * @param ?string $volumeId The ID of the EBS volume.
     * @param ?string $associatedResource The ARN of the Amazon Web Services-managed resource to which the volume is
     *        attached.
     * @param ?string $volumeOwnerId The ID of the Amazon Web Services account that owns the volume. This parameter is
     *        returned only for volumes that are attached to Amazon Web Services-managed resources.
     * @param ?OperatorResponse $operator The service provider that manages the EBS volume.
     * @param ?int $ebsCardIndex The index of the EBS card. Some instance types support multiple EBS cards. The default EBS
     *        card index is 0.
     */
    public function __construct(
        public readonly ?float $attachTime = null,
        public readonly ?bool $deleteOnTermination = null,
        AttachmentStatus|string|null $status = null,
        public readonly ?string $volumeId = null,
        public readonly ?string $associatedResource = null,
        public readonly ?string $volumeOwnerId = null,
        public readonly ?OperatorResponse $operator = null,
        public readonly ?int $ebsCardIndex = null
    ) {
        $this->status = $status === null || $status instanceof AttachmentStatus ? $status : AttachmentStatus::fromValue($status);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ebsInstanceBlockDevice();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ATTACH_TIME = $m[0];
        self::$SCHEMA_DELETE_ON_TERMINATION = $m[1];
        self::$SCHEMA_STATUS = $m[2];
        self::$SCHEMA_VOLUME_ID = $m[3];
        self::$SCHEMA_ASSOCIATED_RESOURCE = $m[4];
        self::$SCHEMA_VOLUME_OWNER_ID = $m[5];
        self::$SCHEMA_OPERATOR = $m[6];
        self::$SCHEMA_EBS_CARD_INDEX = $m[7];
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
        if (isset($this->attachTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_ATTACH_TIME, $this->attachTime, 0);
        }
        if (isset($this->deleteOnTermination)) {
            $serializer->serializeBoolean(self::$SCHEMA_DELETE_ON_TERMINATION, $this->deleteOnTermination, 1);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 2);
        }
        if (isset($this->volumeId)) {
            $serializer->serializeString(self::$SCHEMA_VOLUME_ID, $this->volumeId, 3);
        }
        if (isset($this->associatedResource)) {
            $serializer->serializeString(self::$SCHEMA_ASSOCIATED_RESOURCE, $this->associatedResource, 4);
        }
        if (isset($this->volumeOwnerId)) {
            $serializer->serializeString(self::$SCHEMA_VOLUME_OWNER_ID, $this->volumeOwnerId, 5);
        }
        if (isset($this->operator)) {
            $serializer->serializeStruct(self::$SCHEMA_OPERATOR, $this->operator, 6);
        }
        if (isset($this->ebsCardIndex)) {
            $serializer->serializeInteger(self::$SCHEMA_EBS_CARD_INDEX, $this->ebsCardIndex, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->attachTime,
            1 => $this->deleteOnTermination,
            2 => $this->status,
            3 => $this->volumeId,
            4 => $this->associatedResource,
            5 => $this->volumeOwnerId,
            6 => $this->operator,
            7 => $this->ebsCardIndex,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->attachTime,
            $this->deleteOnTermination,
            $this->status,
            $this->volumeId,
            $this->associatedResource,
            $this->volumeOwnerId,
            $this->operator,
            $this->ebsCardIndex
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
