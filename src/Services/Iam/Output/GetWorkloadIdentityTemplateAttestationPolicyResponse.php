<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Output;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * Contains the response to a successful GetWorkloadIdentityTemplateAttestationPolicy request.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class GetWorkloadIdentityTemplateAttestationPolicyResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#GetWorkloadIdentityTemplateAttestationPolicyResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_WORKLOAD_IDENTITY_TEMPLATE_ARN;
    private static Schema $SCHEMA_ATTESTATION_POLICY;

    /**
     * @param ?string $workloadIdentityTemplateArn The Amazon Resource Name (ARN) of the template, echoed from the request.
     * @param ?string $attestationPolicy The template's attestation policy. A success always carries a policy.
     */
    public function __construct(
        public readonly ?string $workloadIdentityTemplateArn = null,
        public readonly ?string $attestationPolicy = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getWorkloadIdentityTemplateAttestationPolicyResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_WORKLOAD_IDENTITY_TEMPLATE_ARN = $m[0];
        self::$SCHEMA_ATTESTATION_POLICY = $m[1];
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
        if (isset($this->workloadIdentityTemplateArn)) {
            $serializer->serializeString(self::$SCHEMA_WORKLOAD_IDENTITY_TEMPLATE_ARN, $this->workloadIdentityTemplateArn, 0);
        }
        if (isset($this->attestationPolicy)) {
            $serializer->serializeString(self::$SCHEMA_ATTESTATION_POLICY, $this->attestationPolicy, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->workloadIdentityTemplateArn,
            1 => $this->attestationPolicy,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->workloadIdentityTemplateArn,
            $this->attestationPolicy
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
