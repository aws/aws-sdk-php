<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\HttpTokensState;
use Aws\Services\Ec2\Shape\InstanceMetadataEndpointState;
use Aws\Services\Ec2\Shape\InstanceMetadataProtocolState;
use Aws\Services\Ec2\Shape\InstanceMetadataTagsState;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyInstanceMetadataOptionsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyInstanceMetadataOptionsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_HTTP_TOKENS;
    private static Schema $SCHEMA_HTTP_PUT_RESPONSE_HOP_LIMIT;
    private static Schema $SCHEMA_HTTP_ENDPOINT;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_HTTP_PROTOCOL_IPV6;
    private static Schema $SCHEMA_INSTANCE_METADATA_TAGS;

    public readonly ?HttpTokensState $httpTokens;
    public readonly ?InstanceMetadataEndpointState $httpEndpoint;
    public readonly ?InstanceMetadataProtocolState $httpProtocolIpv6;
    public readonly ?InstanceMetadataTagsState $instanceMetadataTags;

    /**
     * @param ?string $instanceId The ID of the instance.
     * @param ?HttpTokensState $httpTokens Indicates whether IMDSv2 is required. optional - IMDSv2 is optional. You can
     *        choose whether to send a session token in your instance metadata retrieval requests. If you retrieve IAM role
     *        credentials without a session token, you receive the IMDSv1 role credentials. If you retrieve IAM role
     * credentials
     *        using a valid session token, you receive the IMDSv2 role credentials. required - IMDSv2 is required. You must
     * send a
     *        session token in your instance metadata retrieval requests. With this option, retrieving the IAM role
     * credentials
     *        always returns IMDSv2 credentials; IMDSv1 credentials are not available. Default: If the value of ImdsSupport
     * for the
     *        Amazon Machine Image (AMI) for your instance is v2.0 and the account level default is set to no-preference,
     * the
     *        default is required. If the value of ImdsSupport for the Amazon Machine Image (AMI) for your instance is v2.0,
     * but
     *        the account level default is set to V1 or V2, the default is optional. The default value can also be affected
     * by
     *        other combinations of parameters. For more information, see Order of precedence for instance metadata options
     * in the
     *        Amazon EC2 User Guide.
     * @param ?int $httpPutResponseHopLimit The desired HTTP PUT response hop limit for instance metadata requests. The
     *        larger the number, the further instance metadata requests can travel. If no parameter is specified, the
     * existing
     *        state is maintained. Possible values: Integers from 1 to 64
     * @param ?InstanceMetadataEndpointState $httpEndpoint Enables or disables the HTTP metadata endpoint on your instances.
     *        If this parameter is not specified, the existing state is maintained. If you specify a value of disabled, you
     * cannot
     *        access your instance metadata.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?InstanceMetadataProtocolState $httpProtocolIpv6 Enables or disables the IPv6 endpoint for the instance
     *        metadata service. Applies only if you enabled the HTTP metadata endpoint.
     * @param ?InstanceMetadataTagsState $instanceMetadataTags Set to enabled to allow access to instance tags from the
     *        instance metadata. Set to disabled to turn off access to instance tags from the instance metadata. For more
     *        information, see View tags for your EC2 instances using instance metadata.
     */
    public function __construct(
        public readonly ?string $instanceId = null,
        HttpTokensState|string|null $httpTokens = null,
        public readonly ?int $httpPutResponseHopLimit = null,
        InstanceMetadataEndpointState|string|null $httpEndpoint = null,
        public readonly ?bool $dryRun = null,
        InstanceMetadataProtocolState|string|null $httpProtocolIpv6 = null,
        InstanceMetadataTagsState|string|null $instanceMetadataTags = null
    ) {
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
        $s = Schemas::modifyInstanceMetadataOptionsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_ID = $m[0];
        self::$SCHEMA_HTTP_TOKENS = $m[1];
        self::$SCHEMA_HTTP_PUT_RESPONSE_HOP_LIMIT = $m[2];
        self::$SCHEMA_HTTP_ENDPOINT = $m[3];
        self::$SCHEMA_DRY_RUN = $m[4];
        self::$SCHEMA_HTTP_PROTOCOL_IPV6 = $m[5];
        self::$SCHEMA_INSTANCE_METADATA_TAGS = $m[6];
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
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 0);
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
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 4);
        }
        if (isset($this->httpProtocolIpv6)) {
            $serializer->serializeString(self::$SCHEMA_HTTP_PROTOCOL_IPV6, $this->httpProtocolIpv6->value, 5);
        }
        if (isset($this->instanceMetadataTags)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_METADATA_TAGS, $this->instanceMetadataTags->value, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceId,
            1 => $this->httpTokens,
            2 => $this->httpPutResponseHopLimit,
            3 => $this->httpEndpoint,
            4 => $this->dryRun,
            5 => $this->httpProtocolIpv6,
            6 => $this->instanceMetadataTags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instanceId,
            $this->httpTokens,
            $this->httpPutResponseHopLimit,
            $this->httpEndpoint,
            $this->dryRun,
            $this->httpProtocolIpv6,
            $this->instanceMetadataTags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
