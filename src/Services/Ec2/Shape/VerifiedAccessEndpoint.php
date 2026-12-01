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
 * An Amazon Web Services Verified Access endpoint specifies the application that Amazon Web Services Verified Access
 * provides access to. It must be attached to an Amazon Web Services Verified Access group. An Amazon Web Services
 * Verified Access endpoint must also have an attached access policy before you attached it to a group.
 */
final class VerifiedAccessEndpoint implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VerifiedAccessEndpoint';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VERIFIED_ACCESS_INSTANCE_ID;
    private static Schema $SCHEMA_VERIFIED_ACCESS_GROUP_ID;
    private static Schema $SCHEMA_VERIFIED_ACCESS_ENDPOINT_ID;
    private static Schema $SCHEMA_APPLICATION_DOMAIN;
    private static Schema $SCHEMA_ENDPOINT_TYPE;
    private static Schema $SCHEMA_ATTACHMENT_TYPE;
    private static Schema $SCHEMA_DOMAIN_CERTIFICATE_ARN;
    private static Schema $SCHEMA_ENDPOINT_DOMAIN;
    private static Schema $SCHEMA_DEVICE_VALIDATION_DOMAIN;
    private static Schema $SCHEMA_SECURITY_GROUP_IDS;
    private static Schema $SCHEMA_LOAD_BALANCER_OPTIONS;
    private static Schema $SCHEMA_NETWORK_INTERFACE_OPTIONS;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_CREATION_TIME;
    private static Schema $SCHEMA_LAST_UPDATED_TIME;
    private static Schema $SCHEMA_DELETION_TIME;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_SSE_SPECIFICATION;
    private static Schema $SCHEMA_RDS_OPTIONS;
    private static Schema $SCHEMA_CIDR_OPTIONS;

    public readonly ?VerifiedAccessEndpointType $endpointType;
    public readonly ?VerifiedAccessEndpointAttachmentType $attachmentType;

    /**
     * @param ?string $verifiedAccessInstanceId The ID of the Amazon Web Services Verified Access instance.
     * @param ?string $verifiedAccessGroupId The ID of the Amazon Web Services Verified Access group.
     * @param ?string $verifiedAccessEndpointId The ID of the Amazon Web Services Verified Access endpoint.
     * @param ?string $applicationDomain The DNS name for users to reach your application.
     * @param ?VerifiedAccessEndpointType $endpointType The type of Amazon Web Services Verified Access endpoint. Incoming
     *        application requests will be sent to an IP address, load balancer or a network interface depending on the
     * endpoint
     *        type specified.
     * @param ?VerifiedAccessEndpointAttachmentType $attachmentType The type of attachment used to provide connectivity
     *        between the Amazon Web Services Verified Access endpoint and the application.
     * @param ?string $domainCertificateArn The ARN of a public TLS/SSL certificate imported into or created with ACM.
     * @param ?string $endpointDomain A DNS name that is generated for the endpoint.
     * @param ?string $deviceValidationDomain Returned if endpoint has a device trust provider attached.
     * @param list<string>|null $securityGroupIds
     * @param ?VerifiedAccessEndpointLoadBalancerOptions $loadBalancerOptions The load balancer details if creating the
     *        Amazon Web Services Verified Access endpoint as load-balancertype.
     * @param ?VerifiedAccessEndpointEniOptions $networkInterfaceOptions The options for network-interface type endpoint.
     * @param ?VerifiedAccessEndpointStatus $status The endpoint status.
     * @param ?string $description A description for the Amazon Web Services Verified Access endpoint.
     * @param ?string $creationTime The creation time.
     * @param ?string $lastUpdatedTime The last updated time.
     * @param ?string $deletionTime The deletion time.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?VerifiedAccessSseSpecificationResponse $sseSpecification The options in use for server side encryption.
     * @param ?VerifiedAccessEndpointRdsOptions $rdsOptions The options for an RDS endpoint.
     * @param ?VerifiedAccessEndpointCidrOptions $cidrOptions The options for a CIDR endpoint.
     */
    public function __construct(
        public readonly ?string $verifiedAccessInstanceId = null,
        public readonly ?string $verifiedAccessGroupId = null,
        public readonly ?string $verifiedAccessEndpointId = null,
        public readonly ?string $applicationDomain = null,
        VerifiedAccessEndpointType|string|null $endpointType = null,
        VerifiedAccessEndpointAttachmentType|string|null $attachmentType = null,
        public readonly ?string $domainCertificateArn = null,
        public readonly ?string $endpointDomain = null,
        public readonly ?string $deviceValidationDomain = null,
        public readonly ?array $securityGroupIds = null,
        public readonly ?VerifiedAccessEndpointLoadBalancerOptions $loadBalancerOptions = null,
        public readonly ?VerifiedAccessEndpointEniOptions $networkInterfaceOptions = null,
        public readonly ?VerifiedAccessEndpointStatus $status = null,
        public readonly ?string $description = null,
        public readonly ?string $creationTime = null,
        public readonly ?string $lastUpdatedTime = null,
        public readonly ?string $deletionTime = null,
        public readonly ?array $tags = null,
        public readonly ?VerifiedAccessSseSpecificationResponse $sseSpecification = null,
        public readonly ?VerifiedAccessEndpointRdsOptions $rdsOptions = null,
        public readonly ?VerifiedAccessEndpointCidrOptions $cidrOptions = null
    ) {
        $this->endpointType = $endpointType === null || $endpointType instanceof VerifiedAccessEndpointType ? $endpointType : VerifiedAccessEndpointType::fromValue($endpointType);
        $this->attachmentType = $attachmentType === null || $attachmentType instanceof VerifiedAccessEndpointAttachmentType ? $attachmentType : VerifiedAccessEndpointAttachmentType::fromValue($attachmentType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::verifiedAccessEndpoint();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VERIFIED_ACCESS_INSTANCE_ID = $m[0];
        self::$SCHEMA_VERIFIED_ACCESS_GROUP_ID = $m[1];
        self::$SCHEMA_VERIFIED_ACCESS_ENDPOINT_ID = $m[2];
        self::$SCHEMA_APPLICATION_DOMAIN = $m[3];
        self::$SCHEMA_ENDPOINT_TYPE = $m[4];
        self::$SCHEMA_ATTACHMENT_TYPE = $m[5];
        self::$SCHEMA_DOMAIN_CERTIFICATE_ARN = $m[6];
        self::$SCHEMA_ENDPOINT_DOMAIN = $m[7];
        self::$SCHEMA_DEVICE_VALIDATION_DOMAIN = $m[8];
        self::$SCHEMA_SECURITY_GROUP_IDS = $m[9];
        self::$SCHEMA_LOAD_BALANCER_OPTIONS = $m[10];
        self::$SCHEMA_NETWORK_INTERFACE_OPTIONS = $m[11];
        self::$SCHEMA_STATUS = $m[12];
        self::$SCHEMA_DESCRIPTION = $m[13];
        self::$SCHEMA_CREATION_TIME = $m[14];
        self::$SCHEMA_LAST_UPDATED_TIME = $m[15];
        self::$SCHEMA_DELETION_TIME = $m[16];
        self::$SCHEMA_TAGS = $m[17];
        self::$SCHEMA_SSE_SPECIFICATION = $m[18];
        self::$SCHEMA_RDS_OPTIONS = $m[19];
        self::$SCHEMA_CIDR_OPTIONS = $m[20];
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
        if (isset($this->verifiedAccessInstanceId)) {
            $serializer->serializeString(self::$SCHEMA_VERIFIED_ACCESS_INSTANCE_ID, $this->verifiedAccessInstanceId, 0);
        }
        if (isset($this->verifiedAccessGroupId)) {
            $serializer->serializeString(self::$SCHEMA_VERIFIED_ACCESS_GROUP_ID, $this->verifiedAccessGroupId, 1);
        }
        if (isset($this->verifiedAccessEndpointId)) {
            $serializer->serializeString(self::$SCHEMA_VERIFIED_ACCESS_ENDPOINT_ID, $this->verifiedAccessEndpointId, 2);
        }
        if (isset($this->applicationDomain)) {
            $serializer->serializeString(self::$SCHEMA_APPLICATION_DOMAIN, $this->applicationDomain, 3);
        }
        if (isset($this->endpointType)) {
            $serializer->serializeString(self::$SCHEMA_ENDPOINT_TYPE, $this->endpointType->value, 4);
        }
        if (isset($this->attachmentType)) {
            $serializer->serializeString(self::$SCHEMA_ATTACHMENT_TYPE, $this->attachmentType->value, 5);
        }
        if (isset($this->domainCertificateArn)) {
            $serializer->serializeString(self::$SCHEMA_DOMAIN_CERTIFICATE_ARN, $this->domainCertificateArn, 6);
        }
        if (isset($this->endpointDomain)) {
            $serializer->serializeString(self::$SCHEMA_ENDPOINT_DOMAIN, $this->endpointDomain, 7);
        }
        if (isset($this->deviceValidationDomain)) {
            $serializer->serializeString(self::$SCHEMA_DEVICE_VALIDATION_DOMAIN, $this->deviceValidationDomain, 8);
        }
        if (isset($this->securityGroupIds)) {
            $serializer->serializeList(self::$SCHEMA_SECURITY_GROUP_IDS, $this->securityGroupIds, 9);
        }
        if (isset($this->loadBalancerOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_LOAD_BALANCER_OPTIONS, $this->loadBalancerOptions, 10);
        }
        if (isset($this->networkInterfaceOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_NETWORK_INTERFACE_OPTIONS, $this->networkInterfaceOptions, 11);
        }
        if (isset($this->status)) {
            $serializer->serializeStruct(self::$SCHEMA_STATUS, $this->status, 12);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 13);
        }
        if (isset($this->creationTime)) {
            $serializer->serializeString(self::$SCHEMA_CREATION_TIME, $this->creationTime, 14);
        }
        if (isset($this->lastUpdatedTime)) {
            $serializer->serializeString(self::$SCHEMA_LAST_UPDATED_TIME, $this->lastUpdatedTime, 15);
        }
        if (isset($this->deletionTime)) {
            $serializer->serializeString(self::$SCHEMA_DELETION_TIME, $this->deletionTime, 16);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 17);
        }
        if (isset($this->sseSpecification)) {
            $serializer->serializeStruct(self::$SCHEMA_SSE_SPECIFICATION, $this->sseSpecification, 18);
        }
        if (isset($this->rdsOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_RDS_OPTIONS, $this->rdsOptions, 19);
        }
        if (isset($this->cidrOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_CIDR_OPTIONS, $this->cidrOptions, 20);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->verifiedAccessInstanceId,
            1 => $this->verifiedAccessGroupId,
            2 => $this->verifiedAccessEndpointId,
            3 => $this->applicationDomain,
            4 => $this->endpointType,
            5 => $this->attachmentType,
            6 => $this->domainCertificateArn,
            7 => $this->endpointDomain,
            8 => $this->deviceValidationDomain,
            9 => $this->securityGroupIds,
            10 => $this->loadBalancerOptions,
            11 => $this->networkInterfaceOptions,
            12 => $this->status,
            13 => $this->description,
            14 => $this->creationTime,
            15 => $this->lastUpdatedTime,
            16 => $this->deletionTime,
            17 => $this->tags,
            18 => $this->sseSpecification,
            19 => $this->rdsOptions,
            20 => $this->cidrOptions,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->verifiedAccessInstanceId,
            $this->verifiedAccessGroupId,
            $this->verifiedAccessEndpointId,
            $this->applicationDomain,
            $this->endpointType,
            $this->attachmentType,
            $this->domainCertificateArn,
            $this->endpointDomain,
            $this->deviceValidationDomain,
            $this->securityGroupIds,
            $this->loadBalancerOptions,
            $this->networkInterfaceOptions,
            $this->status,
            $this->description,
            $this->creationTime,
            $this->lastUpdatedTime,
            $this->deletionTime,
            $this->tags,
            $this->sseSpecification,
            $this->rdsOptions,
            $this->cidrOptions
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
