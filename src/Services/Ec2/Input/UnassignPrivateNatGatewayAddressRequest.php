<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class UnassignPrivateNatGatewayAddressRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#UnassignPrivateNatGatewayAddressRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NAT_GATEWAY_ID;
    private static Schema $SCHEMA_PRIVATE_IP_ADDRESSES;
    private static Schema $SCHEMA_MAX_DRAIN_DURATION_SECONDS;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $natGatewayId The ID of the NAT gateway.
     * @param list<string>|null $privateIpAddresses
     * @param ?int $maxDrainDurationSeconds The maximum amount of time to wait (in seconds) before forcibly releasing the IP
     *        addresses if connections are still in progress. Default value is 350 seconds.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $natGatewayId = null,
        public readonly ?array $privateIpAddresses = null,
        public readonly ?int $maxDrainDurationSeconds = null,
        public readonly ?bool $dryRun = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::unassignPrivateNatGatewayAddressRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NAT_GATEWAY_ID = $m[0];
        self::$SCHEMA_PRIVATE_IP_ADDRESSES = $m[1];
        self::$SCHEMA_MAX_DRAIN_DURATION_SECONDS = $m[2];
        self::$SCHEMA_DRY_RUN = $m[3];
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
        if (isset($this->natGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_NAT_GATEWAY_ID, $this->natGatewayId, 0);
        }
        if (isset($this->privateIpAddresses)) {
            $serializer->serializeList(self::$SCHEMA_PRIVATE_IP_ADDRESSES, $this->privateIpAddresses, 1);
        }
        if (isset($this->maxDrainDurationSeconds)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_DRAIN_DURATION_SECONDS, $this->maxDrainDurationSeconds, 2);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->natGatewayId,
            1 => $this->privateIpAddresses,
            2 => $this->maxDrainDurationSeconds,
            3 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->natGatewayId,
            $this->privateIpAddresses,
            $this->maxDrainDurationSeconds,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
