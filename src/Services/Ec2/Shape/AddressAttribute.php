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
 * The attributes associated with an Elastic IP address.
 */
final class AddressAttribute implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AddressAttribute';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PUBLIC_IP;
    private static Schema $SCHEMA_ALLOCATION_ID;
    private static Schema $SCHEMA_PTR_RECORD;
    private static Schema $SCHEMA_PTR_RECORD_UPDATE;

    /**
     * @param ?string $publicIp The public IP address.
     * @param ?string $allocationId [EC2-VPC] The allocation ID.
     * @param ?string $ptrRecord The pointer (PTR) record for the IP address.
     * @param ?PtrUpdateStatus $ptrRecordUpdate The updated PTR record for the IP address.
     */
    public function __construct(
        public readonly ?string $publicIp = null,
        public readonly ?string $allocationId = null,
        public readonly ?string $ptrRecord = null,
        public readonly ?PtrUpdateStatus $ptrRecordUpdate = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::addressAttribute();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PUBLIC_IP = $m[0];
        self::$SCHEMA_ALLOCATION_ID = $m[1];
        self::$SCHEMA_PTR_RECORD = $m[2];
        self::$SCHEMA_PTR_RECORD_UPDATE = $m[3];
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
        if (isset($this->publicIp)) {
            $serializer->serializeString(self::$SCHEMA_PUBLIC_IP, $this->publicIp, 0);
        }
        if (isset($this->allocationId)) {
            $serializer->serializeString(self::$SCHEMA_ALLOCATION_ID, $this->allocationId, 1);
        }
        if (isset($this->ptrRecord)) {
            $serializer->serializeString(self::$SCHEMA_PTR_RECORD, $this->ptrRecord, 2);
        }
        if (isset($this->ptrRecordUpdate)) {
            $serializer->serializeStruct(self::$SCHEMA_PTR_RECORD_UPDATE, $this->ptrRecordUpdate, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->publicIp,
            1 => $this->allocationId,
            2 => $this->ptrRecord,
            3 => $this->ptrRecordUpdate,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->publicIp,
            $this->allocationId,
            $this->ptrRecord,
            $this->ptrRecordUpdate
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
