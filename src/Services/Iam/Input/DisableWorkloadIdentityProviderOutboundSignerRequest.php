<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Input;

use Aws\Services\Iam\Schemas;
use Aws\Services\Iam\Shape\workloadIdentityOutboundSignerTypeType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class DisableWorkloadIdentityProviderOutboundSignerRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#DisableWorkloadIdentityProviderOutboundSignerRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_WORKLOAD_IDENTITY_PROVIDER_ARN;
    private static Schema $SCHEMA_SIGNER_TYPE;

    public readonly ?workloadIdentityOutboundSignerTypeType $signerType;

    /**
     * @param ?string $workloadIdentityProviderArn The Amazon Resource Name (ARN) of the workload identity provider.
     * @param ?workloadIdentityOutboundSignerTypeType $signerType The credential format to disable. The value must be X509.
     *        IAM rejects JWT, because IAM manages the outbound signers for JWT credentials, and you cannot disable, enable
     * or
     *        delete them.
     */
    public function __construct(
        public readonly ?string $workloadIdentityProviderArn = null,
        workloadIdentityOutboundSignerTypeType|string|null $signerType = null
    ) {
        $this->signerType = $signerType === null || $signerType instanceof workloadIdentityOutboundSignerTypeType ? $signerType : workloadIdentityOutboundSignerTypeType::fromValue($signerType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::disableWorkloadIdentityProviderOutboundSignerRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_WORKLOAD_IDENTITY_PROVIDER_ARN = $m[0];
        self::$SCHEMA_SIGNER_TYPE = $m[1];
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
        if (isset($this->signerType)) {
            $serializer->serializeString(self::$SCHEMA_SIGNER_TYPE, $this->signerType->value, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->workloadIdentityProviderArn,
            1 => $this->signerType,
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
            $this->signerType
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
