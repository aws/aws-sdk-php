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
 * Describes a Reserved Instance modification.
 */
final class ReservedInstancesModification implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ReservedInstancesModification';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_CREATE_DATE;
    private static Schema $SCHEMA_EFFECTIVE_DATE;
    private static Schema $SCHEMA_MODIFICATION_RESULTS;
    private static Schema $SCHEMA_RESERVED_INSTANCES_IDS;
    private static Schema $SCHEMA_RESERVED_INSTANCES_MODIFICATION_ID;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_STATUS_MESSAGE;
    private static Schema $SCHEMA_UPDATE_DATE;

    /**
     * @param ?string $clientToken A unique, case-sensitive key supplied by the client to ensure that the request is
     *        idempotent. For more information, see Ensuring Idempotency.
     * @param ?float $createDate The time when the modification request was created.
     * @param ?float $effectiveDate The time for the modification to become effective.
     * @param list<\Aws\Services\Ec2\Shape\ReservedInstancesModificationResult>|null $modificationResults
     * @param list<\Aws\Services\Ec2\Shape\ReservedInstancesId>|null $reservedInstancesIds
     * @param ?string $reservedInstancesModificationId A unique ID for the Reserved Instance modification.
     * @param ?string $status The status of the Reserved Instances modification request.
     * @param ?string $statusMessage The reason for the status.
     * @param ?float $updateDate The time when the modification request was last updated.
     */
    public function __construct(
        public readonly ?string $clientToken = null,
        public readonly ?float $createDate = null,
        public readonly ?float $effectiveDate = null,
        public readonly ?array $modificationResults = null,
        public readonly ?array $reservedInstancesIds = null,
        public readonly ?string $reservedInstancesModificationId = null,
        public readonly ?string $status = null,
        public readonly ?string $statusMessage = null,
        public readonly ?float $updateDate = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::reservedInstancesModification();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CLIENT_TOKEN = $m[0];
        self::$SCHEMA_CREATE_DATE = $m[1];
        self::$SCHEMA_EFFECTIVE_DATE = $m[2];
        self::$SCHEMA_MODIFICATION_RESULTS = $m[3];
        self::$SCHEMA_RESERVED_INSTANCES_IDS = $m[4];
        self::$SCHEMA_RESERVED_INSTANCES_MODIFICATION_ID = $m[5];
        self::$SCHEMA_STATUS = $m[6];
        self::$SCHEMA_STATUS_MESSAGE = $m[7];
        self::$SCHEMA_UPDATE_DATE = $m[8];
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
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 0);
        }
        if (isset($this->createDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATE_DATE, $this->createDate, 1);
        }
        if (isset($this->effectiveDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_EFFECTIVE_DATE, $this->effectiveDate, 2);
        }
        if (isset($this->modificationResults)) {
            $serializer->serializeList(self::$SCHEMA_MODIFICATION_RESULTS, $this->modificationResults, 3);
        }
        if (isset($this->reservedInstancesIds)) {
            $serializer->serializeList(self::$SCHEMA_RESERVED_INSTANCES_IDS, $this->reservedInstancesIds, 4);
        }
        if (isset($this->reservedInstancesModificationId)) {
            $serializer->serializeString(self::$SCHEMA_RESERVED_INSTANCES_MODIFICATION_ID, $this->reservedInstancesModificationId, 5);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status, 6);
        }
        if (isset($this->statusMessage)) {
            $serializer->serializeString(self::$SCHEMA_STATUS_MESSAGE, $this->statusMessage, 7);
        }
        if (isset($this->updateDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_UPDATE_DATE, $this->updateDate, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->clientToken,
            1 => $this->createDate,
            2 => $this->effectiveDate,
            3 => $this->modificationResults,
            4 => $this->reservedInstancesIds,
            5 => $this->reservedInstancesModificationId,
            6 => $this->status,
            7 => $this->statusMessage,
            8 => $this->updateDate,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->clientToken,
            $this->createDate,
            $this->effectiveDate,
            $this->modificationResults,
            $this->reservedInstancesIds,
            $this->reservedInstancesModificationId,
            $this->status,
            $this->statusMessage,
            $this->updateDate
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
