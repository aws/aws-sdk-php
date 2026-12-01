<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\CreateVerifiedAccessEndpointCidrOptions;
use Aws\Services\Ec2\Shape\CreateVerifiedAccessEndpointEniOptions;
use Aws\Services\Ec2\Shape\CreateVerifiedAccessEndpointLoadBalancerOptions;
use Aws\Services\Ec2\Shape\CreateVerifiedAccessEndpointRdsOptions;
use Aws\Services\Ec2\Shape\VerifiedAccessEndpointAttachmentType;
use Aws\Services\Ec2\Shape\VerifiedAccessEndpointType;
use Aws\Services\Ec2\Shape\VerifiedAccessSseSpecificationRequest;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateVerifiedAccessEndpointRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateVerifiedAccessEndpointRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VERIFIED_ACCESS_GROUP_ID;
    private static Schema $SCHEMA_ENDPOINT_TYPE;
    private static Schema $SCHEMA_ATTACHMENT_TYPE;
    private static Schema $SCHEMA_DOMAIN_CERTIFICATE_ARN;
    private static Schema $SCHEMA_APPLICATION_DOMAIN;
    private static Schema $SCHEMA_ENDPOINT_DOMAIN_PREFIX;
    private static Schema $SCHEMA_SECURITY_GROUP_IDS;
    private static Schema $SCHEMA_LOAD_BALANCER_OPTIONS;
    private static Schema $SCHEMA_NETWORK_INTERFACE_OPTIONS;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_POLICY_DOCUMENT;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_SSE_SPECIFICATION;
    private static Schema $SCHEMA_RDS_OPTIONS;
    private static Schema $SCHEMA_CIDR_OPTIONS;

    public readonly ?VerifiedAccessEndpointType $endpointType;
    public readonly ?VerifiedAccessEndpointAttachmentType $attachmentType;

    /**
     * @param ?string $verifiedAccessGroupId The ID of the Verified Access group to associate the endpoint with.
     * @param ?VerifiedAccessEndpointType $endpointType The type of Verified Access endpoint to create.
     * @param ?VerifiedAccessEndpointAttachmentType $attachmentType The type of attachment.
     * @param ?string $domainCertificateArn The ARN of the public TLS/SSL certificate in Amazon Web Services Certificate
     *        Manager to associate with the endpoint. The CN in the certificate must match the DNS name your end users will
     * use to
     *        reach your application.
     * @param ?string $applicationDomain The DNS name for users to reach your application.
     * @param ?string $endpointDomainPrefix A custom identifier that is prepended to the DNS name that is generated for the
     *        endpoint.
     * @param list<string>|null $securityGroupIds
     * @param ?CreateVerifiedAccessEndpointLoadBalancerOptions $loadBalancerOptions The load balancer details. This
     *        parameter is required if the endpoint type is load-balancer.
     * @param ?CreateVerifiedAccessEndpointEniOptions $networkInterfaceOptions The network interface details. This parameter
     *        is required if the endpoint type is network-interface.
     * @param ?string $description A description for the Verified Access endpoint.
     * @param ?string $policyDocument The Verified Access policy document.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?string $clientToken A unique, case-sensitive token that you provide to ensure idempotency of your
     *        modification request. For more information, see Ensuring idempotency.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?VerifiedAccessSseSpecificationRequest $sseSpecification The options for server side encryption.
     * @param ?CreateVerifiedAccessEndpointRdsOptions $rdsOptions The RDS details. This parameter is required if the
     *        endpoint type is rds.
     * @param ?CreateVerifiedAccessEndpointCidrOptions $cidrOptions The CIDR options. This parameter is required if the
     *        endpoint type is cidr.
     */
    public function __construct(
        public readonly ?string $verifiedAccessGroupId = null,
        VerifiedAccessEndpointType|string|null $endpointType = null,
        VerifiedAccessEndpointAttachmentType|string|null $attachmentType = null,
        public readonly ?string $domainCertificateArn = null,
        public readonly ?string $applicationDomain = null,
        public readonly ?string $endpointDomainPrefix = null,
        public readonly ?array $securityGroupIds = null,
        public readonly ?CreateVerifiedAccessEndpointLoadBalancerOptions $loadBalancerOptions = null,
        public readonly ?CreateVerifiedAccessEndpointEniOptions $networkInterfaceOptions = null,
        public readonly ?string $description = null,
        public readonly ?string $policyDocument = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?string $clientToken = null,
        public readonly ?bool $dryRun = null,
        public readonly ?VerifiedAccessSseSpecificationRequest $sseSpecification = null,
        public readonly ?CreateVerifiedAccessEndpointRdsOptions $rdsOptions = null,
        public readonly ?CreateVerifiedAccessEndpointCidrOptions $cidrOptions = null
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
        $s = Schemas::createVerifiedAccessEndpointRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VERIFIED_ACCESS_GROUP_ID = $m[0];
        self::$SCHEMA_ENDPOINT_TYPE = $m[1];
        self::$SCHEMA_ATTACHMENT_TYPE = $m[2];
        self::$SCHEMA_DOMAIN_CERTIFICATE_ARN = $m[3];
        self::$SCHEMA_APPLICATION_DOMAIN = $m[4];
        self::$SCHEMA_ENDPOINT_DOMAIN_PREFIX = $m[5];
        self::$SCHEMA_SECURITY_GROUP_IDS = $m[6];
        self::$SCHEMA_LOAD_BALANCER_OPTIONS = $m[7];
        self::$SCHEMA_NETWORK_INTERFACE_OPTIONS = $m[8];
        self::$SCHEMA_DESCRIPTION = $m[9];
        self::$SCHEMA_POLICY_DOCUMENT = $m[10];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[11];
        self::$SCHEMA_CLIENT_TOKEN = $m[12];
        self::$SCHEMA_DRY_RUN = $m[13];
        self::$SCHEMA_SSE_SPECIFICATION = $m[14];
        self::$SCHEMA_RDS_OPTIONS = $m[15];
        self::$SCHEMA_CIDR_OPTIONS = $m[16];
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
        if (isset($this->verifiedAccessGroupId)) {
            $serializer->serializeString(self::$SCHEMA_VERIFIED_ACCESS_GROUP_ID, $this->verifiedAccessGroupId, 0);
        }
        if (isset($this->endpointType)) {
            $serializer->serializeString(self::$SCHEMA_ENDPOINT_TYPE, $this->endpointType->value, 1);
        }
        if (isset($this->attachmentType)) {
            $serializer->serializeString(self::$SCHEMA_ATTACHMENT_TYPE, $this->attachmentType->value, 2);
        }
        if (isset($this->domainCertificateArn)) {
            $serializer->serializeString(self::$SCHEMA_DOMAIN_CERTIFICATE_ARN, $this->domainCertificateArn, 3);
        }
        if (isset($this->applicationDomain)) {
            $serializer->serializeString(self::$SCHEMA_APPLICATION_DOMAIN, $this->applicationDomain, 4);
        }
        if (isset($this->endpointDomainPrefix)) {
            $serializer->serializeString(self::$SCHEMA_ENDPOINT_DOMAIN_PREFIX, $this->endpointDomainPrefix, 5);
        }
        if (isset($this->securityGroupIds)) {
            $serializer->serializeList(self::$SCHEMA_SECURITY_GROUP_IDS, $this->securityGroupIds, 6);
        }
        if (isset($this->loadBalancerOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_LOAD_BALANCER_OPTIONS, $this->loadBalancerOptions, 7);
        }
        if (isset($this->networkInterfaceOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_NETWORK_INTERFACE_OPTIONS, $this->networkInterfaceOptions, 8);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 9);
        }
        if (isset($this->policyDocument)) {
            $serializer->serializeString(self::$SCHEMA_POLICY_DOCUMENT, $this->policyDocument, 10);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 11);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 12);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 13);
        }
        if (isset($this->sseSpecification)) {
            $serializer->serializeStruct(self::$SCHEMA_SSE_SPECIFICATION, $this->sseSpecification, 14);
        }
        if (isset($this->rdsOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_RDS_OPTIONS, $this->rdsOptions, 15);
        }
        if (isset($this->cidrOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_CIDR_OPTIONS, $this->cidrOptions, 16);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->verifiedAccessGroupId,
            1 => $this->endpointType,
            2 => $this->attachmentType,
            3 => $this->domainCertificateArn,
            4 => $this->applicationDomain,
            5 => $this->endpointDomainPrefix,
            6 => $this->securityGroupIds,
            7 => $this->loadBalancerOptions,
            8 => $this->networkInterfaceOptions,
            9 => $this->description,
            10 => $this->policyDocument,
            11 => $this->tagSpecifications,
            12 => $this->clientToken,
            13 => $this->dryRun,
            14 => $this->sseSpecification,
            15 => $this->rdsOptions,
            16 => $this->cidrOptions,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->verifiedAccessGroupId,
            $this->endpointType,
            $this->attachmentType,
            $this->domainCertificateArn,
            $this->applicationDomain,
            $this->endpointDomainPrefix,
            $this->securityGroupIds,
            $this->loadBalancerOptions,
            $this->networkInterfaceOptions,
            $this->description,
            $this->policyDocument,
            $this->tagSpecifications,
            $this->clientToken,
            $this->dryRun,
            $this->sseSpecification,
            $this->rdsOptions,
            $this->cidrOptions
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
