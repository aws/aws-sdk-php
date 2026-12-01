<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\DefaultHttpTokensEnforcedState;
use Aws\Services\Ec2\Shape\DefaultInstanceMetadataEndpointState;
use Aws\Services\Ec2\Shape\DefaultInstanceMetadataTagsState;
use Aws\Services\Ec2\Shape\MetadataDefaultHttpTokensState;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyInstanceMetadataDefaultsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyInstanceMetadataDefaultsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_HTTP_TOKENS;
    private static Schema $SCHEMA_HTTP_PUT_RESPONSE_HOP_LIMIT;
    private static Schema $SCHEMA_HTTP_ENDPOINT;
    private static Schema $SCHEMA_INSTANCE_METADATA_TAGS;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_HTTP_TOKENS_ENFORCED;

    public readonly ?MetadataDefaultHttpTokensState $httpTokens;
    public readonly ?DefaultInstanceMetadataEndpointState $httpEndpoint;
    public readonly ?DefaultInstanceMetadataTagsState $instanceMetadataTags;
    public readonly ?DefaultHttpTokensEnforcedState $httpTokensEnforced;

    /**
     * @param ?MetadataDefaultHttpTokensState $httpTokens Indicates whether IMDSv2 is required. optional – IMDSv2 is
     *        optional, which means that you can use either IMDSv2 or IMDSv1. required – IMDSv2 is required, which means
     * that
     *        IMDSv1 is disabled, and you must use IMDSv2.
     * @param ?int $httpPutResponseHopLimit The maximum number of hops that the metadata token can travel. To indicate no
     *        preference, specify -1. Possible values: Integers from 1 to 64, and -1 to indicate no preference
     * @param ?DefaultInstanceMetadataEndpointState $httpEndpoint Enables or disables the IMDS endpoint on an instance. When
     *        disabled, the instance metadata can't be accessed.
     * @param ?DefaultInstanceMetadataTagsState $instanceMetadataTags Enables or disables access to an instance's tags from
     *        the instance metadata. For more information, see View tags for your EC2 instances using instance metadata in
     * the
     *        Amazon EC2 User Guide.
     * @param ?bool $dryRun Checks whether you have the required permissions for the operation, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?DefaultHttpTokensEnforcedState $httpTokensEnforced Specifies whether to enforce the requirement of IMDSv2 on
     *        an instance at the time of launch. When enforcement is enabled, the instance can't launch unless IMDSv2
     * (HttpTokens)
     *        is set to required. For more information, see Enforce IMDSv2 at the account level in the Amazon EC2 User
     * Guide.
     */
    public function __construct(
        MetadataDefaultHttpTokensState|string|null $httpTokens = null,
        public readonly ?int $httpPutResponseHopLimit = null,
        DefaultInstanceMetadataEndpointState|string|null $httpEndpoint = null,
        DefaultInstanceMetadataTagsState|string|null $instanceMetadataTags = null,
        public readonly ?bool $dryRun = null,
        DefaultHttpTokensEnforcedState|string|null $httpTokensEnforced = null
    ) {
        $this->httpTokens = $httpTokens === null || $httpTokens instanceof MetadataDefaultHttpTokensState ? $httpTokens : MetadataDefaultHttpTokensState::fromValue($httpTokens);
        $this->httpEndpoint = $httpEndpoint === null || $httpEndpoint instanceof DefaultInstanceMetadataEndpointState ? $httpEndpoint : DefaultInstanceMetadataEndpointState::fromValue($httpEndpoint);
        $this->instanceMetadataTags = $instanceMetadataTags === null || $instanceMetadataTags instanceof DefaultInstanceMetadataTagsState ? $instanceMetadataTags : DefaultInstanceMetadataTagsState::fromValue($instanceMetadataTags);
        $this->httpTokensEnforced = $httpTokensEnforced === null || $httpTokensEnforced instanceof DefaultHttpTokensEnforcedState ? $httpTokensEnforced : DefaultHttpTokensEnforcedState::fromValue($httpTokensEnforced);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyInstanceMetadataDefaultsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_HTTP_TOKENS = $m[0];
        self::$SCHEMA_HTTP_PUT_RESPONSE_HOP_LIMIT = $m[1];
        self::$SCHEMA_HTTP_ENDPOINT = $m[2];
        self::$SCHEMA_INSTANCE_METADATA_TAGS = $m[3];
        self::$SCHEMA_DRY_RUN = $m[4];
        self::$SCHEMA_HTTP_TOKENS_ENFORCED = $m[5];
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
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 4);
        }
        if (isset($this->httpTokensEnforced)) {
            $serializer->serializeString(self::$SCHEMA_HTTP_TOKENS_ENFORCED, $this->httpTokensEnforced->value, 5);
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
            4 => $this->dryRun,
            5 => $this->httpTokensEnforced,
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
            $this->dryRun,
            $this->httpTokensEnforced
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
