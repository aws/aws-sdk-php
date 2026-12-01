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

final class DescribeIdentityIdFormatRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DescribeIdentityIdFormatRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PRINCIPAL_ARN;
    private static Schema $SCHEMA_RESOURCE;

    /**
     * @param ?string $principalArn The ARN of the principal, which can be an IAM role, IAM user, or the root user.
     * @param ?string $resource The type of resource: bundle | conversion-task | customer-gateway | dhcp-options |
     *        elastic-ip-allocation | elastic-ip-association | export-task | flow-log | image | import-task | instance |
     *        internet-gateway | network-acl | network-acl-association | network-interface | network-interface-attachment |
     *        prefix-list | reservation | route-table | route-table-association | security-group | snapshot | subnet |
     *        subnet-cidr-block-association | volume | vpc | vpc-cidr-block-association | vpc-endpoint |
     * vpc-peering-connection |
     *        vpn-connection | vpn-gateway
     */
    public function __construct(
        public readonly ?string $principalArn = null,
        public readonly ?string $resource = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::describeIdentityIdFormatRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PRINCIPAL_ARN = $m[0];
        self::$SCHEMA_RESOURCE = $m[1];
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
        if (isset($this->principalArn)) {
            $serializer->serializeString(self::$SCHEMA_PRINCIPAL_ARN, $this->principalArn, 0);
        }
        if (isset($this->resource)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE, $this->resource, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->principalArn,
            1 => $this->resource,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->principalArn,
            $this->resource
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
