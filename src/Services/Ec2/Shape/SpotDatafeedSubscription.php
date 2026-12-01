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
 * Describes the data feed for a Spot Instance.
 */
final class SpotDatafeedSubscription implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SpotDatafeedSubscription';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_BUCKET;
    private static Schema $SCHEMA_FAULT;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_PREFIX;
    private static Schema $SCHEMA_STATE;

    public readonly ?DatafeedSubscriptionState $state;

    /**
     * @param ?string $bucket The name of the Amazon S3 bucket where the Spot Instance data feed is located.
     * @param ?SpotInstanceStateFault $fault The fault codes for the Spot Instance request, if any.
     * @param ?string $ownerId The Amazon Web Services account ID of the account.
     * @param ?string $prefix The prefix for the data feed files.
     * @param ?DatafeedSubscriptionState $state The state of the Spot Instance data feed subscription.
     */
    public function __construct(
        public readonly ?string $bucket = null,
        public readonly ?SpotInstanceStateFault $fault = null,
        public readonly ?string $ownerId = null,
        public readonly ?string $prefix = null,
        DatafeedSubscriptionState|string|null $state = null
    ) {
        $this->state = $state === null || $state instanceof DatafeedSubscriptionState ? $state : DatafeedSubscriptionState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::spotDatafeedSubscription();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_BUCKET = $m[0];
        self::$SCHEMA_FAULT = $m[1];
        self::$SCHEMA_OWNER_ID = $m[2];
        self::$SCHEMA_PREFIX = $m[3];
        self::$SCHEMA_STATE = $m[4];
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
        if (isset($this->bucket)) {
            $serializer->serializeString(self::$SCHEMA_BUCKET, $this->bucket, 0);
        }
        if (isset($this->fault)) {
            $serializer->serializeStruct(self::$SCHEMA_FAULT, $this->fault, 1);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 2);
        }
        if (isset($this->prefix)) {
            $serializer->serializeString(self::$SCHEMA_PREFIX, $this->prefix, 3);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->bucket,
            1 => $this->fault,
            2 => $this->ownerId,
            3 => $this->prefix,
            4 => $this->state,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->bucket,
            $this->fault,
            $this->ownerId,
            $this->prefix,
            $this->state
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
