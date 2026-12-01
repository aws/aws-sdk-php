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
 * Contains information about a Route Origin Authorization (ROA) published in the RPKI. A ROA cryptographically attests
 * that a specific ASN is authorized to originate a specific IP address prefix.
 */
final class IpamRouteOriginAuthorization implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#IpamRouteOriginAuthorization';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ASN;
    private static Schema $SCHEMA_PREFIX;
    private static Schema $SCHEMA_MAX_LENGTH;
    private static Schema $SCHEMA_MATCH;
    private static Schema $SCHEMA_EXPIRATION;

    /**
     * @param ?string $asn The Autonomous System Number (ASN) authorized by the ROA.
     * @param ?string $prefix The IP address prefix authorized by the ROA in CIDR notation.
     * @param ?int $maxLength The maximum prefix length that the ASN is authorized to announce.
     * @param ?bool $match Specifies whether the ROA matches the route announcement.
     * @param ?float $expiration The expiration date of the ROA.
     */
    public function __construct(
        public readonly ?string $asn = null,
        public readonly ?string $prefix = null,
        public readonly ?int $maxLength = null,
        public readonly ?bool $match = null,
        public readonly ?float $expiration = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ipamRouteOriginAuthorization();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ASN = $m[0];
        self::$SCHEMA_PREFIX = $m[1];
        self::$SCHEMA_MAX_LENGTH = $m[2];
        self::$SCHEMA_MATCH = $m[3];
        self::$SCHEMA_EXPIRATION = $m[4];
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
        if (isset($this->asn)) {
            $serializer->serializeString(self::$SCHEMA_ASN, $this->asn, 0);
        }
        if (isset($this->prefix)) {
            $serializer->serializeString(self::$SCHEMA_PREFIX, $this->prefix, 1);
        }
        if (isset($this->maxLength)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_LENGTH, $this->maxLength, 2);
        }
        if (isset($this->match)) {
            $serializer->serializeBoolean(self::$SCHEMA_MATCH, $this->match, 3);
        }
        if (isset($this->expiration)) {
            $serializer->serializeTimestamp(self::$SCHEMA_EXPIRATION, $this->expiration, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->asn,
            1 => $this->prefix,
            2 => $this->maxLength,
            3 => $this->match,
            4 => $this->expiration,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->asn,
            $this->prefix,
            $this->maxLength,
            $this->match,
            $this->expiration
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
