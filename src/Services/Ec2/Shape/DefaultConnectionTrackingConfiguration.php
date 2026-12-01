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
 * Indicates default conntrack information for the instance type. For more information, see Connection tracking timeouts
 * in the Amazon EC2 User Guide.
 */
final class DefaultConnectionTrackingConfiguration implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DefaultConnectionTrackingConfiguration';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DEFAULT_TCP_ESTABLISHED_TIMEOUT;
    private static Schema $SCHEMA_DEFAULT_UDP_TIMEOUT;
    private static Schema $SCHEMA_DEFAULT_UDP_STREAM_TIMEOUT;

    /**
     * @param ?int $defaultTcpEstablishedTimeout Default timeout (in seconds) for idle TCP connections in an established
     *        state.
     * @param ?int $defaultUdpTimeout Default timeout (in seconds) for idle UDP flows that have seen traffic only in a
     *        single direction or a single request-response transaction.
     * @param ?int $defaultUdpStreamTimeout Default timeout (in seconds) for idle UDP flows classified as streams which have
     *        seen more than one request-response transaction.
     */
    public function __construct(
        public readonly ?int $defaultTcpEstablishedTimeout = null,
        public readonly ?int $defaultUdpTimeout = null,
        public readonly ?int $defaultUdpStreamTimeout = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::defaultConnectionTrackingConfiguration();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DEFAULT_TCP_ESTABLISHED_TIMEOUT = $m[0];
        self::$SCHEMA_DEFAULT_UDP_TIMEOUT = $m[1];
        self::$SCHEMA_DEFAULT_UDP_STREAM_TIMEOUT = $m[2];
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
        if (isset($this->defaultTcpEstablishedTimeout)) {
            $serializer->serializeInteger(self::$SCHEMA_DEFAULT_TCP_ESTABLISHED_TIMEOUT, $this->defaultTcpEstablishedTimeout, 0);
        }
        if (isset($this->defaultUdpTimeout)) {
            $serializer->serializeInteger(self::$SCHEMA_DEFAULT_UDP_TIMEOUT, $this->defaultUdpTimeout, 1);
        }
        if (isset($this->defaultUdpStreamTimeout)) {
            $serializer->serializeInteger(self::$SCHEMA_DEFAULT_UDP_STREAM_TIMEOUT, $this->defaultUdpStreamTimeout, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->defaultTcpEstablishedTimeout,
            1 => $this->defaultUdpTimeout,
            2 => $this->defaultUdpStreamTimeout,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->defaultTcpEstablishedTimeout,
            $this->defaultUdpTimeout,
            $this->defaultUdpStreamTimeout
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
