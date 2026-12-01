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
 * The RDS options for a Verified Access endpoint.
 */
final class ModifyVerifiedAccessEndpointRdsOptions implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyVerifiedAccessEndpointRdsOptions';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SUBNET_IDS;
    private static Schema $SCHEMA_PORT;
    private static Schema $SCHEMA_RDS_ENDPOINT;

    /**
     * @param list<string>|null $subnetIds
     * @param ?int $port The port.
     * @param ?string $rdsEndpoint The RDS endpoint.
     */
    public function __construct(
        public readonly ?array $subnetIds = null,
        public readonly ?int $port = null,
        public readonly ?string $rdsEndpoint = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyVerifiedAccessEndpointRdsOptions();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SUBNET_IDS = $m[0];
        self::$SCHEMA_PORT = $m[1];
        self::$SCHEMA_RDS_ENDPOINT = $m[2];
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
        if (isset($this->subnetIds)) {
            $serializer->serializeList(self::$SCHEMA_SUBNET_IDS, $this->subnetIds, 0);
        }
        if (isset($this->port)) {
            $serializer->serializeInteger(self::$SCHEMA_PORT, $this->port, 1);
        }
        if (isset($this->rdsEndpoint)) {
            $serializer->serializeString(self::$SCHEMA_RDS_ENDPOINT, $this->rdsEndpoint, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->subnetIds,
            1 => $this->port,
            2 => $this->rdsEndpoint,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->subnetIds,
            $this->port,
            $this->rdsEndpoint
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
