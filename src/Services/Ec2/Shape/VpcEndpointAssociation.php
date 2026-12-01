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
 * Describes the VPC resources, VPC endpoint services, Lattice services, or service networks associated with the VPC
 * endpoint.
 */
final class VpcEndpointAssociation implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VpcEndpointAssociation';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ID;
    private static Schema $SCHEMA_VPC_ENDPOINT_ID;
    private static Schema $SCHEMA_SERVICE_NETWORK_ARN;
    private static Schema $SCHEMA_SERVICE_NETWORK_NAME;
    private static Schema $SCHEMA_ASSOCIATED_RESOURCE_ACCESSIBILITY;
    private static Schema $SCHEMA_FAILURE_REASON;
    private static Schema $SCHEMA_FAILURE_CODE;
    private static Schema $SCHEMA_DNS_ENTRY;
    private static Schema $SCHEMA_PRIVATE_DNS_ENTRY;
    private static Schema $SCHEMA_ASSOCIATED_RESOURCE_ARN;
    private static Schema $SCHEMA_RESOURCE_CONFIGURATION_GROUP_ARN;
    private static Schema $SCHEMA_TAGS;

    /**
     * @param ?string $id The ID of the VPC endpoint association.
     * @param ?string $vpcEndpointId The ID of the VPC endpoint.
     * @param ?string $serviceNetworkArn The Amazon Resource Name (ARN) of the service network.
     * @param ?string $serviceNetworkName The name of the service network.
     * @param ?string $associatedResourceAccessibility The connectivity status of the resources associated to a VPC
     *        endpoint. The resource is accessible if the associated resource configuration is AVAILABLE, otherwise the
     * resource is
     *        inaccessible.
     * @param ?string $failureReason A message related to why an VPC endpoint association failed.
     * @param ?string $failureCode An error code related to why an VPC endpoint association failed.
     * @param ?DnsEntry $dnsEntry The DNS entry of the VPC endpoint association.
     * @param ?DnsEntry $privateDnsEntry The private DNS entry of the VPC endpoint association.
     * @param ?string $associatedResourceArn The Amazon Resource Name (ARN) of the associated resource.
     * @param ?string $resourceConfigurationGroupArn The Amazon Resource Name (ARN) of the resource configuration group.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $id = null,
        public readonly ?string $vpcEndpointId = null,
        public readonly ?string $serviceNetworkArn = null,
        public readonly ?string $serviceNetworkName = null,
        public readonly ?string $associatedResourceAccessibility = null,
        public readonly ?string $failureReason = null,
        public readonly ?string $failureCode = null,
        public readonly ?DnsEntry $dnsEntry = null,
        public readonly ?DnsEntry $privateDnsEntry = null,
        public readonly ?string $associatedResourceArn = null,
        public readonly ?string $resourceConfigurationGroupArn = null,
        public readonly ?array $tags = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::vpcEndpointAssociation();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ID = $m[0];
        self::$SCHEMA_VPC_ENDPOINT_ID = $m[1];
        self::$SCHEMA_SERVICE_NETWORK_ARN = $m[2];
        self::$SCHEMA_SERVICE_NETWORK_NAME = $m[3];
        self::$SCHEMA_ASSOCIATED_RESOURCE_ACCESSIBILITY = $m[4];
        self::$SCHEMA_FAILURE_REASON = $m[5];
        self::$SCHEMA_FAILURE_CODE = $m[6];
        self::$SCHEMA_DNS_ENTRY = $m[7];
        self::$SCHEMA_PRIVATE_DNS_ENTRY = $m[8];
        self::$SCHEMA_ASSOCIATED_RESOURCE_ARN = $m[9];
        self::$SCHEMA_RESOURCE_CONFIGURATION_GROUP_ARN = $m[10];
        self::$SCHEMA_TAGS = $m[11];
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
        if (isset($this->id)) {
            $serializer->serializeString(self::$SCHEMA_ID, $this->id, 0);
        }
        if (isset($this->vpcEndpointId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ENDPOINT_ID, $this->vpcEndpointId, 1);
        }
        if (isset($this->serviceNetworkArn)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_NETWORK_ARN, $this->serviceNetworkArn, 2);
        }
        if (isset($this->serviceNetworkName)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_NETWORK_NAME, $this->serviceNetworkName, 3);
        }
        if (isset($this->associatedResourceAccessibility)) {
            $serializer->serializeString(self::$SCHEMA_ASSOCIATED_RESOURCE_ACCESSIBILITY, $this->associatedResourceAccessibility, 4);
        }
        if (isset($this->failureReason)) {
            $serializer->serializeString(self::$SCHEMA_FAILURE_REASON, $this->failureReason, 5);
        }
        if (isset($this->failureCode)) {
            $serializer->serializeString(self::$SCHEMA_FAILURE_CODE, $this->failureCode, 6);
        }
        if (isset($this->dnsEntry)) {
            $serializer->serializeStruct(self::$SCHEMA_DNS_ENTRY, $this->dnsEntry, 7);
        }
        if (isset($this->privateDnsEntry)) {
            $serializer->serializeStruct(self::$SCHEMA_PRIVATE_DNS_ENTRY, $this->privateDnsEntry, 8);
        }
        if (isset($this->associatedResourceArn)) {
            $serializer->serializeString(self::$SCHEMA_ASSOCIATED_RESOURCE_ARN, $this->associatedResourceArn, 9);
        }
        if (isset($this->resourceConfigurationGroupArn)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_CONFIGURATION_GROUP_ARN, $this->resourceConfigurationGroupArn, 10);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 11);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->id,
            1 => $this->vpcEndpointId,
            2 => $this->serviceNetworkArn,
            3 => $this->serviceNetworkName,
            4 => $this->associatedResourceAccessibility,
            5 => $this->failureReason,
            6 => $this->failureCode,
            7 => $this->dnsEntry,
            8 => $this->privateDnsEntry,
            9 => $this->associatedResourceArn,
            10 => $this->resourceConfigurationGroupArn,
            11 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->id,
            $this->vpcEndpointId,
            $this->serviceNetworkArn,
            $this->serviceNetworkName,
            $this->associatedResourceAccessibility,
            $this->failureReason,
            $this->failureCode,
            $this->dnsEntry,
            $this->privateDnsEntry,
            $this->associatedResourceArn,
            $this->resourceConfigurationGroupArn,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
