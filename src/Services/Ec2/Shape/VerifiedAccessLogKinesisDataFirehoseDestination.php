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
 * Options for Kinesis as a logging destination.
 */
final class VerifiedAccessLogKinesisDataFirehoseDestination implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VerifiedAccessLogKinesisDataFirehoseDestination';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ENABLED;
    private static Schema $SCHEMA_DELIVERY_STATUS;
    private static Schema $SCHEMA_DELIVERY_STREAM;

    /**
     * @param ?bool $enabled Indicates whether logging is enabled.
     * @param ?VerifiedAccessLogDeliveryStatus $deliveryStatus The delivery status.
     * @param ?string $deliveryStream The ID of the delivery stream.
     */
    public function __construct(
        public readonly ?bool $enabled = null,
        public readonly ?VerifiedAccessLogDeliveryStatus $deliveryStatus = null,
        public readonly ?string $deliveryStream = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::verifiedAccessLogKinesisDataFirehoseDestination();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ENABLED = $m[0];
        self::$SCHEMA_DELIVERY_STATUS = $m[1];
        self::$SCHEMA_DELIVERY_STREAM = $m[2];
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
        if (isset($this->enabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENABLED, $this->enabled, 0);
        }
        if (isset($this->deliveryStatus)) {
            $serializer->serializeStruct(self::$SCHEMA_DELIVERY_STATUS, $this->deliveryStatus, 1);
        }
        if (isset($this->deliveryStream)) {
            $serializer->serializeString(self::$SCHEMA_DELIVERY_STREAM, $this->deliveryStream, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->enabled,
            1 => $this->deliveryStatus,
            2 => $this->deliveryStream,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->enabled,
            $this->deliveryStatus,
            $this->deliveryStream
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
