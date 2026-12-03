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
 * An object that defines an Amazon EventBridge destination for email events. You can use Amazon EventBridge to send
 * notifications when certain email events occur.
 */
final class EventBridgeDestination implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#EventBridgeDestination';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_EVENT_BUS_ARN;

    /**
     * @param ?string $eventBusArn The Amazon Resource Name (ARN) of the Amazon EventBridge bus to publish email events to.
     *        Only the default bus is supported.
     */
    public function __construct(
        public readonly ?string $eventBusArn = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::eventBridgeDestination();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_EVENT_BUS_ARN = $m[0];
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
        if (isset($this->eventBusArn)) {
            $serializer->serializeString(self::$SCHEMA_EVENT_BUS_ARN, $this->eventBusArn, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->eventBusArn,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->eventBusArn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
