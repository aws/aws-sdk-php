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
 * Details on the Elastic IP address transfer. For more information, see Transfer Elastic IP addresses in the Amazon VPC
 * User Guide.
 */
final class AddressTransfer implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AddressTransfer';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PUBLIC_IP;
    private static Schema $SCHEMA_ALLOCATION_ID;
    private static Schema $SCHEMA_TRANSFER_ACCOUNT_ID;
    private static Schema $SCHEMA_TRANSFER_OFFER_EXPIRATION_TIMESTAMP;
    private static Schema $SCHEMA_TRANSFER_OFFER_ACCEPTED_TIMESTAMP;
    private static Schema $SCHEMA_ADDRESS_TRANSFER_STATUS;

    public readonly ?AddressTransferStatus $addressTransferStatus;

    /**
     * @param ?string $publicIp The Elastic IP address being transferred.
     * @param ?string $allocationId The allocation ID of an Elastic IP address.
     * @param ?string $transferAccountId The ID of the account that you want to transfer the Elastic IP address to.
     * @param ?float $transferOfferExpirationTimestamp The timestamp when the Elastic IP address transfer expired. When the
     *        source account starts the transfer, the transfer account has seven hours to allocate the Elastic IP address to
     *        complete the transfer, or the Elastic IP address will return to its original owner.
     * @param ?float $transferOfferAcceptedTimestamp The timestamp when the Elastic IP address transfer was accepted.
     * @param ?AddressTransferStatus $addressTransferStatus The Elastic IP address transfer status.
     */
    public function __construct(
        public readonly ?string $publicIp = null,
        public readonly ?string $allocationId = null,
        public readonly ?string $transferAccountId = null,
        public readonly ?float $transferOfferExpirationTimestamp = null,
        public readonly ?float $transferOfferAcceptedTimestamp = null,
        AddressTransferStatus|string|null $addressTransferStatus = null
    ) {
        $this->addressTransferStatus = $addressTransferStatus === null || $addressTransferStatus instanceof AddressTransferStatus ? $addressTransferStatus : AddressTransferStatus::fromValue($addressTransferStatus);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::addressTransfer();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PUBLIC_IP = $m[0];
        self::$SCHEMA_ALLOCATION_ID = $m[1];
        self::$SCHEMA_TRANSFER_ACCOUNT_ID = $m[2];
        self::$SCHEMA_TRANSFER_OFFER_EXPIRATION_TIMESTAMP = $m[3];
        self::$SCHEMA_TRANSFER_OFFER_ACCEPTED_TIMESTAMP = $m[4];
        self::$SCHEMA_ADDRESS_TRANSFER_STATUS = $m[5];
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
        if (isset($this->transferAccountId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSFER_ACCOUNT_ID, $this->transferAccountId, 2);
        }
        if (isset($this->transferOfferExpirationTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_TRANSFER_OFFER_EXPIRATION_TIMESTAMP, $this->transferOfferExpirationTimestamp, 3);
        }
        if (isset($this->transferOfferAcceptedTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_TRANSFER_OFFER_ACCEPTED_TIMESTAMP, $this->transferOfferAcceptedTimestamp, 4);
        }
        if (isset($this->addressTransferStatus)) {
            $serializer->serializeString(self::$SCHEMA_ADDRESS_TRANSFER_STATUS, $this->addressTransferStatus->value, 5);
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
            2 => $this->transferAccountId,
            3 => $this->transferOfferExpirationTimestamp,
            4 => $this->transferOfferAcceptedTimestamp,
            5 => $this->addressTransferStatus,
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
            $this->transferAccountId,
            $this->transferOfferExpirationTimestamp,
            $this->transferOfferAcceptedTimestamp,
            $this->addressTransferStatus
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
