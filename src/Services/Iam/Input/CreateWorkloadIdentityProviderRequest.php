<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Input;

use Aws\Services\Iam\Schemas;
use Aws\Services\Iam\Shape\workloadIdentityProviderSchemeType;
use Aws\Services\Iam\Shape\workloadIdentityProviderScopeType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateWorkloadIdentityProviderRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#CreateWorkloadIdentityProviderRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PROVIDER_NAME;
    private static Schema $SCHEMA_SCHEME;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_WORKLOAD_IDENTITY_DOMAIN;
    private static Schema $SCHEMA_RESOURCE_SCOPE;
    private static Schema $SCHEMA_TAGS;

    public readonly ?workloadIdentityProviderSchemeType $scheme;
    public readonly ?workloadIdentityProviderScopeType $resourceScope;

    /**
     * @param ?string $providerName The friendly name of the provider to create. The name must be unique within the
     *        collection the provider is created in, and it becomes the resource name segment of the provider's ARN.
     * @param ?workloadIdentityProviderSchemeType $scheme The naming scheme of the identifiers minted under the provider.
     *        SPIFFE – Renders the identifier in the form defined by SPIFFE (Secure Production Identity Framework For
     * Everyone),
     *        an open standard for workload identity, rooted at the provider's WorkloadIdentityDomain. NONE – Renders the
     * path
     *        alone, with neither the spiffe:// prefix nor the domain.
     * @param ?string $description A description of the provider. If you omit it, the provider carries no description and
     *        responses omit the Description element.
     * @param ?string $workloadIdentityDomain The domain that roots the identifiers minted under the provider. Use lowercase
     *        characters only. This parameter is required when Scheme is SPIFFE, because the domain is the naming root
     * rendered
     *        into every identifier. Do not include it when Scheme is NONE.
     * @param ?workloadIdentityProviderScopeType $resourceScope The scope the provider is created at, which is fixed at
     *        creation. ACCOUNT creates the provider in your account and ORGANIZATION creates it in your organization. If
     * you do
     *        not include this parameter, it defaults to ACCOUNT.
     * @param list<\Aws\Services\Iam\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $providerName = null,
        workloadIdentityProviderSchemeType|string|null $scheme = null,
        public readonly ?string $description = null,
        public readonly ?string $workloadIdentityDomain = null,
        workloadIdentityProviderScopeType|string|null $resourceScope = null,
        public readonly ?array $tags = null
    ) {
        $this->scheme = $scheme === null || $scheme instanceof workloadIdentityProviderSchemeType ? $scheme : workloadIdentityProviderSchemeType::fromValue($scheme);
        $this->resourceScope = $resourceScope === null || $resourceScope instanceof workloadIdentityProviderScopeType ? $resourceScope : workloadIdentityProviderScopeType::fromValue($resourceScope);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createWorkloadIdentityProviderRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PROVIDER_NAME = $m[0];
        self::$SCHEMA_SCHEME = $m[1];
        self::$SCHEMA_DESCRIPTION = $m[2];
        self::$SCHEMA_WORKLOAD_IDENTITY_DOMAIN = $m[3];
        self::$SCHEMA_RESOURCE_SCOPE = $m[4];
        self::$SCHEMA_TAGS = $m[5];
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
        if (isset($this->providerName)) {
            $serializer->serializeString(self::$SCHEMA_PROVIDER_NAME, $this->providerName, 0);
        }
        if (isset($this->scheme)) {
            $serializer->serializeString(self::$SCHEMA_SCHEME, $this->scheme->value, 1);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 2);
        }
        if (isset($this->workloadIdentityDomain)) {
            $serializer->serializeString(self::$SCHEMA_WORKLOAD_IDENTITY_DOMAIN, $this->workloadIdentityDomain, 3);
        }
        if (isset($this->resourceScope)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_SCOPE, $this->resourceScope->value, 4);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->providerName,
            1 => $this->scheme,
            2 => $this->description,
            3 => $this->workloadIdentityDomain,
            4 => $this->resourceScope,
            5 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->providerName,
            $this->scheme,
            $this->description,
            $this->workloadIdentityDomain,
            $this->resourceScope,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
