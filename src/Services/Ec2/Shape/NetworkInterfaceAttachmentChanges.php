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
 * Describes an attachment change.
 */
final class NetworkInterfaceAttachmentChanges implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#NetworkInterfaceAttachmentChanges';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DEFAULT_ENA_QUEUE_COUNT;
    private static Schema $SCHEMA_ENA_QUEUE_COUNT;
    private static Schema $SCHEMA_ATTACHMENT_ID;
    private static Schema $SCHEMA_DELETE_ON_TERMINATION;

    /**
     * @param ?bool $defaultEnaQueueCount The default number of the ENA queues.
     * @param ?int $enaQueueCount The number of ENA queues to be created with the instance.
     * @param ?string $attachmentId The ID of the network interface attachment.
     * @param ?bool $deleteOnTermination Indicates whether the network interface is deleted when the instance is terminated.
     */
    public function __construct(
        public readonly ?bool $defaultEnaQueueCount = null,
        public readonly ?int $enaQueueCount = null,
        public readonly ?string $attachmentId = null,
        public readonly ?bool $deleteOnTermination = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::networkInterfaceAttachmentChanges();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DEFAULT_ENA_QUEUE_COUNT = $m[0];
        self::$SCHEMA_ENA_QUEUE_COUNT = $m[1];
        self::$SCHEMA_ATTACHMENT_ID = $m[2];
        self::$SCHEMA_DELETE_ON_TERMINATION = $m[3];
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
        if (isset($this->defaultEnaQueueCount)) {
            $serializer->serializeBoolean(self::$SCHEMA_DEFAULT_ENA_QUEUE_COUNT, $this->defaultEnaQueueCount, 0);
        }
        if (isset($this->enaQueueCount)) {
            $serializer->serializeInteger(self::$SCHEMA_ENA_QUEUE_COUNT, $this->enaQueueCount, 1);
        }
        if (isset($this->attachmentId)) {
            $serializer->serializeString(self::$SCHEMA_ATTACHMENT_ID, $this->attachmentId, 2);
        }
        if (isset($this->deleteOnTermination)) {
            $serializer->serializeBoolean(self::$SCHEMA_DELETE_ON_TERMINATION, $this->deleteOnTermination, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->defaultEnaQueueCount,
            1 => $this->enaQueueCount,
            2 => $this->attachmentId,
            3 => $this->deleteOnTermination,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->defaultEnaQueueCount,
            $this->enaQueueCount,
            $this->attachmentId,
            $this->deleteOnTermination
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
