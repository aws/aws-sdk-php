<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Input;

use Aws\Services\Iam\Schemas;
use Aws\Services\Iam\Shape\WorkloadIdentityOutboundSignerConfiguration;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateWorkloadIdentityProviderOutboundSignerRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#CreateWorkloadIdentityProviderOutboundSignerRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_WORKLOAD_IDENTITY_PROVIDER_ARN;
    private static Schema $SCHEMA_OUTBOUND_SIGNER;
    private static Schema $SCHEMA_SIGNING_DELAY_IN_HOURS;

    /**
     * @param ?string $workloadIdentityProviderArn The Amazon Resource Name (ARN) of the workload identity provider.
     * @param ?WorkloadIdentityOutboundSignerConfiguration $outboundSigner The certificate authority to attach. Specify the
     *        X509 member.
     * @param ?int $signingDelayInHours The number of hours before the new signer starts signing. During that time IAM
     *        publishes the signer's trust material, so verifiers can obtain it before the signer starts signing. Default:
     * 1.
     */
    public function __construct(
        public readonly ?string $workloadIdentityProviderArn = null,
        public readonly ?WorkloadIdentityOutboundSignerConfiguration $outboundSigner = null,
        public readonly ?int $signingDelayInHours = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createWorkloadIdentityProviderOutboundSignerRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_WORKLOAD_IDENTITY_PROVIDER_ARN = $m[0];
        self::$SCHEMA_OUTBOUND_SIGNER = $m[1];
        self::$SCHEMA_SIGNING_DELAY_IN_HOURS = $m[2];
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
        if (isset($this->workloadIdentityProviderArn)) {
            $serializer->serializeString(self::$SCHEMA_WORKLOAD_IDENTITY_PROVIDER_ARN, $this->workloadIdentityProviderArn, 0);
        }
        if (isset($this->outboundSigner)) {
            $serializer->serializeUnion(self::$SCHEMA_OUTBOUND_SIGNER, $this->outboundSigner, 1);
        }
        if (isset($this->signingDelayInHours)) {
            $serializer->serializeInteger(self::$SCHEMA_SIGNING_DELAY_IN_HOURS, $this->signingDelayInHours, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->workloadIdentityProviderArn,
            1 => $this->outboundSigner,
            2 => $this->signingDelayInHours,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->workloadIdentityProviderArn,
            $this->outboundSigner,
            $this->signingDelayInHours
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
