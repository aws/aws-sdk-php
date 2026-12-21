<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Output;

use Aws\Services\Iam\Schemas;
use Aws\Services\Iam\Shape\WorkloadIdentityOutboundSigners;
use Aws\Services\Iam\Shape\workloadIdentityProviderSchemeType;
use Aws\Services\Iam\Shape\workloadIdentityProviderScopeType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * Contains the response to a successful CreateWorkloadIdentityProvider request.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class CreateWorkloadIdentityProviderResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#CreateWorkloadIdentityProviderResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ARN;
    private static Schema $SCHEMA_RESOURCE_SCOPE;
    private static Schema $SCHEMA_PROVIDER_NAME;
    private static Schema $SCHEMA_PROVIDER_ID;
    private static Schema $SCHEMA_SCHEME;
    private static Schema $SCHEMA_CREATE_DATE;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_WORKLOAD_IDENTITY_DOMAIN;
    private static Schema $SCHEMA_OUTBOUND_SIGNERS;
    private static Schema $SCHEMA_TAGS;

    public readonly ?workloadIdentityProviderScopeType $resourceScope;
    public readonly ?workloadIdentityProviderSchemeType $scheme;

    /**
     * @param ?string $arn The Amazon Resource Name (ARN) specifying the provider, for example
     *        arn:aws:iam::111122223333:workload-identity-provider/PaymentsProd. For more information about ARNs, see Amazon
     *        Resource Names (ARNs) in the Amazon Web Services General Reference.
     * @param ?workloadIdentityProviderScopeType $resourceScope The resolved scope of the provider, so ACCOUNT is reported
     *        when the request omitted it.
     * @param ?string $providerName The friendly name of the provider, as supplied on the request.
     * @param ?string $providerId The unique identifier of the provider, which does not change for the life of the provider.
     *        IAM prefixes it with AWPA for an account-scoped provider and AWPO for an organization-scoped provider.
     * @param ?workloadIdentityProviderSchemeType $scheme The naming scheme of the provider. SPIFFE roots every identifier
     *        at the provider's domain, and NONE renders the path alone.
     * @param ?float $createDate The date and time, in ISO 8601 date-time format, when the provider was created.
     * @param ?string $description The description of the provider. Present only when the provider carries one.
     * @param ?string $workloadIdentityDomain The domain that roots the identifiers minted under the provider. Present only
     *        when a domain is claimed.
     * @param ?WorkloadIdentityOutboundSigners $outboundSigners The provider's outbound signing material. On a create this
     *        carries the JWT signers only, one for each supported signing algorithm, plus the publishing endpoints. The
     * X509 list
     *        is empty, because you attach a certificate authority after the provider exists. Present only when the provider
     * holds
     *        signing material.
     * @param list<\Aws\Services\Iam\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $arn = null,
        workloadIdentityProviderScopeType|string|null $resourceScope = null,
        public readonly ?string $providerName = null,
        public readonly ?string $providerId = null,
        workloadIdentityProviderSchemeType|string|null $scheme = null,
        public readonly ?float $createDate = null,
        public readonly ?string $description = null,
        public readonly ?string $workloadIdentityDomain = null,
        public readonly ?WorkloadIdentityOutboundSigners $outboundSigners = null,
        public readonly ?array $tags = null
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
        $s = Schemas::createWorkloadIdentityProviderResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ARN = $m[0];
        self::$SCHEMA_RESOURCE_SCOPE = $m[1];
        self::$SCHEMA_PROVIDER_NAME = $m[2];
        self::$SCHEMA_PROVIDER_ID = $m[3];
        self::$SCHEMA_SCHEME = $m[4];
        self::$SCHEMA_CREATE_DATE = $m[5];
        self::$SCHEMA_DESCRIPTION = $m[6];
        self::$SCHEMA_WORKLOAD_IDENTITY_DOMAIN = $m[7];
        self::$SCHEMA_OUTBOUND_SIGNERS = $m[8];
        self::$SCHEMA_TAGS = $m[9];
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
        if (isset($this->resourceScope)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_SCOPE, $this->resourceScope->value, 1);
        }
        if (isset($this->providerName)) {
            $serializer->serializeString(self::$SCHEMA_PROVIDER_NAME, $this->providerName, 2);
        }
        if (isset($this->providerId)) {
            $serializer->serializeString(self::$SCHEMA_PROVIDER_ID, $this->providerId, 3);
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
        if (isset($this->outboundSigners)) {
            $serializer->serializeStruct(self::$SCHEMA_OUTBOUND_SIGNERS, $this->outboundSigners, 8);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 9);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->arn,
            1 => $this->resourceScope,
            2 => $this->providerName,
            3 => $this->providerId,
            4 => $this->scheme,
            5 => $this->createDate,
            6 => $this->description,
            7 => $this->workloadIdentityDomain,
            8 => $this->outboundSigners,
            9 => $this->tags,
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
            $this->resourceScope,
            $this->providerName,
            $this->providerId,
            $this->scheme,
            $this->createDate,
            $this->description,
            $this->workloadIdentityDomain,
            $this->outboundSigners,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
