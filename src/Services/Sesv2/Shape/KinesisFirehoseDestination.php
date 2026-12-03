<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * An object that defines an Amazon Kinesis Data Firehose destination for email events. You can use Amazon Kinesis Data
 * Firehose to stream data to other services, such as Amazon S3 and Amazon Redshift.
 */
final class KinesisFirehoseDestination implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#KinesisFirehoseDestination';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IAM_ROLE_ARN;
    private static Schema $SCHEMA_DELIVERY_STREAM_ARN;

    /**
     * @param ?string $iamRoleArn The Amazon Resource Name (ARN) of the IAM role that the Amazon SES API v2 uses to send
     *        email events to the Amazon Kinesis Data Firehose stream.
     * @param ?string $deliveryStreamArn The Amazon Resource Name (ARN) of the Amazon Kinesis Data Firehose stream that the
     *        Amazon SES API v2 sends email events to.
     */
    public function __construct(
        public readonly ?string $iamRoleArn = null,
        public readonly ?string $deliveryStreamArn = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::kinesisFirehoseDestination();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IAM_ROLE_ARN = $m[0];
        self::$SCHEMA_DELIVERY_STREAM_ARN = $m[1];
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
        if (isset($this->iamRoleArn)) {
            $serializer->serializeString(self::$SCHEMA_IAM_ROLE_ARN, $this->iamRoleArn, 0);
        }
        if (isset($this->deliveryStreamArn)) {
            $serializer->serializeString(self::$SCHEMA_DELIVERY_STREAM_ARN, $this->deliveryStreamArn, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->iamRoleArn,
            1 => $this->deliveryStreamArn,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->iamRoleArn,
            $this->deliveryStreamArn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
