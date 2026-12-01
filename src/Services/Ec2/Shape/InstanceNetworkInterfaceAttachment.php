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
 * Describes a network interface attachment.
 */
final class InstanceNetworkInterfaceAttachment implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceNetworkInterfaceAttachment';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ATTACH_TIME;
    private static Schema $SCHEMA_ATTACHMENT_ID;
    private static Schema $SCHEMA_DELETE_ON_TERMINATION;
    private static Schema $SCHEMA_DEVICE_INDEX;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_NETWORK_CARD_INDEX;
    private static Schema $SCHEMA_ENA_SRD_SPECIFICATION;
    private static Schema $SCHEMA_ENA_QUEUE_COUNT;

    public readonly ?AttachmentStatus $status;

    /**
     * @param ?float $attachTime The time stamp when the attachment initiated.
     * @param ?string $attachmentId The ID of the network interface attachment.
     * @param ?bool $deleteOnTermination Indicates whether the network interface is deleted when the instance is terminated.
     * @param ?int $deviceIndex The index of the device on the instance for the network interface attachment.
     * @param ?AttachmentStatus $status The attachment state.
     * @param ?int $networkCardIndex The index of the network card.
     * @param ?InstanceAttachmentEnaSrdSpecification $enaSrdSpecification Contains the ENA Express settings for the network
     *        interface that's attached to the instance.
     * @param ?int $enaQueueCount The number of ENA queues created with the instance.
     */
    public function __construct(
        public readonly ?float $attachTime = null,
        public readonly ?string $attachmentId = null,
        public readonly ?bool $deleteOnTermination = null,
        public readonly ?int $deviceIndex = null,
        AttachmentStatus|string|null $status = null,
        public readonly ?int $networkCardIndex = null,
        public readonly ?InstanceAttachmentEnaSrdSpecification $enaSrdSpecification = null,
        public readonly ?int $enaQueueCount = null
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
        $s = Schemas::instanceNetworkInterfaceAttachment();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ATTACH_TIME = $m[0];
        self::$SCHEMA_ATTACHMENT_ID = $m[1];
        self::$SCHEMA_DELETE_ON_TERMINATION = $m[2];
        self::$SCHEMA_DEVICE_INDEX = $m[3];
        self::$SCHEMA_STATUS = $m[4];
        self::$SCHEMA_NETWORK_CARD_INDEX = $m[5];
        self::$SCHEMA_ENA_SRD_SPECIFICATION = $m[6];
        self::$SCHEMA_ENA_QUEUE_COUNT = $m[7];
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
        if (isset($this->attachmentId)) {
            $serializer->serializeString(self::$SCHEMA_ATTACHMENT_ID, $this->attachmentId, 1);
        }
        if (isset($this->deleteOnTermination)) {
            $serializer->serializeBoolean(self::$SCHEMA_DELETE_ON_TERMINATION, $this->deleteOnTermination, 2);
        }
        if (isset($this->deviceIndex)) {
            $serializer->serializeInteger(self::$SCHEMA_DEVICE_INDEX, $this->deviceIndex, 3);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 4);
        }
        if (isset($this->networkCardIndex)) {
            $serializer->serializeInteger(self::$SCHEMA_NETWORK_CARD_INDEX, $this->networkCardIndex, 5);
        }
        if (isset($this->enaSrdSpecification)) {
            $serializer->serializeStruct(self::$SCHEMA_ENA_SRD_SPECIFICATION, $this->enaSrdSpecification, 6);
        }
        if (isset($this->enaQueueCount)) {
            $serializer->serializeInteger(self::$SCHEMA_ENA_QUEUE_COUNT, $this->enaQueueCount, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->attachTime,
            1 => $this->attachmentId,
            2 => $this->deleteOnTermination,
            3 => $this->deviceIndex,
            4 => $this->status,
            5 => $this->networkCardIndex,
            6 => $this->enaSrdSpecification,
            7 => $this->enaQueueCount,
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
            $this->attachmentId,
            $this->deleteOnTermination,
            $this->deviceIndex,
            $this->status,
            $this->networkCardIndex,
            $this->enaSrdSpecification,
            $this->enaQueueCount
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
