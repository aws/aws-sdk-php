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
 * Describes the metadata options for the instances. Supported only for fleets of type instant.
 */
final class FleetInstanceMetadataOptionsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#FleetInstanceMetadataOptionsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_HTTP_TOKENS;
    private static Schema $SCHEMA_HTTP_PUT_RESPONSE_HOP_LIMIT;
    private static Schema $SCHEMA_HTTP_ENDPOINT;

    public readonly ?FleetHttpTokensState $httpTokens;
    public readonly ?FleetInstanceMetadataEndpointState $httpEndpoint;

    /**
     * @param ?FleetHttpTokensState $httpTokens Indicates whether IMDSv2 is required. optional - IMDSv2 is optional, which
     *        means that you can use either IMDSv2 or IMDSv1. required - IMDSv2 is required, which means that IMDSv1 is
     * disabled,
     *        and you must use IMDSv2.
     * @param ?int $httpPutResponseHopLimit The desired HTTP PUT response hop limit for instance metadata requests. The
     *        larger the number, the further instance metadata requests can travel. Default: 1 Possible values: Integers
     * from 1 to
     *        64
     * @param ?FleetInstanceMetadataEndpointState $httpEndpoint Enables or disables the HTTP metadata endpoint on your
     *        instances. enabled - The HTTP metadata endpoint is enabled. disabled - The HTTP metadata endpoint is disabled.
     */
    public function __construct(
        FleetHttpTokensState|string|null $httpTokens = null,
        public readonly ?int $httpPutResponseHopLimit = null,
        FleetInstanceMetadataEndpointState|string|null $httpEndpoint = null
    ) {
        $this->httpTokens = $httpTokens === null || $httpTokens instanceof FleetHttpTokensState ? $httpTokens : FleetHttpTokensState::fromValue($httpTokens);
        $this->httpEndpoint = $httpEndpoint === null || $httpEndpoint instanceof FleetInstanceMetadataEndpointState ? $httpEndpoint : FleetInstanceMetadataEndpointState::fromValue($httpEndpoint);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::fleetInstanceMetadataOptionsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_HTTP_TOKENS = $m[0];
        self::$SCHEMA_HTTP_PUT_RESPONSE_HOP_LIMIT = $m[1];
        self::$SCHEMA_HTTP_ENDPOINT = $m[2];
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
        if (isset($this->httpTokens)) {
            $serializer->serializeString(self::$SCHEMA_HTTP_TOKENS, $this->httpTokens->value, 0);
        }
        if (isset($this->httpPutResponseHopLimit)) {
            $serializer->serializeInteger(self::$SCHEMA_HTTP_PUT_RESPONSE_HOP_LIMIT, $this->httpPutResponseHopLimit, 1);
        }
        if (isset($this->httpEndpoint)) {
            $serializer->serializeString(self::$SCHEMA_HTTP_ENDPOINT, $this->httpEndpoint->value, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->httpTokens,
            1 => $this->httpPutResponseHopLimit,
            2 => $this->httpEndpoint,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->httpTokens,
            $this->httpPutResponseHopLimit,
            $this->httpEndpoint
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
