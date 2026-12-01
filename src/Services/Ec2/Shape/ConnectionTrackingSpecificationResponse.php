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
 * A security group connection tracking specification response that enables you to set the idle timeout for connection
 * tracking on an Elastic network interface. For more information, see Connection tracking timeouts in the Amazon EC2
 * User Guide.
 */
final class ConnectionTrackingSpecificationResponse implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ConnectionTrackingSpecificationResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TCP_ESTABLISHED_TIMEOUT;
    private static Schema $SCHEMA_UDP_STREAM_TIMEOUT;
    private static Schema $SCHEMA_UDP_TIMEOUT;

    /**
     * @param ?int $tcpEstablishedTimeout Timeout (in seconds) for idle TCP connections in an established state. Min: 60
     *        seconds. Max: 432000 seconds (5 days). Default: 350 seconds for Nitro v6 instance types (excluding P6e-GB200);
     * 432000
     *        seconds for all other instance types (including P6e-GB200). Recommended: Less than 432000 seconds.
     * @param ?int $udpStreamTimeout Timeout (in seconds) for idle UDP flows classified as streams which have seen more than
     *        one request-response transaction. Min: 60 seconds. Max: 180 seconds (3 minutes). Default: 180 seconds.
     * @param ?int $udpTimeout Timeout (in seconds) for idle UDP flows that have seen traffic only in a single direction or
     *        a single request-response transaction. Min: 30 seconds. Max: 60 seconds. Default: 30 seconds.
     */
    public function __construct(
        public readonly ?int $tcpEstablishedTimeout = null,
        public readonly ?int $udpStreamTimeout = null,
        public readonly ?int $udpTimeout = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::connectionTrackingSpecificationResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TCP_ESTABLISHED_TIMEOUT = $m[0];
        self::$SCHEMA_UDP_STREAM_TIMEOUT = $m[1];
        self::$SCHEMA_UDP_TIMEOUT = $m[2];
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
        if (isset($this->tcpEstablishedTimeout)) {
            $serializer->serializeInteger(self::$SCHEMA_TCP_ESTABLISHED_TIMEOUT, $this->tcpEstablishedTimeout, 0);
        }
        if (isset($this->udpStreamTimeout)) {
            $serializer->serializeInteger(self::$SCHEMA_UDP_STREAM_TIMEOUT, $this->udpStreamTimeout, 1);
        }
        if (isset($this->udpTimeout)) {
            $serializer->serializeInteger(self::$SCHEMA_UDP_TIMEOUT, $this->udpTimeout, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->tcpEstablishedTimeout,
            1 => $this->udpStreamTimeout,
            2 => $this->udpTimeout,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->tcpEstablishedTimeout,
            $this->udpStreamTimeout,
            $this->udpTimeout
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
