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
 * Contains information about one workload identity template, as the template appears on a ListWorkloadIdentityTemplates
 * page. The summary does not carry the attestation policy or the tags. Both are read through their own operations,
 * GetWorkloadIdentityTemplateAttestationPolicy and ListWorkloadIdentityTemplateTags.
 */
final class WorkloadIdentityTemplateSummary implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#WorkloadIdentityTemplateSummary';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NAME;
    private static Schema $SCHEMA_ARN;
    private static Schema $SCHEMA_WORKLOAD_IDENTITY_PROVIDER_ARN;
    private static Schema $SCHEMA_RESOURCE_SCOPE;
    private static Schema $SCHEMA_PATH_PATTERN;
    private static Schema $SCHEMA_CREATE_DATE;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_PATH_PREFIX;

    public readonly ?WorkloadIdentityResourceScopeType $resourceScope;

    /**
     * @param ?string $name The name of the template, and the leaf of its own resource ARN.
     * @param ?string $arn The template's own Amazon Resource Name (ARN). For more information about ARNs, see Amazon
     *        Resource Names (ARNs) in the Amazon Web Services General Reference.
     * @param ?string $workloadIdentityProviderArn The Amazon Resource Name (ARN) of the provider the template was created
     *        under.
     * @param ?WorkloadIdentityResourceScopeType $resourceScope The scope the template is stored at.
     * @param ?string $pathPattern The pattern that workload identifiers are rendered from.
     * @param ?float $createDate The date and time, in ISO 8601 date-time format, when the template was created.
     * @param ?string $description The description of the template.
     * @param ?string $pathPrefix The namespace the pattern sits under.
     */
    public function __construct(
        public readonly ?string $name = null,
        public readonly ?string $arn = null,
        public readonly ?string $workloadIdentityProviderArn = null,
        WorkloadIdentityResourceScopeType|string|null $resourceScope = null,
        public readonly ?string $pathPattern = null,
        public readonly ?float $createDate = null,
        public readonly ?string $description = null,
        public readonly ?string $pathPrefix = null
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
        $s = Schemas::workloadIdentityTemplateSummary();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NAME = $m[0];
        self::$SCHEMA_ARN = $m[1];
        self::$SCHEMA_WORKLOAD_IDENTITY_PROVIDER_ARN = $m[2];
        self::$SCHEMA_RESOURCE_SCOPE = $m[3];
        self::$SCHEMA_PATH_PATTERN = $m[4];
        self::$SCHEMA_CREATE_DATE = $m[5];
        self::$SCHEMA_DESCRIPTION = $m[6];
        self::$SCHEMA_PATH_PREFIX = $m[7];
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
        if (isset($this->name)) {
            $serializer->serializeString(self::$SCHEMA_NAME, $this->name, 0);
        }
        if (isset($this->arn)) {
            $serializer->serializeString(self::$SCHEMA_ARN, $this->arn, 1);
        }
        if (isset($this->workloadIdentityProviderArn)) {
            $serializer->serializeString(self::$SCHEMA_WORKLOAD_IDENTITY_PROVIDER_ARN, $this->workloadIdentityProviderArn, 2);
        }
        if (isset($this->resourceScope)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_SCOPE, $this->resourceScope->value, 3);
        }
        if (isset($this->pathPattern)) {
            $serializer->serializeString(self::$SCHEMA_PATH_PATTERN, $this->pathPattern, 4);
        }
        if (isset($this->createDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATE_DATE, $this->createDate, 5);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 6);
        }
        if (isset($this->pathPrefix)) {
            $serializer->serializeString(self::$SCHEMA_PATH_PREFIX, $this->pathPrefix, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->name,
            1 => $this->arn,
            2 => $this->workloadIdentityProviderArn,
            3 => $this->resourceScope,
            4 => $this->pathPattern,
            5 => $this->createDate,
            6 => $this->description,
            7 => $this->pathPrefix,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->name,
            $this->arn,
            $this->workloadIdentityProviderArn,
            $this->resourceScope,
            $this->pathPattern,
            $this->createDate,
            $this->description,
            $this->pathPrefix
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
