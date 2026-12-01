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
 * Contains information about a Route Origin Authorization (ROA) currently published in the RPKI.
 */
final class IpamRouteOriginAuthorizationInfo implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#IpamRouteOriginAuthorizationInfo';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CIDR;
    private static Schema $SCHEMA_ASN;
    private static Schema $SCHEMA_MAX_LENGTH;

    /**
     * @param ?string $cidr The IP address prefix in CIDR notation authorized by the ROA.
     * @param ?string $asn The Autonomous System Number (ASN) authorized to originate the prefix.
     * @param ?int $maxLength The maximum prefix length that the ASN is authorized to announce.
     */
    public function __construct(
        public readonly ?string $cidr = null,
        public readonly ?string $asn = null,
        public readonly ?int $maxLength = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ipamRouteOriginAuthorizationInfo();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CIDR = $m[0];
        self::$SCHEMA_ASN = $m[1];
        self::$SCHEMA_MAX_LENGTH = $m[2];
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
        if (isset($this->cidr)) {
            $serializer->serializeString(self::$SCHEMA_CIDR, $this->cidr, 0);
        }
        if (isset($this->asn)) {
            $serializer->serializeString(self::$SCHEMA_ASN, $this->asn, 1);
        }
        if (isset($this->maxLength)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_LENGTH, $this->maxLength, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->cidr,
            1 => $this->asn,
            2 => $this->maxLength,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->cidr,
            $this->asn,
            $this->maxLength
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
