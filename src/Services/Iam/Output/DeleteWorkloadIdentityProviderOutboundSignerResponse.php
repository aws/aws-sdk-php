<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Output;

use Aws\Services\Iam\Schemas;
use Aws\Services\Iam\Shape\WorkloadIdentityOutboundSignerConfiguration;
use Aws\Services\Iam\Shape\workloadIdentityOutboundSignerDeletionStatusType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * Contains the response to a successful DeleteWorkloadIdentityProviderOutboundSigner request.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class DeleteWorkloadIdentityProviderOutboundSignerResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#DeleteWorkloadIdentityProviderOutboundSignerResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_WORKLOAD_IDENTITY_PROVIDER_ARN;
    private static Schema $SCHEMA_OUTBOUND_SIGNER;
    private static Schema $SCHEMA_STATUS;

    public readonly ?workloadIdentityOutboundSignerDeletionStatusType $status;

    /**
     * @param ?string $workloadIdentityProviderArn The provider's Amazon Resource Name (ARN), exactly as specified in the
     *        request.
     * @param ?WorkloadIdentityOutboundSignerConfiguration $outboundSigner The certificate authority whose signer was
     *        removed, exactly as specified in the request.
     * @param ?workloadIdentityOutboundSignerDeletionStatusType $status The status of the deletion. The value is SUCCEEDED.
     */
    public function __construct(
        public readonly ?string $workloadIdentityProviderArn = null,
        public readonly ?WorkloadIdentityOutboundSignerConfiguration $outboundSigner = null,
        workloadIdentityOutboundSignerDeletionStatusType|string|null $status = null
    ) {
        $this->status = $status === null || $status instanceof workloadIdentityOutboundSignerDeletionStatusType ? $status : workloadIdentityOutboundSignerDeletionStatusType::fromValue($status);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::deleteWorkloadIdentityProviderOutboundSignerResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_WORKLOAD_IDENTITY_PROVIDER_ARN = $m[0];
        self::$SCHEMA_OUTBOUND_SIGNER = $m[1];
        self::$SCHEMA_STATUS = $m[2];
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
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 2);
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
            2 => $this->status,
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
            $this->status
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
