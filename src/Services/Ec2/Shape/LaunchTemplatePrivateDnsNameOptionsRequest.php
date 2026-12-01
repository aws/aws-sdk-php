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
 * Describes the options for instance hostnames.
 */
final class LaunchTemplatePrivateDnsNameOptionsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#LaunchTemplatePrivateDnsNameOptionsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_HOSTNAME_TYPE;
    private static Schema $SCHEMA_ENABLE_RESOURCE_NAME_DNS_A_RECORD;
    private static Schema $SCHEMA_ENABLE_RESOURCE_NAME_DNS_AAAA_RECORD;

    public readonly ?HostnameType $hostnameType;

    /**
     * @param ?HostnameType $hostnameType The type of hostname for Amazon EC2 instances. For IPv4 only subnets, an instance
     *        DNS name must be based on the instance IPv4 address. For IPv6 native subnets, an instance DNS name must be
     * based on
     *        the instance ID. For dual-stack subnets, you can specify whether DNS names use the instance IPv4 address or
     * the
     *        instance ID.
     * @param ?bool $enableResourceNameDnsARecord Indicates whether to respond to DNS queries for instance hostnames with
     *        DNS A records.
     * @param ?bool $enableResourceNameDnsAAAARecord Indicates whether to respond to DNS queries for instance hostnames with
     *        DNS AAAA records.
     */
    public function __construct(
        HostnameType|string|null $hostnameType = null,
        public readonly ?bool $enableResourceNameDnsARecord = null,
        public readonly ?bool $enableResourceNameDnsAAAARecord = null
    ) {
        $this->hostnameType = $hostnameType === null || $hostnameType instanceof HostnameType ? $hostnameType : HostnameType::fromValue($hostnameType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::launchTemplatePrivateDnsNameOptionsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_HOSTNAME_TYPE = $m[0];
        self::$SCHEMA_ENABLE_RESOURCE_NAME_DNS_A_RECORD = $m[1];
        self::$SCHEMA_ENABLE_RESOURCE_NAME_DNS_AAAA_RECORD = $m[2];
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
        if (isset($this->hostnameType)) {
            $serializer->serializeString(self::$SCHEMA_HOSTNAME_TYPE, $this->hostnameType->value, 0);
        }
        if (isset($this->enableResourceNameDnsARecord)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENABLE_RESOURCE_NAME_DNS_A_RECORD, $this->enableResourceNameDnsARecord, 1);
        }
        if (isset($this->enableResourceNameDnsAAAARecord)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENABLE_RESOURCE_NAME_DNS_AAAA_RECORD, $this->enableResourceNameDnsAAAARecord, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->hostnameType,
            1 => $this->enableResourceNameDnsARecord,
            2 => $this->enableResourceNameDnsAAAARecord,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->hostnameType,
            $this->enableResourceNameDnsARecord,
            $this->enableResourceNameDnsAAAARecord
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
