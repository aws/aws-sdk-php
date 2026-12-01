<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\HostnameType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyPrivateDnsNameOptionsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyPrivateDnsNameOptionsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_PRIVATE_DNS_HOSTNAME_TYPE;
    private static Schema $SCHEMA_ENABLE_RESOURCE_NAME_DNS_A_RECORD;
    private static Schema $SCHEMA_ENABLE_RESOURCE_NAME_DNS_AAAA_RECORD;

    public readonly ?HostnameType $privateDnsHostnameType;

    /**
     * @param ?string $instanceId The ID of the instance.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?HostnameType $privateDnsHostnameType The type of hostname for EC2 instances. For IPv4 only subnets, an
     *        instance DNS name must be based on the instance IPv4 address. For IPv6 only subnets, an instance DNS name must
     * be
     *        based on the instance ID. For dual-stack subnets, you can specify whether DNS names use the instance IPv4
     * address or
     *        the instance ID.
     * @param ?bool $enableResourceNameDnsARecord Indicates whether to respond to DNS queries for instance hostnames with
     *        DNS A records.
     * @param ?bool $enableResourceNameDnsAAAARecord Indicates whether to respond to DNS queries for instance hostnames with
     *        DNS AAAA records.
     */
    public function __construct(
        public readonly ?string $instanceId = null,
        public readonly ?bool $dryRun = null,
        HostnameType|string|null $privateDnsHostnameType = null,
        public readonly ?bool $enableResourceNameDnsARecord = null,
        public readonly ?bool $enableResourceNameDnsAAAARecord = null
    ) {
        $this->privateDnsHostnameType = $privateDnsHostnameType === null || $privateDnsHostnameType instanceof HostnameType ? $privateDnsHostnameType : HostnameType::fromValue($privateDnsHostnameType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyPrivateDnsNameOptionsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_ID = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_PRIVATE_DNS_HOSTNAME_TYPE = $m[2];
        self::$SCHEMA_ENABLE_RESOURCE_NAME_DNS_A_RECORD = $m[3];
        self::$SCHEMA_ENABLE_RESOURCE_NAME_DNS_AAAA_RECORD = $m[4];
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
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 0);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->privateDnsHostnameType)) {
            $serializer->serializeString(self::$SCHEMA_PRIVATE_DNS_HOSTNAME_TYPE, $this->privateDnsHostnameType->value, 2);
        }
        if (isset($this->enableResourceNameDnsARecord)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENABLE_RESOURCE_NAME_DNS_A_RECORD, $this->enableResourceNameDnsARecord, 3);
        }
        if (isset($this->enableResourceNameDnsAAAARecord)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENABLE_RESOURCE_NAME_DNS_AAAA_RECORD, $this->enableResourceNameDnsAAAARecord, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceId,
            1 => $this->dryRun,
            2 => $this->privateDnsHostnameType,
            3 => $this->enableResourceNameDnsARecord,
            4 => $this->enableResourceNameDnsAAAARecord,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instanceId,
            $this->dryRun,
            $this->privateDnsHostnameType,
            $this->enableResourceNameDnsARecord,
            $this->enableResourceNameDnsAAAARecord
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
