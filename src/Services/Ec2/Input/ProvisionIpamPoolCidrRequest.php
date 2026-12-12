<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\IpamCidrAuthorizationContext;
use Aws\Services\Ec2\Shape\VerificationMethod;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ProvisionIpamPoolCidrRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ProvisionIpamPoolCidrRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPAM_POOL_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_CIDR;
    private static Schema $SCHEMA_CIDR_AUTHORIZATION_CONTEXT;
    private static Schema $SCHEMA_NETMASK_LENGTH;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_VERIFICATION_METHOD;
    private static Schema $SCHEMA_IPAM_EXTERNAL_RESOURCE_VERIFICATION_TOKEN_ID;

    public readonly ?VerificationMethod $verificationMethod;

    /**
     * @param ?string $ipamPoolId The ID of the IPAM pool to which you want to assign a CIDR.
     * @param ?bool $dryRun A check for whether you have the required permissions for the action without actually making the
     *        request and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $cidr The CIDR you want to assign to the IPAM pool. Either &quot;NetmaskLength&quot; or
     * &quot;Cidr&quot; is required. This
     *        value will be null if you specify &quot;NetmaskLength&quot; and will be filled in during the provisioning
     * process.
     * @param ?IpamCidrAuthorizationContext $cidrAuthorizationContext A signed document that proves that you are authorized
     *        to bring a specified IP address range to Amazon using BYOIP. This option only applies to IPv4 and IPv6 pools
     * in the
     *        public scope.
     * @param ?int $netmaskLength The netmask length of the CIDR you'd like to provision to a pool. Can be used for
     *        provisioning Amazon-provided IPv6 CIDRs to top-level pools and for provisioning CIDRs to pools with source
     * pools.
     *        Cannot be used to provision BYOIP CIDRs to top-level pools. Either &quot;NetmaskLength&quot; or
     * &quot;Cidr&quot; is required.
     * @param ?string $clientToken A unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see Ensuring idempotency.
     * @param ?VerificationMethod $verificationMethod The method for verifying control of a public IP address range.
     *        Defaults to remarks-x509 if not specified. This option only applies to IPv4 and IPv6 pools in the public
     * scope.
     * @param ?string $ipamExternalResourceVerificationTokenId Verification token ID. This option only applies to IPv4 and
     *        IPv6 pools in the public scope.
     */
    public function __construct(
        public readonly ?string $ipamPoolId = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $cidr = null,
        public readonly ?IpamCidrAuthorizationContext $cidrAuthorizationContext = null,
        public readonly ?int $netmaskLength = null,
        public readonly ?string $clientToken = null,
        VerificationMethod|string|null $verificationMethod = null,
        public readonly ?string $ipamExternalResourceVerificationTokenId = null
    ) {
        $this->verificationMethod = $verificationMethod === null || $verificationMethod instanceof VerificationMethod ? $verificationMethod : VerificationMethod::fromValue($verificationMethod);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::provisionIpamPoolCidrRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPAM_POOL_ID = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_CIDR = $m[2];
        self::$SCHEMA_CIDR_AUTHORIZATION_CONTEXT = $m[3];
        self::$SCHEMA_NETMASK_LENGTH = $m[4];
        self::$SCHEMA_CLIENT_TOKEN = $m[5];
        self::$SCHEMA_VERIFICATION_METHOD = $m[6];
        self::$SCHEMA_IPAM_EXTERNAL_RESOURCE_VERIFICATION_TOKEN_ID = $m[7];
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
        if (isset($this->ipamPoolId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_POOL_ID, $this->ipamPoolId, 0);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->cidr)) {
            $serializer->serializeString(self::$SCHEMA_CIDR, $this->cidr, 2);
        }
        if (isset($this->cidrAuthorizationContext)) {
            $serializer->serializeStruct(self::$SCHEMA_CIDR_AUTHORIZATION_CONTEXT, $this->cidrAuthorizationContext, 3);
        }
        if (isset($this->netmaskLength)) {
            $serializer->serializeInteger(self::$SCHEMA_NETMASK_LENGTH, $this->netmaskLength, 4);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 5);
        }
        if (isset($this->verificationMethod)) {
            $serializer->serializeString(self::$SCHEMA_VERIFICATION_METHOD, $this->verificationMethod->value, 6);
        }
        if (isset($this->ipamExternalResourceVerificationTokenId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_EXTERNAL_RESOURCE_VERIFICATION_TOKEN_ID, $this->ipamExternalResourceVerificationTokenId, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ipamPoolId,
            1 => $this->dryRun,
            2 => $this->cidr,
            3 => $this->cidrAuthorizationContext,
            4 => $this->netmaskLength,
            5 => $this->clientToken,
            6 => $this->verificationMethod,
            7 => $this->ipamExternalResourceVerificationTokenId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ipamPoolId,
            $this->dryRun,
            $this->cidr,
            $this->cidrAuthorizationContext,
            $this->netmaskLength,
            $this->clientToken,
            $this->verificationMethod,
            $this->ipamExternalResourceVerificationTokenId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
