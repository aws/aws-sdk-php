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
 * Describes the RDS options for a Verified Access endpoint.
 */
final class CreateVerifiedAccessEndpointRdsOptions implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateVerifiedAccessEndpointRdsOptions';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PROTOCOL;
    private static Schema $SCHEMA_PORT;
    private static Schema $SCHEMA_RDS_DB_INSTANCE_ARN;
    private static Schema $SCHEMA_RDS_DB_CLUSTER_ARN;
    private static Schema $SCHEMA_RDS_DB_PROXY_ARN;
    private static Schema $SCHEMA_RDS_ENDPOINT;
    private static Schema $SCHEMA_SUBNET_IDS;

    public readonly ?VerifiedAccessEndpointProtocol $protocol;

    /**
     * @param ?VerifiedAccessEndpointProtocol $protocol The protocol.
     * @param ?int $port The port.
     * @param ?string $rdsDbInstanceArn The ARN of the RDS instance.
     * @param ?string $rdsDbClusterArn The ARN of the DB cluster.
     * @param ?string $rdsDbProxyArn The ARN of the RDS proxy.
     * @param ?string $rdsEndpoint The RDS endpoint.
     * @param list<string>|null $subnetIds
     */
    public function __construct(
        VerifiedAccessEndpointProtocol|string|null $protocol = null,
        public readonly ?int $port = null,
        public readonly ?string $rdsDbInstanceArn = null,
        public readonly ?string $rdsDbClusterArn = null,
        public readonly ?string $rdsDbProxyArn = null,
        public readonly ?string $rdsEndpoint = null,
        public readonly ?array $subnetIds = null
    ) {
        $this->protocol = $protocol === null || $protocol instanceof VerifiedAccessEndpointProtocol ? $protocol : VerifiedAccessEndpointProtocol::fromValue($protocol);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createVerifiedAccessEndpointRdsOptions();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PROTOCOL = $m[0];
        self::$SCHEMA_PORT = $m[1];
        self::$SCHEMA_RDS_DB_INSTANCE_ARN = $m[2];
        self::$SCHEMA_RDS_DB_CLUSTER_ARN = $m[3];
        self::$SCHEMA_RDS_DB_PROXY_ARN = $m[4];
        self::$SCHEMA_RDS_ENDPOINT = $m[5];
        self::$SCHEMA_SUBNET_IDS = $m[6];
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
        if (isset($this->protocol)) {
            $serializer->serializeString(self::$SCHEMA_PROTOCOL, $this->protocol->value, 0);
        }
        if (isset($this->port)) {
            $serializer->serializeInteger(self::$SCHEMA_PORT, $this->port, 1);
        }
        if (isset($this->rdsDbInstanceArn)) {
            $serializer->serializeString(self::$SCHEMA_RDS_DB_INSTANCE_ARN, $this->rdsDbInstanceArn, 2);
        }
        if (isset($this->rdsDbClusterArn)) {
            $serializer->serializeString(self::$SCHEMA_RDS_DB_CLUSTER_ARN, $this->rdsDbClusterArn, 3);
        }
        if (isset($this->rdsDbProxyArn)) {
            $serializer->serializeString(self::$SCHEMA_RDS_DB_PROXY_ARN, $this->rdsDbProxyArn, 4);
        }
        if (isset($this->rdsEndpoint)) {
            $serializer->serializeString(self::$SCHEMA_RDS_ENDPOINT, $this->rdsEndpoint, 5);
        }
        if (isset($this->subnetIds)) {
            $serializer->serializeList(self::$SCHEMA_SUBNET_IDS, $this->subnetIds, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->protocol,
            1 => $this->port,
            2 => $this->rdsDbInstanceArn,
            3 => $this->rdsDbClusterArn,
            4 => $this->rdsDbProxyArn,
            5 => $this->rdsEndpoint,
            6 => $this->subnetIds,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->protocol,
            $this->port,
            $this->rdsDbInstanceArn,
            $this->rdsDbClusterArn,
            $this->rdsDbProxyArn,
            $this->rdsEndpoint,
            $this->subnetIds
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
