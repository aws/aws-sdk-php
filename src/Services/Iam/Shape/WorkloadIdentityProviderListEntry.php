<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Shape;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Contains information about one workload identity provider. This data type is used as a response element in the
 * ListWorkloadIdentityProviders operation. The entry is trimmed for enumeration, so a principal that is granted the
 * list operation does not thereby read every provider's full configuration. To read a provider whole, call
 * GetWorkloadIdentityProvider.
 */
final class WorkloadIdentityProviderListEntry implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#WorkloadIdentityProviderListEntry';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ARN;
    private static Schema $SCHEMA_PROVIDER_NAME;
    private static Schema $SCHEMA_PROVIDER_ID;
    private static Schema $SCHEMA_RESOURCE_SCOPE;
    private static Schema $SCHEMA_SCHEME;
    private static Schema $SCHEMA_CREATE_DATE;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_WORKLOAD_IDENTITY_DOMAIN;

    public readonly ?workloadIdentityProviderScopeType $resourceScope;
    public readonly ?workloadIdentityProviderSchemeType $scheme;

    /**
     * @param ?string $arn The Amazon Resource Name (ARN) specifying the provider. For more information about ARNs, see
     *        Amazon Resource Names (ARNs) in the Amazon Web Services General Reference.
     * @param ?string $providerName The friendly name that identifies the provider.
     * @param ?string $providerId The unique identifier of the provider, which does not change for the life of the provider.
     *        IAM prefixes it with AWPA for an account-scoped provider and AWPO for an organization-scoped provider.
     * @param ?workloadIdentityProviderScopeType $resourceScope The scope the provider was created at.
     * @param ?workloadIdentityProviderSchemeType $scheme The naming scheme of the identifiers minted under the provider.
     *        SPIFFE roots every identifier at the provider's domain, and NONE renders the path alone.
     * @param ?float $createDate The date and time, in ISO 8601 date-time format, when the provider was created.
     * @param ?string $description The description of the provider. Present only when the provider carries one.
     * @param ?string $workloadIdentityDomain The rendered naming root of the provider. Present only when a domain is
     *        claimed.
     */
    public function __construct(
        public readonly ?string $arn = null,
        public readonly ?string $providerName = null,
        public readonly ?string $providerId = null,
        workloadIdentityProviderScopeType|string|null $resourceScope = null,
        workloadIdentityProviderSchemeType|string|null $scheme = null,
        public readonly ?float $createDate = null,
        public readonly ?string $description = null,
        public readonly ?string $workloadIdentityDomain = null
    ) {
        $this->resourceScope = $resourceScope === null || $resourceScope instanceof workloadIdentityProviderScopeType ? $resourceScope : workloadIdentityProviderScopeType::fromValue($resourceScope);
        $this->scheme = $scheme === null || $scheme instanceof workloadIdentityProviderSchemeType ? $scheme : workloadIdentityProviderSchemeType::fromValue($scheme);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::workloadIdentityProviderListEntry();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ARN = $m[0];
        self::$SCHEMA_PROVIDER_NAME = $m[1];
        self::$SCHEMA_PROVIDER_ID = $m[2];
        self::$SCHEMA_RESOURCE_SCOPE = $m[3];
        self::$SCHEMA_SCHEME = $m[4];
        self::$SCHEMA_CREATE_DATE = $m[5];
        self::$SCHEMA_DESCRIPTION = $m[6];
        self::$SCHEMA_WORKLOAD_IDENTITY_DOMAIN = $m[7];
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
        if (isset($this->arn)) {
            $serializer->serializeString(self::$SCHEMA_ARN, $this->arn, 0);
        }
        if (isset($this->providerName)) {
            $serializer->serializeString(self::$SCHEMA_PROVIDER_NAME, $this->providerName, 1);
        }
        if (isset($this->providerId)) {
            $serializer->serializeString(self::$SCHEMA_PROVIDER_ID, $this->providerId, 2);
        }
        if (isset($this->resourceScope)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_SCOPE, $this->resourceScope->value, 3);
        }
        if (isset($this->scheme)) {
            $serializer->serializeString(self::$SCHEMA_SCHEME, $this->scheme->value, 4);
        }
        if (isset($this->createDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATE_DATE, $this->createDate, 5);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 6);
        }
        if (isset($this->workloadIdentityDomain)) {
            $serializer->serializeString(self::$SCHEMA_WORKLOAD_IDENTITY_DOMAIN, $this->workloadIdentityDomain, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->arn,
            1 => $this->providerName,
            2 => $this->providerId,
            3 => $this->resourceScope,
            4 => $this->scheme,
            5 => $this->createDate,
            6 => $this->description,
            7 => $this->workloadIdentityDomain,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->arn,
            $this->providerName,
            $this->providerId,
            $this->resourceScope,
            $this->scheme,
            $this->createDate,
            $this->description,
            $this->workloadIdentityDomain
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
