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
 * Describes the attachment of a secondary interface to an instance.
 */
final class SecondaryInterfaceAttachment implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SecondaryInterfaceAttachment';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ATTACHMENT_ID;
    private static Schema $SCHEMA_ATTACH_TIME;
    private static Schema $SCHEMA_DELETE_ON_TERMINATION;
    private static Schema $SCHEMA_DEVICE_INDEX;
    private static Schema $SCHEMA_ENA_QUEUE_COUNT;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_INSTANCE_OWNER_ID;
    private static Schema $SCHEMA_NETWORK_CARD_INDEX;
    private static Schema $SCHEMA_STATUS;

    public readonly ?AttachmentStatus $status;

    /**
     * @param ?string $attachmentId The ID of the attachment.
     * @param ?float $attachTime The timestamp when the attachment was created.
     * @param ?bool $deleteOnTermination Indicates whether the secondary interface is deleted when the instance is
     *        terminated. The only supported value for this field is true.
     * @param ?int $deviceIndex The device index of the secondary interface.
     * @param ?int $enaQueueCount The number of ENA queues for the secondary interface. This value is returned only for
     *        secondary interfaces in virtual-edge secondary networks.
     * @param ?string $instanceId The ID of the instance to which the secondary interface is attached.
     * @param ?string $instanceOwnerId The Amazon Web Services account ID of the owner of the instance.
     * @param ?int $networkCardIndex The index of the network card.
     * @param ?AttachmentStatus $status The attachment state.
     */
    public function __construct(
        public readonly ?string $attachmentId = null,
        public readonly ?float $attachTime = null,
        public readonly ?bool $deleteOnTermination = null,
        public readonly ?int $deviceIndex = null,
        public readonly ?int $enaQueueCount = null,
        public readonly ?string $instanceId = null,
        public readonly ?string $instanceOwnerId = null,
        public readonly ?int $networkCardIndex = null,
        AttachmentStatus|string|null $status = null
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
        $s = Schemas::secondaryInterfaceAttachment();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ATTACHMENT_ID = $m[0];
        self::$SCHEMA_ATTACH_TIME = $m[1];
        self::$SCHEMA_DELETE_ON_TERMINATION = $m[2];
        self::$SCHEMA_DEVICE_INDEX = $m[3];
        self::$SCHEMA_ENA_QUEUE_COUNT = $m[4];
        self::$SCHEMA_INSTANCE_ID = $m[5];
        self::$SCHEMA_INSTANCE_OWNER_ID = $m[6];
        self::$SCHEMA_NETWORK_CARD_INDEX = $m[7];
        self::$SCHEMA_STATUS = $m[8];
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
        if (isset($this->attachTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_ATTACH_TIME, $this->attachTime, 1);
        }
        if (isset($this->deleteOnTermination)) {
            $serializer->serializeBoolean(self::$SCHEMA_DELETE_ON_TERMINATION, $this->deleteOnTermination, 2);
        }
        if (isset($this->deviceIndex)) {
            $serializer->serializeInteger(self::$SCHEMA_DEVICE_INDEX, $this->deviceIndex, 3);
        }
        if (isset($this->enaQueueCount)) {
            $serializer->serializeInteger(self::$SCHEMA_ENA_QUEUE_COUNT, $this->enaQueueCount, 4);
        }
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 5);
        }
        if (isset($this->instanceOwnerId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_OWNER_ID, $this->instanceOwnerId, 6);
        }
        if (isset($this->networkCardIndex)) {
            $serializer->serializeInteger(self::$SCHEMA_NETWORK_CARD_INDEX, $this->networkCardIndex, 7);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->attachmentId,
            1 => $this->attachTime,
            2 => $this->deleteOnTermination,
            3 => $this->deviceIndex,
            4 => $this->enaQueueCount,
            5 => $this->instanceId,
            6 => $this->instanceOwnerId,
            7 => $this->networkCardIndex,
            8 => $this->status,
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
            $this->attachTime,
            $this->deleteOnTermination,
            $this->deviceIndex,
            $this->enaQueueCount,
            $this->instanceId,
            $this->instanceOwnerId,
            $this->networkCardIndex,
            $this->status
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
