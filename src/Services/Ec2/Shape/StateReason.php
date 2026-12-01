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
 * Describes a state change.
 */
final class StateReason implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#StateReason';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CODE;
    private static Schema $SCHEMA_MESSAGE;

    /**
     * @param ?string $code The reason code for the state change.
     * @param ?string $message The message for the state change. Server.InsufficientInstanceCapacity: There was insufficient
     *        capacity available to satisfy the launch request. Server.InternalError: An internal error caused the instance
     * to
     *        terminate during launch. Server.ScheduledStop: The instance was stopped due to a scheduled retirement.
     *        Server.SpotInstanceShutdown: The instance was stopped because the number of Spot requests with a maximum price
     * equal
     *        to or higher than the Spot price exceeded available capacity or because of an increase in the Spot price.
     *        Server.SpotInstanceTermination: The instance was terminated because the number of Spot requests with a maximum
     * price
     *        equal to or higher than the Spot price exceeded available capacity or because of an increase in the Spot
     * price.
     *        Client.InstanceInitiatedShutdown: The instance was shut down from the operating system of the instance.
     *        Client.InstanceTerminated: The instance was terminated or rebooted during AMI creation. Client.InternalError:
     * A
     *        client error caused the instance to terminate during launch. Client.InvalidSnapshot.NotFound: The specified
     * snapshot
     *        was not found. Client.UserInitiatedHibernate: Hibernation was initiated on the instance.
     *        Client.UserInitiatedShutdown: The instance was shut down using the Amazon EC2 API. Client.VolumeLimitExceeded:
     * The
     *        limit on the number of EBS volumes or total storage was exceeded. Decrease usage or request an increase in
     * your
     *        account limits.
     */
    public function __construct(
        public readonly ?string $code = null,
        public readonly ?string $message = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::stateReason();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CODE = $m[0];
        self::$SCHEMA_MESSAGE = $m[1];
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
        if (isset($this->code)) {
            $serializer->serializeString(self::$SCHEMA_CODE, $this->code, 0);
        }
        if (isset($this->message)) {
            $serializer->serializeString(self::$SCHEMA_MESSAGE, $this->message, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->code,
            1 => $this->message,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->code,
            $this->message
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
