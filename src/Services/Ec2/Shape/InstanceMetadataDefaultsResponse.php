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
 * The default instance metadata service (IMDS) settings that were set at the account level in the specified Amazon Web
 * Services  Region.
 */
final class InstanceMetadataDefaultsResponse implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceMetadataDefaultsResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_HTTP_TOKENS;
    private static Schema $SCHEMA_HTTP_PUT_RESPONSE_HOP_LIMIT;
    private static Schema $SCHEMA_HTTP_ENDPOINT;
    private static Schema $SCHEMA_INSTANCE_METADATA_TAGS;
    private static Schema $SCHEMA_MANAGED_BY;
    private static Schema $SCHEMA_MANAGED_EXCEPTION_MESSAGE;
    private static Schema $SCHEMA_HTTP_TOKENS_ENFORCED;

    public readonly ?HttpTokensState $httpTokens;
    public readonly ?InstanceMetadataEndpointState $httpEndpoint;
    public readonly ?InstanceMetadataTagsState $instanceMetadataTags;
    public readonly ?ManagedBy $managedBy;
    public readonly ?HttpTokensEnforcedState $httpTokensEnforced;

    /**
     * @param ?HttpTokensState $httpTokens Indicates whether IMDSv2 is required. optional – IMDSv2 is optional, which
     *        means that you can use either IMDSv2 or IMDSv1. required – IMDSv2 is required, which means that IMDSv1 is
     * disabled,
     *        and you must use IMDSv2.
     * @param ?int $httpPutResponseHopLimit The maximum number of hops that the metadata token can travel.
     * @param ?InstanceMetadataEndpointState $httpEndpoint Indicates whether the IMDS endpoint for an instance is enabled or
     *        disabled. When disabled, the instance metadata can't be accessed.
     * @param ?InstanceMetadataTagsState $instanceMetadataTags Indicates whether access to instance tags from the instance
     *        metadata is enabled or disabled. For more information, see View tags for your EC2 instances using instance
     * metadata
     *        in the Amazon EC2 User Guide.
     * @param ?ManagedBy $managedBy The entity that manages the IMDS default settings. Possible values include: account -
     *        The IMDS default settings are managed by the account. declarative-policy - The IMDS default settings are
     * managed by a
     *        declarative policy and can't be modified by the account.
     * @param ?string $managedExceptionMessage The customized exception message that is specified in the declarative policy.
     * @param ?HttpTokensEnforcedState $httpTokensEnforced Indicates whether to enforce the requirement of IMDSv2 on an
     *        instance at the time of launch. When enforcement is enabled, the instance can't launch unless IMDSv2
     * (HttpTokens) is
     *        set to required.
     */
    public function __construct(
        HttpTokensState|string|null $httpTokens = null,
        public readonly ?int $httpPutResponseHopLimit = null,
        InstanceMetadataEndpointState|string|null $httpEndpoint = null,
        InstanceMetadataTagsState|string|null $instanceMetadataTags = null,
        ManagedBy|string|null $managedBy = null,
        public readonly ?string $managedExceptionMessage = null,
        HttpTokensEnforcedState|string|null $httpTokensEnforced = null
    ) {
        $this->httpTokens = $httpTokens === null || $httpTokens instanceof HttpTokensState ? $httpTokens : HttpTokensState::fromValue($httpTokens);
        $this->httpEndpoint = $httpEndpoint === null || $httpEndpoint instanceof InstanceMetadataEndpointState ? $httpEndpoint : InstanceMetadataEndpointState::fromValue($httpEndpoint);
        $this->instanceMetadataTags = $instanceMetadataTags === null || $instanceMetadataTags instanceof InstanceMetadataTagsState ? $instanceMetadataTags : InstanceMetadataTagsState::fromValue($instanceMetadataTags);
        $this->managedBy = $managedBy === null || $managedBy instanceof ManagedBy ? $managedBy : ManagedBy::fromValue($managedBy);
        $this->httpTokensEnforced = $httpTokensEnforced === null || $httpTokensEnforced instanceof HttpTokensEnforcedState ? $httpTokensEnforced : HttpTokensEnforcedState::fromValue($httpTokensEnforced);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::instanceMetadataDefaultsResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_HTTP_TOKENS = $m[0];
        self::$SCHEMA_HTTP_PUT_RESPONSE_HOP_LIMIT = $m[1];
        self::$SCHEMA_HTTP_ENDPOINT = $m[2];
        self::$SCHEMA_INSTANCE_METADATA_TAGS = $m[3];
        self::$SCHEMA_MANAGED_BY = $m[4];
        self::$SCHEMA_MANAGED_EXCEPTION_MESSAGE = $m[5];
        self::$SCHEMA_HTTP_TOKENS_ENFORCED = $m[6];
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
        if (isset($this->instanceMetadataTags)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_METADATA_TAGS, $this->instanceMetadataTags->value, 3);
        }
        if (isset($this->managedBy)) {
            $serializer->serializeString(self::$SCHEMA_MANAGED_BY, $this->managedBy->value, 4);
        }
        if (isset($this->managedExceptionMessage)) {
            $serializer->serializeString(self::$SCHEMA_MANAGED_EXCEPTION_MESSAGE, $this->managedExceptionMessage, 5);
        }
        if (isset($this->httpTokensEnforced)) {
            $serializer->serializeString(self::$SCHEMA_HTTP_TOKENS_ENFORCED, $this->httpTokensEnforced->value, 6);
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
            3 => $this->instanceMetadataTags,
            4 => $this->managedBy,
            5 => $this->managedExceptionMessage,
            6 => $this->httpTokensEnforced,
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
            $this->httpEndpoint,
            $this->instanceMetadataTags,
            $this->managedBy,
            $this->managedExceptionMessage,
            $this->httpTokensEnforced
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
