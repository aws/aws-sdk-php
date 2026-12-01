<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * The provisioned mode configuration for the event source. Use Provisioned Mode to customize the minimum and maximum
 * number of event pollers for your event source.
 */
final class ProvisionedPollerConfig implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#ProvisionedPollerConfig';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_MINIMUM_POLLERS;
    private static Schema $SCHEMA_MAXIMUM_POLLERS;
    private static Schema $SCHEMA_POLLER_GROUP_NAME;

    /**
     * @param ?int $minimumPollers The minimum number of event pollers this event source can scale down to. For Amazon SQS
     *        events source mappings, default is 2, and minimum 2 required. For Amazon MSK and self-managed Apache Kafka
     * event
     *        source mappings, default is 1.
     * @param ?int $maximumPollers The maximum number of event pollers this event source can scale up to. For Amazon SQS
     *        event source mappings, the accepted range is between 2 and 10,000, with a default of 200. For Amazon MSK and
     *        self-managed Apache Kafka event source mappings, the accepted range is between 1 and 2,000, with a default of
     * 200.
     * @param ?string $pollerGroupName (Amazon MSK and self-managed Apache Kafka) The name of the provisioned poller group.
     *        Use this option to group multiple ESMs within the event source's VPC to share Event Poller Unit (EPU)
     * capacity. You
     *        can use this option to optimize Provisioned mode costs for your ESMs. You can group up to 100 ESMs per poller
     * group
     *        and aggregate maximum pollers across all ESMs in a group cannot exceed 2000.
     */
    public function __construct(
        public readonly ?int $minimumPollers = null,
        public readonly ?int $maximumPollers = null,
        public readonly ?string $pollerGroupName = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::provisionedPollerConfig();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_MINIMUM_POLLERS = $m[0];
        self::$SCHEMA_MAXIMUM_POLLERS = $m[1];
        self::$SCHEMA_POLLER_GROUP_NAME = $m[2];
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
        if (isset($this->minimumPollers)) {
            $serializer->serializeInteger(self::$SCHEMA_MINIMUM_POLLERS, $this->minimumPollers, 0);
        }
        if (isset($this->maximumPollers)) {
            $serializer->serializeInteger(self::$SCHEMA_MAXIMUM_POLLERS, $this->maximumPollers, 1);
        }
        if (isset($this->pollerGroupName)) {
            $serializer->serializeString(self::$SCHEMA_POLLER_GROUP_NAME, $this->pollerGroupName, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->minimumPollers,
            1 => $this->maximumPollers,
            2 => $this->pollerGroupName,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->minimumPollers,
            $this->maximumPollers,
            $this->pollerGroupName
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
