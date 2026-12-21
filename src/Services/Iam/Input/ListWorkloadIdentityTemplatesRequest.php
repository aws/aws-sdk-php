<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Input;

use Aws\Services\Iam\Schemas;
use Aws\Services\Iam\Shape\WorkloadIdentityResourceScopeType;
use Smithy\Client\Pagination\PageSizePaginatedRequestInterface;
use Smithy\Client\Pagination\PaginatedRequestInterface;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ListWorkloadIdentityTemplatesRequest implements
    SerializableStructInterface,
    PaginatedRequestInterface,
    PageSizePaginatedRequestInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#ListWorkloadIdentityTemplatesRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_WORKLOAD_IDENTITY_PROVIDER_ARN;
    private static Schema $SCHEMA_RESOURCE_SCOPE;
    private static Schema $SCHEMA_MARKER;
    private static Schema $SCHEMA_MAX_ITEMS;
    private static Schema $SCHEMA_FILTER;

    public readonly ?WorkloadIdentityResourceScopeType $resourceScope;

    /**
     * @param ?string $workloadIdentityProviderArn The Amazon Resource Name (ARN) of the workload identity provider whose
     *        templates are listed.
     * @param ?WorkloadIdentityResourceScopeType $resourceScope The scope to list templates at.
     * @param ?string $marker Use this parameter only when paginating results and only after you receive a response
     *        indicating that the results are truncated. Set it to the value of the Marker element in the response that you
     *        received to indicate where the next call should start.
     * @param ?int $maxItems Use this only when paginating results to indicate the maximum number of items you want in the
     *        response. If additional items exist beyond the maximum you specify, the IsTruncated response element is true.
     * Note
     *        that IAM might return fewer results, even when there are more results available. In that case, the IsTruncated
     *        response element returns true, and Marker contains a value to include in the subsequent call that tells the
     * service
     *        where to continue from.
     * @param ?string $filter A filter expression that narrows the page to templates whose attestation policy admits a given
     *        service principal. The only supported attribute is service_principal and the only supported filter type is =,
     * so an
     *        expression reads service_principal = "eks.amazonaws.com". The value is the service principal as it is written
     * in a
     *        policy, for example eks.amazonaws.com. Whitespace around = is optional. If you omit the filter, the list is
     * not
     *        filtered. A filter that is present but blank is rejected. A value that IAM does not recognize as a service
     * principal
     *        returns InvalidInputException rather than an empty page.
     */
    public function __construct(
        public readonly ?string $workloadIdentityProviderArn = null,
        WorkloadIdentityResourceScopeType|string|null $resourceScope = null,
        public readonly ?string $marker = null,
        public readonly ?int $maxItems = null,
        public readonly ?string $filter = null
    ) {
        $this->resourceScope = $resourceScope === null || $resourceScope instanceof WorkloadIdentityResourceScopeType ? $resourceScope : WorkloadIdentityResourceScopeType::fromValue($resourceScope);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::listWorkloadIdentityTemplatesRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_WORKLOAD_IDENTITY_PROVIDER_ARN = $m[0];
        self::$SCHEMA_RESOURCE_SCOPE = $m[1];
        self::$SCHEMA_MARKER = $m[2];
        self::$SCHEMA_MAX_ITEMS = $m[3];
        self::$SCHEMA_FILTER = $m[4];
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
     * Get the pagination token.
     */
    public function getPaginationToken(): ?string
    {
        return $this->marker;
    }

    /**
     * Create a copy with a pagination token.
     *
     * @param string|array<array-key, mixed>|null $token Token of type `string|null`.
     */
    public function withPaginationToken(string|array|null $token): self
    {
        self::schema();

        return $this->withMemberValue(self::$SCHEMA_MARKER, $token);
    }

    /**
     * Get the pagination page size.
     */
    public function getPaginationPageSize(): ?int
    {
        return $this->maxItems;
    }

    /**
     * Create a copy with a pagination page size.
     */
    public function withPaginationPageSize(int $pageSize): self
    {
        self::schema();

        return $this->withMemberValue(self::$SCHEMA_MAX_ITEMS, $pageSize);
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
        if (isset($this->resourceScope)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_SCOPE, $this->resourceScope->value, 1);
        }
        if (isset($this->marker)) {
            $serializer->serializeString(self::$SCHEMA_MARKER, $this->marker, 2);
        }
        if (isset($this->maxItems)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_ITEMS, $this->maxItems, 3);
        }
        if (isset($this->filter)) {
            $serializer->serializeString(self::$SCHEMA_FILTER, $this->filter, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->workloadIdentityProviderArn,
            1 => $this->resourceScope,
            2 => $this->marker,
            3 => $this->maxItems,
            4 => $this->filter,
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
            $this->resourceScope,
            $this->marker,
            $this->maxItems,
            $this->filter
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
