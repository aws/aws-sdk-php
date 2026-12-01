<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\InstanceRequirementsRequest;
use Smithy\Client\Pagination\PageSizePaginatedRequestInterface;
use Smithy\Client\Pagination\PaginatedRequestInterface;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class GetInstanceTypesFromInstanceRequirementsRequest implements
    SerializableStructInterface,
    PaginatedRequestInterface,
    PageSizePaginatedRequestInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#GetInstanceTypesFromInstanceRequirementsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ARCHITECTURE_TYPES;
    private static Schema $SCHEMA_VIRTUALIZATION_TYPES;
    private static Schema $SCHEMA_INSTANCE_REQUIREMENTS;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_MAX_RESULTS;
    private static Schema $SCHEMA_NEXT_TOKEN;
    private static Schema $SCHEMA_CONTEXT;

    /**
     * @param list<\Aws\Services\Ec2\Shape\ArchitectureType>|null $architectureTypes
     * @param list<\Aws\Services\Ec2\Shape\VirtualizationType>|null $virtualizationTypes
     * @param ?InstanceRequirementsRequest $instanceRequirements The attributes required for the instance types.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?int $maxResults The maximum number of items to return for this request. To get the next page of items, make
     *        another request with the token returned in the output. For more information, see Pagination.
     * @param ?string $nextToken The token returned from a previous paginated request. Pagination continues from the end of
     *        the items returned by the previous request.
     * @param ?string $context Reserved.
     */
    public function __construct(
        public readonly ?array $architectureTypes = null,
        public readonly ?array $virtualizationTypes = null,
        public readonly ?InstanceRequirementsRequest $instanceRequirements = null,
        public readonly ?bool $dryRun = null,
        public readonly ?int $maxResults = null,
        public readonly ?string $nextToken = null,
        public readonly ?string $context = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getInstanceTypesFromInstanceRequirementsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ARCHITECTURE_TYPES = $m[0];
        self::$SCHEMA_VIRTUALIZATION_TYPES = $m[1];
        self::$SCHEMA_INSTANCE_REQUIREMENTS = $m[2];
        self::$SCHEMA_DRY_RUN = $m[3];
        self::$SCHEMA_MAX_RESULTS = $m[4];
        self::$SCHEMA_NEXT_TOKEN = $m[5];
        self::$SCHEMA_CONTEXT = $m[6];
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
        return $this->nextToken;
    }

    /**
     * Create a copy with a pagination token.
     *
     * @param string|array<array-key, mixed>|null $token Token of type `string|null`.
     */
    public function withPaginationToken(string|array|null $token): self
    {
        self::schema();

        return $this->withMemberValue(self::$SCHEMA_NEXT_TOKEN, $token);
    }

    /**
     * Get the pagination page size.
     */
    public function getPaginationPageSize(): ?int
    {
        return $this->maxResults;
    }

    /**
     * Create a copy with a pagination page size.
     */
    public function withPaginationPageSize(int $pageSize): self
    {
        self::schema();

        return $this->withMemberValue(self::$SCHEMA_MAX_RESULTS, $pageSize);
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
        if (isset($this->architectureTypes)) {
            $serializer->serializeList(self::$SCHEMA_ARCHITECTURE_TYPES, $this->architectureTypes, 0);
        }
        if (isset($this->virtualizationTypes)) {
            $serializer->serializeList(self::$SCHEMA_VIRTUALIZATION_TYPES, $this->virtualizationTypes, 1);
        }
        if (isset($this->instanceRequirements)) {
            $serializer->serializeStruct(self::$SCHEMA_INSTANCE_REQUIREMENTS, $this->instanceRequirements, 2);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 3);
        }
        if (isset($this->maxResults)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_RESULTS, $this->maxResults, 4);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 5);
        }
        if (isset($this->context)) {
            $serializer->serializeString(self::$SCHEMA_CONTEXT, $this->context, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->architectureTypes,
            1 => $this->virtualizationTypes,
            2 => $this->instanceRequirements,
            3 => $this->dryRun,
            4 => $this->maxResults,
            5 => $this->nextToken,
            6 => $this->context,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->architectureTypes,
            $this->virtualizationTypes,
            $this->instanceRequirements,
            $this->dryRun,
            $this->maxResults,
            $this->nextToken,
            $this->context
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
