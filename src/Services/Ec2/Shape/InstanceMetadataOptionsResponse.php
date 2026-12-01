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
 * The metadata options for the instance.
 */
final class InstanceMetadataOptionsResponse implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceMetadataOptionsResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_HTTP_TOKENS;
    private static Schema $SCHEMA_HTTP_PUT_RESPONSE_HOP_LIMIT;
    private static Schema $SCHEMA_HTTP_ENDPOINT;
    private static Schema $SCHEMA_HTTP_PROTOCOL_IPV6;
    private static Schema $SCHEMA_INSTANCE_METADATA_TAGS;

    public readonly ?InstanceMetadataOptionsState $state;
    public readonly ?HttpTokensState $httpTokens;
    public readonly ?InstanceMetadataEndpointState $httpEndpoint;
    public readonly ?InstanceMetadataProtocolState $httpProtocolIpv6;
    public readonly ?InstanceMetadataTagsState $instanceMetadataTags;

    /**
     * @param ?InstanceMetadataOptionsState $state The state of the metadata option changes. pending - The metadata options
     *        are being updated and the instance is not ready to process metadata traffic with the new selection. applied -
     * The
     *        metadata options have been successfully applied on the instance.
     * @param ?HttpTokensState $httpTokens Indicates whether IMDSv2 is required. optional - IMDSv2 is optional, which means
     *        that you can use either IMDSv2 or IMDSv1. required - IMDSv2 is required, which means that IMDSv1 is disabled,
     * and you
     *        must use IMDSv2.
     * @param ?int $httpPutResponseHopLimit The maximum number of hops that the metadata token can travel. Possible values:
     *        Integers from 1 to 64
     * @param ?InstanceMetadataEndpointState $httpEndpoint Indicates whether the HTTP metadata endpoint on your instances is
     *        enabled or disabled. If the value is disabled, you cannot access your instance metadata.
     * @param ?InstanceMetadataProtocolState $httpProtocolIpv6 Indicates whether the IPv6 endpoint for the instance metadata
     *        service is enabled or disabled. Default: disabled
     * @param ?InstanceMetadataTagsState $instanceMetadataTags Indicates whether access to instance tags from the instance
     *        metadata is enabled or disabled. For more information, see View tags for your EC2 instances using instance
     * metadata.
     */
    public function __construct(
        InstanceMetadataOptionsState|string|null $state = null,
        HttpTokensState|string|null $httpTokens = null,
        public readonly ?int $httpPutResponseHopLimit = null,
        InstanceMetadataEndpointState|string|null $httpEndpoint = null,
        InstanceMetadataProtocolState|string|null $httpProtocolIpv6 = null,
        InstanceMetadataTagsState|string|null $instanceMetadataTags = null
    ) {
        $this->state = $state === null || $state instanceof InstanceMetadataOptionsState ? $state : InstanceMetadataOptionsState::fromValue($state);
        $this->httpTokens = $httpTokens === null || $httpTokens instanceof HttpTokensState ? $httpTokens : HttpTokensState::fromValue($httpTokens);
        $this->httpEndpoint = $httpEndpoint === null || $httpEndpoint instanceof InstanceMetadataEndpointState ? $httpEndpoint : InstanceMetadataEndpointState::fromValue($httpEndpoint);
        $this->httpProtocolIpv6 = $httpProtocolIpv6 === null || $httpProtocolIpv6 instanceof InstanceMetadataProtocolState ? $httpProtocolIpv6 : InstanceMetadataProtocolState::fromValue($httpProtocolIpv6);
        $this->instanceMetadataTags = $instanceMetadataTags === null || $instanceMetadataTags instanceof InstanceMetadataTagsState ? $instanceMetadataTags : InstanceMetadataTagsState::fromValue($instanceMetadataTags);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::instanceMetadataOptionsResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_STATE = $m[0];
        self::$SCHEMA_HTTP_TOKENS = $m[1];
        self::$SCHEMA_HTTP_PUT_RESPONSE_HOP_LIMIT = $m[2];
        self::$SCHEMA_HTTP_ENDPOINT = $m[3];
        self::$SCHEMA_HTTP_PROTOCOL_IPV6 = $m[4];
        self::$SCHEMA_INSTANCE_METADATA_TAGS = $m[5];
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
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 0);
        }
        if (isset($this->httpTokens)) {
            $serializer->serializeString(self::$SCHEMA_HTTP_TOKENS, $this->httpTokens->value, 1);
        }
        if (isset($this->httpPutResponseHopLimit)) {
            $serializer->serializeInteger(self::$SCHEMA_HTTP_PUT_RESPONSE_HOP_LIMIT, $this->httpPutResponseHopLimit, 2);
        }
        if (isset($this->httpEndpoint)) {
            $serializer->serializeString(self::$SCHEMA_HTTP_ENDPOINT, $this->httpEndpoint->value, 3);
        }
        if (isset($this->httpProtocolIpv6)) {
            $serializer->serializeString(self::$SCHEMA_HTTP_PROTOCOL_IPV6, $this->httpProtocolIpv6->value, 4);
        }
        if (isset($this->instanceMetadataTags)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_METADATA_TAGS, $this->instanceMetadataTags->value, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->state,
            1 => $this->httpTokens,
            2 => $this->httpPutResponseHopLimit,
            3 => $this->httpEndpoint,
            4 => $this->httpProtocolIpv6,
            5 => $this->instanceMetadataTags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->state,
            $this->httpTokens,
            $this->httpPutResponseHopLimit,
            $this->httpEndpoint,
            $this->httpProtocolIpv6,
            $this->instanceMetadataTags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
