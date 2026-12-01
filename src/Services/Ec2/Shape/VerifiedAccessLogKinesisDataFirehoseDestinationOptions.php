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
 * Describes Amazon Kinesis Data Firehose logging options.
 */
final class VerifiedAccessLogKinesisDataFirehoseDestinationOptions implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VerifiedAccessLogKinesisDataFirehoseDestinationOptions';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ENABLED;
    private static Schema $SCHEMA_DELIVERY_STREAM;

    /**
     * @param ?bool $enabled Indicates whether logging is enabled.
     * @param ?string $deliveryStream The ID of the delivery stream.
     */
    public function __construct(
        public readonly ?bool $enabled = null,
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
        $s = Schemas::verifiedAccessLogKinesisDataFirehoseDestinationOptions();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ENABLED = $m[0];
        self::$SCHEMA_DELIVERY_STREAM = $m[1];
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
        if (isset($this->deliveryStream)) {
            $serializer->serializeString(self::$SCHEMA_DELIVERY_STREAM, $this->deliveryStream, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->enabled,
            1 => $this->deliveryStream,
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
            $this->deliveryStream
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
