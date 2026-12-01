<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\NetworkInterfaceAttribute;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Contains the parameters for DescribeNetworkInterfaceAttribute.
 */
final class DescribeNetworkInterfaceAttributeRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DescribeNetworkInterfaceAttributeRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NETWORK_INTERFACE_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_ATTRIBUTE;

    public readonly ?NetworkInterfaceAttribute $attribute;

    /**
     * @param ?string $networkInterfaceId The ID of the network interface.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?NetworkInterfaceAttribute $attribute The attribute of the network interface. This parameter is required.
     */
    public function __construct(
        public readonly ?string $networkInterfaceId = null,
        public readonly ?bool $dryRun = null,
        NetworkInterfaceAttribute|string|null $attribute = null
    ) {
        $this->attribute = $attribute === null || $attribute instanceof NetworkInterfaceAttribute ? $attribute : NetworkInterfaceAttribute::fromValue($attribute);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::describeNetworkInterfaceAttributeRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NETWORK_INTERFACE_ID = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_ATTRIBUTE = $m[2];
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
        if (isset($this->networkInterfaceId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INTERFACE_ID, $this->networkInterfaceId, 0);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->attribute)) {
            $serializer->serializeString(self::$SCHEMA_ATTRIBUTE, $this->attribute->value, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->networkInterfaceId,
            1 => $this->dryRun,
            2 => $this->attribute,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->networkInterfaceId,
            $this->dryRun,
            $this->attribute
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
