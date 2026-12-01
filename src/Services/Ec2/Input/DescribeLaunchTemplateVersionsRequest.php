<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Smithy\Client\Pagination\PageSizePaginatedRequestInterface;
use Smithy\Client\Pagination\PaginatedRequestInterface;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class DescribeLaunchTemplateVersionsRequest implements
    SerializableStructInterface,
    PaginatedRequestInterface,
    PageSizePaginatedRequestInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DescribeLaunchTemplateVersionsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_LAUNCH_TEMPLATE_ID;
    private static Schema $SCHEMA_LAUNCH_TEMPLATE_NAME;
    private static Schema $SCHEMA_VERSIONS;
    private static Schema $SCHEMA_MIN_VERSION;
    private static Schema $SCHEMA_MAX_VERSION;
    private static Schema $SCHEMA_NEXT_TOKEN;
    private static Schema $SCHEMA_MAX_RESULTS;
    private static Schema $SCHEMA_FILTERS;
    private static Schema $SCHEMA_RESOLVE_ALIAS;
    private static Schema $SCHEMA_INCLUDE_MANAGED_RESOURCES;

    /**
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $launchTemplateId The ID of the launch template. To describe one or more versions of a specified
     *        launch template, you must specify either the launch template ID or the launch template name, but not both. To
     *        describe all the latest or default launch template versions in your account, you must omit this parameter.
     * @param ?string $launchTemplateName The name of the launch template. To describe one or more versions of a specified
     *        launch template, you must specify either the launch template name or the launch template ID, but not both. To
     *        describe all the latest or default launch template versions in your account, you must omit this parameter.
     * @param list<string>|null $versions
     * @param ?string $minVersion The version number after which to describe launch template versions.
     * @param ?string $maxVersion The version number up to which to describe launch template versions.
     * @param ?string $nextToken The token to request the next page of results.
     * @param ?int $maxResults The maximum number of results to return in a single call. To retrieve the remaining results,
     *        make another call with the returned NextToken value. This value can be between 1 and 200.
     * @param list<\Aws\Services\Ec2\Shape\Filter>|null $filters
     * @param ?bool $resolveAlias If true, and if a Systems Manager parameter is specified for ImageId, the AMI ID is
     *        displayed in the response for imageId. If false, and if a Systems Manager parameter is specified for ImageId,
     * the
     *        parameter is displayed in the response for imageId. For more information, see Use a Systems Manager parameter
     * instead
     *        of an AMI ID in the Amazon EC2 User Guide. Default: false
     * @param ?bool $includeManagedResources Indicates whether to include managed resources in the output. If this parameter
     *        is set to true, the output includes resources that are managed by Amazon Web Services services, even if
     * managed
     *        resource visibility is set to hidden.
     */
    public function __construct(
        public readonly ?bool $dryRun = null,
        public readonly ?string $launchTemplateId = null,
        public readonly ?string $launchTemplateName = null,
        public readonly ?array $versions = null,
        public readonly ?string $minVersion = null,
        public readonly ?string $maxVersion = null,
        public readonly ?string $nextToken = null,
        public readonly ?int $maxResults = null,
        public readonly ?array $filters = null,
        public readonly ?bool $resolveAlias = null,
        public readonly ?bool $includeManagedResources = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::describeLaunchTemplateVersionsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DRY_RUN = $m[0];
        self::$SCHEMA_LAUNCH_TEMPLATE_ID = $m[1];
        self::$SCHEMA_LAUNCH_TEMPLATE_NAME = $m[2];
        self::$SCHEMA_VERSIONS = $m[3];
        self::$SCHEMA_MIN_VERSION = $m[4];
        self::$SCHEMA_MAX_VERSION = $m[5];
        self::$SCHEMA_NEXT_TOKEN = $m[6];
        self::$SCHEMA_MAX_RESULTS = $m[7];
        self::$SCHEMA_FILTERS = $m[8];
        self::$SCHEMA_RESOLVE_ALIAS = $m[9];
        self::$SCHEMA_INCLUDE_MANAGED_RESOURCES = $m[10];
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
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 0);
        }
        if (isset($this->launchTemplateId)) {
            $serializer->serializeString(self::$SCHEMA_LAUNCH_TEMPLATE_ID, $this->launchTemplateId, 1);
        }
        if (isset($this->launchTemplateName)) {
            $serializer->serializeString(self::$SCHEMA_LAUNCH_TEMPLATE_NAME, $this->launchTemplateName, 2);
        }
        if (isset($this->versions)) {
            $serializer->serializeList(self::$SCHEMA_VERSIONS, $this->versions, 3);
        }
        if (isset($this->minVersion)) {
            $serializer->serializeString(self::$SCHEMA_MIN_VERSION, $this->minVersion, 4);
        }
        if (isset($this->maxVersion)) {
            $serializer->serializeString(self::$SCHEMA_MAX_VERSION, $this->maxVersion, 5);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 6);
        }
        if (isset($this->maxResults)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_RESULTS, $this->maxResults, 7);
        }
        if (isset($this->filters)) {
            $serializer->serializeList(self::$SCHEMA_FILTERS, $this->filters, 8);
        }
        if (isset($this->resolveAlias)) {
            $serializer->serializeBoolean(self::$SCHEMA_RESOLVE_ALIAS, $this->resolveAlias, 9);
        }
        if (isset($this->includeManagedResources)) {
            $serializer->serializeBoolean(self::$SCHEMA_INCLUDE_MANAGED_RESOURCES, $this->includeManagedResources, 10);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->dryRun,
            1 => $this->launchTemplateId,
            2 => $this->launchTemplateName,
            3 => $this->versions,
            4 => $this->minVersion,
            5 => $this->maxVersion,
            6 => $this->nextToken,
            7 => $this->maxResults,
            8 => $this->filters,
            9 => $this->resolveAlias,
            10 => $this->includeManagedResources,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->dryRun,
            $this->launchTemplateId,
            $this->launchTemplateName,
            $this->versions,
            $this->minVersion,
            $this->maxVersion,
            $this->nextToken,
            $this->maxResults,
            $this->filters,
            $this->resolveAlias,
            $this->includeManagedResources
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
