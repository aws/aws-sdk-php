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
 * The DNS names of the endpoint.
 */
final class InstanceConnectEndpointDnsNames implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceConnectEndpointDnsNames';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DNS_NAME;
    private static Schema $SCHEMA_FIPS_DNS_NAME;

    /**
     * @param ?string $dnsName The DNS name of the EC2 Instance Connect Endpoint.
     * @param ?string $fipsDnsName The Federal Information Processing Standards (FIPS) compliant DNS name of the EC2
     *        Instance Connect Endpoint.
     */
    public function __construct(
        public readonly ?string $dnsName = null,
        public readonly ?string $fipsDnsName = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::instanceConnectEndpointDnsNames();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DNS_NAME = $m[0];
        self::$SCHEMA_FIPS_DNS_NAME = $m[1];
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
        if (isset($this->dnsName)) {
            $serializer->serializeString(self::$SCHEMA_DNS_NAME, $this->dnsName, 0);
        }
        if (isset($this->fipsDnsName)) {
            $serializer->serializeString(self::$SCHEMA_FIPS_DNS_NAME, $this->fipsDnsName, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->dnsName,
            1 => $this->fipsDnsName,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->dnsName,
            $this->fipsDnsName
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
