<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Input;

use Aws\Services\Iam\Schemas;
use Aws\Services\Iam\Shape\WorkloadIdentityResourceScopeType;
use Aws\Services\Iam\Shape\WorkloadIdentityTemplateDefinitionType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateWorkloadIdentityTemplateRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#CreateWorkloadIdentityTemplateRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NAME;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_RESOURCE_SCOPE;
    private static Schema $SCHEMA_WORKLOAD_IDENTITY_PROVIDER_ARN;
    private static Schema $SCHEMA_PATH_PREFIX;
    private static Schema $SCHEMA_PATH_PATTERN;
    private static Schema $SCHEMA_ATTESTATION_POLICY;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_TEMPLATE_DEFINITION;

    public readonly ?WorkloadIdentityResourceScopeType $resourceScope;

    /**
     * @param ?string $name The name of the template. It is the leaf of the template's own resource ARN and it does not
     *        appear in any rendered identifier. Required in direct authoring mode, and forbidden in template definition
     * mode.
     * @param ?string $description A description of the template. If you omit it, the template carries no description and
     *        responses omit the Description element. Forbidden in template definition mode.
     * @param ?WorkloadIdentityResourceScopeType $resourceScope The scope the template is created at. An ORGANIZATION-scoped
     *        template belongs to your organization. If you do not include this parameter, it defaults to ACCOUNT. An
     *        ORGANIZATION-scoped template must reference an organization-scoped provider. An ACCOUNT-scoped template can
     * reference
     *        an account-scoped provider in your account or an organization-scoped provider in your organization. Forbidden
     * in
     *        template definition mode.
     * @param ?string $workloadIdentityProviderArn The Amazon Resource Name (ARN) of the workload identity provider to
     *        create the template under. Required in direct authoring mode, and forbidden in template definition mode, where
     * the
     *        service renders it from the definition.
     * @param ?string $pathPrefix The namespace between the provider's naming root and the rendered pattern. Segments only,
     *        with no leading slash, no trailing slash and no empty segment. Forbidden in template definition mode.
     * @param ?string $pathPattern The pattern that workload identifiers are rendered from. For the pattern grammar, and for
     *        the checks the regular expression cannot express, see WorkloadIdentityTemplatePathPatternType. Required in
     * direct
     *        authoring mode, and forbidden in template definition mode, where the service renders it from the definition.
     * @param ?string $attestationPolicy The attestation policy that decides which workloads can be attested through the
     *        template. A policy supplied here is equivalent to one supplied later by
     * PutWorkloadIdentityTemplateAttestationPolicy.
     *        Forbidden in template definition mode, where the service renders the policy from the definition.
     * @param list<\Aws\Services\Iam\Shape\Tag>|null $tags
     * @param ?WorkloadIdentityTemplateDefinitionType $templateDefinition The service-owned definition to render the
     *        template from, carrying only the values that definition leaves open. For the values a definition leaves open
     * and the
     *        name of each, see WorkloadIdentityTemplateDefinitionType. Supplying this parameter selects template definition
     * mode.
     *        It is forbidden in direct authoring mode.
     */
    public function __construct(
        public readonly ?string $name = null,
        public readonly ?string $description = null,
        WorkloadIdentityResourceScopeType|string|null $resourceScope = null,
        public readonly ?string $workloadIdentityProviderArn = null,
        public readonly ?string $pathPrefix = null,
        public readonly ?string $pathPattern = null,
        public readonly ?string $attestationPolicy = null,
        public readonly ?array $tags = null,
        public readonly ?WorkloadIdentityTemplateDefinitionType $templateDefinition = null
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
        $s = Schemas::createWorkloadIdentityTemplateRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NAME = $m[0];
        self::$SCHEMA_DESCRIPTION = $m[1];
        self::$SCHEMA_RESOURCE_SCOPE = $m[2];
        self::$SCHEMA_WORKLOAD_IDENTITY_PROVIDER_ARN = $m[3];
        self::$SCHEMA_PATH_PREFIX = $m[4];
        self::$SCHEMA_PATH_PATTERN = $m[5];
        self::$SCHEMA_ATTESTATION_POLICY = $m[6];
        self::$SCHEMA_TAGS = $m[7];
        self::$SCHEMA_TEMPLATE_DEFINITION = $m[8];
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
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 1);
        }
        if (isset($this->resourceScope)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_SCOPE, $this->resourceScope->value, 2);
        }
        if (isset($this->workloadIdentityProviderArn)) {
            $serializer->serializeString(self::$SCHEMA_WORKLOAD_IDENTITY_PROVIDER_ARN, $this->workloadIdentityProviderArn, 3);
        }
        if (isset($this->pathPrefix)) {
            $serializer->serializeString(self::$SCHEMA_PATH_PREFIX, $this->pathPrefix, 4);
        }
        if (isset($this->pathPattern)) {
            $serializer->serializeString(self::$SCHEMA_PATH_PATTERN, $this->pathPattern, 5);
        }
        if (isset($this->attestationPolicy)) {
            $serializer->serializeString(self::$SCHEMA_ATTESTATION_POLICY, $this->attestationPolicy, 6);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 7);
        }
        if (isset($this->templateDefinition)) {
            $serializer->serializeStruct(self::$SCHEMA_TEMPLATE_DEFINITION, $this->templateDefinition, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->name,
            1 => $this->description,
            2 => $this->resourceScope,
            3 => $this->workloadIdentityProviderArn,
            4 => $this->pathPrefix,
            5 => $this->pathPattern,
            6 => $this->attestationPolicy,
            7 => $this->tags,
            8 => $this->templateDefinition,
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
            $this->description,
            $this->resourceScope,
            $this->workloadIdentityProviderArn,
            $this->pathPrefix,
            $this->pathPattern,
            $this->attestationPolicy,
            $this->tags,
            $this->templateDefinition
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
