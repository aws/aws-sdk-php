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
 * Describes address usage for a customer-owned address pool.
 */
final class CoipAddressUsage implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CoipAddressUsage';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ALLOCATION_ID;
    private static Schema $SCHEMA_AWS_ACCOUNT_ID;
    private static Schema $SCHEMA_AWS_SERVICE;
    private static Schema $SCHEMA_CO_IP;

    /**
     * @param ?string $allocationId The allocation ID of the address.
     * @param ?string $awsAccountId The Amazon Web Services account ID.
     * @param ?string $awsService The Amazon Web Services service.
     * @param ?string $coIp The customer-owned IP address.
     */
    public function __construct(
        public readonly ?string $allocationId = null,
        public readonly ?string $awsAccountId = null,
        public readonly ?string $awsService = null,
        public readonly ?string $coIp = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::coipAddressUsage();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ALLOCATION_ID = $m[0];
        self::$SCHEMA_AWS_ACCOUNT_ID = $m[1];
        self::$SCHEMA_AWS_SERVICE = $m[2];
        self::$SCHEMA_CO_IP = $m[3];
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
        if (isset($this->allocationId)) {
            $serializer->serializeString(self::$SCHEMA_ALLOCATION_ID, $this->allocationId, 0);
        }
        if (isset($this->awsAccountId)) {
            $serializer->serializeString(self::$SCHEMA_AWS_ACCOUNT_ID, $this->awsAccountId, 1);
        }
        if (isset($this->awsService)) {
            $serializer->serializeString(self::$SCHEMA_AWS_SERVICE, $this->awsService, 2);
        }
        if (isset($this->coIp)) {
            $serializer->serializeString(self::$SCHEMA_CO_IP, $this->coIp, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->allocationId,
            1 => $this->awsAccountId,
            2 => $this->awsService,
            3 => $this->coIp,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->allocationId,
            $this->awsAccountId,
            $this->awsService,
            $this->coIp
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
