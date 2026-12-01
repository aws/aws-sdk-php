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
 * Describes telemetry for a VPN tunnel.
 */
final class VgwTelemetry implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VgwTelemetry';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ACCEPTED_ROUTE_COUNT;
    private static Schema $SCHEMA_LAST_STATUS_CHANGE;
    private static Schema $SCHEMA_OUTSIDE_IP_ADDRESS;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_STATUS_MESSAGE;
    private static Schema $SCHEMA_CERTIFICATE_ARN;

    public readonly ?TelemetryStatus $status;

    /**
     * @param ?int $acceptedRouteCount The number of accepted routes.
     * @param ?float $lastStatusChange The date and time of the last change in status. This field is updated when changes in
     *        IKE (Phase 1), IPSec (Phase 2), or BGP status are detected.
     * @param ?string $outsideIpAddress The Internet-routable IP address of the virtual private gateway's outside interface.
     * @param ?TelemetryStatus $status The status of the VPN tunnel.
     * @param ?string $statusMessage If an error occurs, a description of the error.
     * @param ?string $certificateArn The Amazon Resource Name (ARN) of the VPN tunnel endpoint certificate.
     */
    public function __construct(
        public readonly ?int $acceptedRouteCount = null,
        public readonly ?float $lastStatusChange = null,
        public readonly ?string $outsideIpAddress = null,
        TelemetryStatus|string|null $status = null,
        public readonly ?string $statusMessage = null,
        public readonly ?string $certificateArn = null
    ) {
        $this->status = $status === null || $status instanceof TelemetryStatus ? $status : TelemetryStatus::fromValue($status);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::vgwTelemetry();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ACCEPTED_ROUTE_COUNT = $m[0];
        self::$SCHEMA_LAST_STATUS_CHANGE = $m[1];
        self::$SCHEMA_OUTSIDE_IP_ADDRESS = $m[2];
        self::$SCHEMA_STATUS = $m[3];
        self::$SCHEMA_STATUS_MESSAGE = $m[4];
        self::$SCHEMA_CERTIFICATE_ARN = $m[5];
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
        if (isset($this->acceptedRouteCount)) {
            $serializer->serializeInteger(self::$SCHEMA_ACCEPTED_ROUTE_COUNT, $this->acceptedRouteCount, 0);
        }
        if (isset($this->lastStatusChange)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LAST_STATUS_CHANGE, $this->lastStatusChange, 1);
        }
        if (isset($this->outsideIpAddress)) {
            $serializer->serializeString(self::$SCHEMA_OUTSIDE_IP_ADDRESS, $this->outsideIpAddress, 2);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 3);
        }
        if (isset($this->statusMessage)) {
            $serializer->serializeString(self::$SCHEMA_STATUS_MESSAGE, $this->statusMessage, 4);
        }
        if (isset($this->certificateArn)) {
            $serializer->serializeString(self::$SCHEMA_CERTIFICATE_ARN, $this->certificateArn, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->acceptedRouteCount,
            1 => $this->lastStatusChange,
            2 => $this->outsideIpAddress,
            3 => $this->status,
            4 => $this->statusMessage,
            5 => $this->certificateArn,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->acceptedRouteCount,
            $this->lastStatusChange,
            $this->outsideIpAddress,
            $this->status,
            $this->statusMessage,
            $this->certificateArn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
