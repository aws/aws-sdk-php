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
 * Describes the targets for the specified Verified Access endpoint.
 */
final class VerifiedAccessEndpointTarget implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VerifiedAccessEndpointTarget';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VERIFIED_ACCESS_ENDPOINT_ID;
    private static Schema $SCHEMA_VERIFIED_ACCESS_ENDPOINT_TARGET_IP_ADDRESS;
    private static Schema $SCHEMA_VERIFIED_ACCESS_ENDPOINT_TARGET_DNS;

    /**
     * @param ?string $verifiedAccessEndpointId The ID of the Verified Access endpoint.
     * @param ?string $verifiedAccessEndpointTargetIpAddress The IP address of the target.
     * @param ?string $verifiedAccessEndpointTargetDns The DNS name of the target.
     */
    public function __construct(
        public readonly ?string $verifiedAccessEndpointId = null,
        public readonly ?string $verifiedAccessEndpointTargetIpAddress = null,
        public readonly ?string $verifiedAccessEndpointTargetDns = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::verifiedAccessEndpointTarget();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VERIFIED_ACCESS_ENDPOINT_ID = $m[0];
        self::$SCHEMA_VERIFIED_ACCESS_ENDPOINT_TARGET_IP_ADDRESS = $m[1];
        self::$SCHEMA_VERIFIED_ACCESS_ENDPOINT_TARGET_DNS = $m[2];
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
        if (isset($this->verifiedAccessEndpointId)) {
            $serializer->serializeString(self::$SCHEMA_VERIFIED_ACCESS_ENDPOINT_ID, $this->verifiedAccessEndpointId, 0);
        }
        if (isset($this->verifiedAccessEndpointTargetIpAddress)) {
            $serializer->serializeString(self::$SCHEMA_VERIFIED_ACCESS_ENDPOINT_TARGET_IP_ADDRESS, $this->verifiedAccessEndpointTargetIpAddress, 1);
        }
        if (isset($this->verifiedAccessEndpointTargetDns)) {
            $serializer->serializeString(self::$SCHEMA_VERIFIED_ACCESS_ENDPOINT_TARGET_DNS, $this->verifiedAccessEndpointTargetDns, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->verifiedAccessEndpointId,
            1 => $this->verifiedAccessEndpointTargetIpAddress,
            2 => $this->verifiedAccessEndpointTargetDns,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->verifiedAccessEndpointId,
            $this->verifiedAccessEndpointTargetIpAddress,
            $this->verifiedAccessEndpointTargetDns
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
