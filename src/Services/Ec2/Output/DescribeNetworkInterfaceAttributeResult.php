<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\AttributeBooleanValue;
use Aws\Services\Ec2\Shape\AttributeValue;
use Aws\Services\Ec2\Shape\NetworkInterfaceAttachment;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * Contains the output of DescribeNetworkInterfaceAttribute.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class DescribeNetworkInterfaceAttributeResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DescribeNetworkInterfaceAttributeResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ATTACHMENT;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_GROUPS;
    private static Schema $SCHEMA_NETWORK_INTERFACE_ID;
    private static Schema $SCHEMA_SOURCE_DEST_CHECK;
    private static Schema $SCHEMA_ASSOCIATE_PUBLIC_IP_ADDRESS;

    /**
     * @param ?NetworkInterfaceAttachment $attachment The attachment (if any) of the network interface.
     * @param ?AttributeValue $description The description of the network interface.
     * @param list<\Aws\Services\Ec2\Shape\GroupIdentifier>|null $groups
     * @param ?string $networkInterfaceId The ID of the network interface.
     * @param ?AttributeBooleanValue $sourceDestCheck Indicates whether source/destination checking is enabled.
     * @param ?bool $associatePublicIpAddress Indicates whether to assign a public IPv4 address to a network interface. This
     *        option can be enabled for any network interface but will only apply to the primary network interface (eth0).
     */
    public function __construct(
        public readonly ?NetworkInterfaceAttachment $attachment = null,
        public readonly ?AttributeValue $description = null,
        public readonly ?array $groups = null,
        public readonly ?string $networkInterfaceId = null,
        public readonly ?AttributeBooleanValue $sourceDestCheck = null,
        public readonly ?bool $associatePublicIpAddress = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::describeNetworkInterfaceAttributeResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ATTACHMENT = $m[0];
        self::$SCHEMA_DESCRIPTION = $m[1];
        self::$SCHEMA_GROUPS = $m[2];
        self::$SCHEMA_NETWORK_INTERFACE_ID = $m[3];
        self::$SCHEMA_SOURCE_DEST_CHECK = $m[4];
        self::$SCHEMA_ASSOCIATE_PUBLIC_IP_ADDRESS = $m[5];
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
        if (isset($this->attachment)) {
            $serializer->serializeStruct(self::$SCHEMA_ATTACHMENT, $this->attachment, 0);
        }
        if (isset($this->description)) {
            $serializer->serializeStruct(self::$SCHEMA_DESCRIPTION, $this->description, 1);
        }
        if (isset($this->groups)) {
            $serializer->serializeList(self::$SCHEMA_GROUPS, $this->groups, 2);
        }
        if (isset($this->networkInterfaceId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INTERFACE_ID, $this->networkInterfaceId, 3);
        }
        if (isset($this->sourceDestCheck)) {
            $serializer->serializeStruct(self::$SCHEMA_SOURCE_DEST_CHECK, $this->sourceDestCheck, 4);
        }
        if (isset($this->associatePublicIpAddress)) {
            $serializer->serializeBoolean(self::$SCHEMA_ASSOCIATE_PUBLIC_IP_ADDRESS, $this->associatePublicIpAddress, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->attachment,
            1 => $this->description,
            2 => $this->groups,
            3 => $this->networkInterfaceId,
            4 => $this->sourceDestCheck,
            5 => $this->associatePublicIpAddress,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->attachment,
            $this->description,
            $this->groups,
            $this->networkInterfaceId,
            $this->sourceDestCheck,
            $this->associatePublicIpAddress
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
