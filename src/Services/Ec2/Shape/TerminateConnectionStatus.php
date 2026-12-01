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
 * Information about a terminated Client VPN endpoint client connection.
 */
final class TerminateConnectionStatus implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TerminateConnectionStatus';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CONNECTION_ID;
    private static Schema $SCHEMA_PREVIOUS_STATUS;
    private static Schema $SCHEMA_CURRENT_STATUS;

    /**
     * @param ?string $connectionId The ID of the client connection.
     * @param ?ClientVpnConnectionStatus $previousStatus The state of the client connection.
     * @param ?ClientVpnConnectionStatus $currentStatus A message about the status of the client connection, if applicable.
     */
    public function __construct(
        public readonly ?string $connectionId = null,
        public readonly ?ClientVpnConnectionStatus $previousStatus = null,
        public readonly ?ClientVpnConnectionStatus $currentStatus = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::terminateConnectionStatus();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CONNECTION_ID = $m[0];
        self::$SCHEMA_PREVIOUS_STATUS = $m[1];
        self::$SCHEMA_CURRENT_STATUS = $m[2];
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
        if (isset($this->connectionId)) {
            $serializer->serializeString(self::$SCHEMA_CONNECTION_ID, $this->connectionId, 0);
        }
        if (isset($this->previousStatus)) {
            $serializer->serializeStruct(self::$SCHEMA_PREVIOUS_STATUS, $this->previousStatus, 1);
        }
        if (isset($this->currentStatus)) {
            $serializer->serializeStruct(self::$SCHEMA_CURRENT_STATUS, $this->currentStatus, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->connectionId,
            1 => $this->previousStatus,
            2 => $this->currentStatus,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->connectionId,
            $this->previousStatus,
            $this->currentStatus
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
