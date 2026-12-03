<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Input;

use Aws\Services\Iam\Schemas;
use Aws\Services\Iam\Shape\EntityType;
use Aws\Services\Iam\Shape\PolicyUsageType;
use Smithy\Client\Pagination\PageSizePaginatedRequestInterface;
use Smithy\Client\Pagination\PaginatedRequestInterface;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ListEntitiesForPolicyRequest implements
    SerializableStructInterface,
    PaginatedRequestInterface,
    PageSizePaginatedRequestInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#ListEntitiesForPolicyRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_POLICY_ARN;
    private static Schema $SCHEMA_ENTITY_FILTER;
    private static Schema $SCHEMA_PATH_PREFIX;
    private static Schema $SCHEMA_POLICY_USAGE_FILTER;
    private static Schema $SCHEMA_MARKER;
    private static Schema $SCHEMA_MAX_ITEMS;

    public readonly ?EntityType $entityFilter;
    public readonly ?PolicyUsageType $policyUsageFilter;

    /**
     * @param ?string $policyArn The Amazon Resource Name (ARN) of the IAM policy for which you want the versions. For more
     *        information about ARNs, see Amazon Resource Names (ARNs) in the Amazon Web Services General Reference.
     * @param ?EntityType $entityFilter The entity type to use for filtering the results. For example, when EntityFilter is
     *        Role, only the roles that are attached to the specified policy are returned. This parameter is optional. If it
     * is not
     *        included, all attached entities (users, groups, and roles) are returned. The argument for this parameter must
     * be one
     *        of the valid values listed below.
     * @param ?string $pathPrefix The path prefix for filtering the results. This parameter is optional. If it is not
     *        included, it defaults to a slash (/), listing all entities. This parameter allows (through its regex pattern)
     * a
     *        string of characters consisting of either a forward slash (/) by itself or a string that must begin and end
     * with
     *        forward slashes. In addition, it can contain any ASCII character from the ! (\u0021) through the DEL character
     *        (\u007F), including most punctuation characters, digits, and upper and lowercased letters.
     * @param ?PolicyUsageType $policyUsageFilter The policy usage method to use for filtering the results. To list only
     *        permissions policies, set PolicyUsageFilter to PermissionsPolicy. To list only the policies used to set
     * permissions
     *        boundaries, set the value to PermissionsBoundary. This parameter is optional. If it is not included, all
     * policies are
     *        returned.
     * @param ?string $marker Use this parameter only when paginating results and only after you receive a response
     *        indicating that the results are truncated. Set it to the value of the Marker element in the response that you
     *        received to indicate where the next call should start.
     * @param ?int $maxItems Use this only when paginating results to indicate the maximum number of items you want in the
     *        response. If additional items exist beyond the maximum you specify, the IsTruncated response element is true.
     * If you
     *        do not include this parameter, the number of items defaults to 100. Note that IAM might return fewer results,
     * even
     *        when there are more results available. In that case, the IsTruncated response element returns true, and Marker
     *        contains a value to include in the subsequent call that tells the service where to continue from.
     */
    public function __construct(
        public readonly ?string $policyArn = null,
        EntityType|string|null $entityFilter = null,
        public readonly ?string $pathPrefix = null,
        PolicyUsageType|string|null $policyUsageFilter = null,
        public readonly ?string $marker = null,
        public readonly ?int $maxItems = null
    ) {
        $this->entityFilter = $entityFilter === null || $entityFilter instanceof EntityType ? $entityFilter : EntityType::fromValue($entityFilter);
        $this->policyUsageFilter = $policyUsageFilter === null || $policyUsageFilter instanceof PolicyUsageType ? $policyUsageFilter : PolicyUsageType::fromValue($policyUsageFilter);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::listEntitiesForPolicyRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_POLICY_ARN = $m[0];
        self::$SCHEMA_ENTITY_FILTER = $m[1];
        self::$SCHEMA_PATH_PREFIX = $m[2];
        self::$SCHEMA_POLICY_USAGE_FILTER = $m[3];
        self::$SCHEMA_MARKER = $m[4];
        self::$SCHEMA_MAX_ITEMS = $m[5];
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
        if (isset($this->policyArn)) {
            $serializer->serializeString(self::$SCHEMA_POLICY_ARN, $this->policyArn, 0);
        }
        if (isset($this->entityFilter)) {
            $serializer->serializeString(self::$SCHEMA_ENTITY_FILTER, $this->entityFilter->value, 1);
        }
        if (isset($this->pathPrefix)) {
            $serializer->serializeString(self::$SCHEMA_PATH_PREFIX, $this->pathPrefix, 2);
        }
        if (isset($this->policyUsageFilter)) {
            $serializer->serializeString(self::$SCHEMA_POLICY_USAGE_FILTER, $this->policyUsageFilter->value, 3);
        }
        if (isset($this->marker)) {
            $serializer->serializeString(self::$SCHEMA_MARKER, $this->marker, 4);
        }
        if (isset($this->maxItems)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_ITEMS, $this->maxItems, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->policyArn,
            1 => $this->entityFilter,
            2 => $this->pathPrefix,
            3 => $this->policyUsageFilter,
            4 => $this->marker,
            5 => $this->maxItems,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->policyArn,
            $this->entityFilter,
            $this->pathPrefix,
            $this->policyUsageFilter,
            $this->marker,
            $this->maxItems
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
