<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Output;

use Aws\Services\Iam\Schemas;
use Aws\Services\Iam\Shape\WorkloadIdentityResourceScopeType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * Contains the response to a successful CreateWorkloadIdentityTemplate request.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class CreateWorkloadIdentityTemplateResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#CreateWorkloadIdentityTemplateResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NAME;
    private static Schema $SCHEMA_TEMPLATE_ID;
    private static Schema $SCHEMA_RESOURCE_SCOPE;
    private static Schema $SCHEMA_ARN;
    private static Schema $SCHEMA_WORKLOAD_IDENTITY_PROVIDER_ARN;
    private static Schema $SCHEMA_PATH_PATTERN;
    private static Schema $SCHEMA_CREATE_DATE;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_PATH_PREFIX;
    private static Schema $SCHEMA_ATTESTATION_POLICY;
    private static Schema $SCHEMA_TAGS;

    public readonly ?WorkloadIdentityResourceScopeType $resourceScope;

    /**
     * @param ?string $name The name of the template. In template definition mode, the service renders it from the
     *        definition.
     * @param ?string $templateId The template's immutable identifier, which is distinct from its ARN. IAM prefixes it with
     *        AWTA for an account-scoped template and AWTO for an organization-scoped template. A template that is deleted
     * and
     *        recreated under the same name keeps the ARN but gets a new identifier.
     * @param ?WorkloadIdentityResourceScopeType $resourceScope The resolved scope, so you learn which scope applied even
     *        when you omitted the parameter.
     * @param ?string $arn The template's own Amazon Resource Name (ARN). Name is its leaf. For more information about ARNs,
     *        see Amazon Resource Names (ARNs) in the Amazon Web Services General Reference. For an ORGANIZATION-scoped
     * template,
     *        the account segment of the ARN is the organization ID, for example
     *        arn:aws:iam::o-abc123def4:workload-identity-template/PaymentsFleet.
     * @param ?string $workloadIdentityProviderArn The Amazon Resource Name (ARN) of the provider the template was created
     *        under. In template definition mode, the service renders it from the definition.
     * @param ?string $pathPattern The pattern that workload identifiers are rendered from.
     * @param ?float $createDate The date and time, in ISO 8601 date-time format, when the template was created.
     * @param ?string $description The description of the template. Omitted when none was supplied.
     * @param ?string $pathPrefix The namespace the pattern sits under. Omitted when none was supplied.
     * @param ?string $attestationPolicy The attestation policy set by this call. Echoed when a policy was set by this call,
     *        and omitted otherwise.
     * @param list<\Aws\Services\Iam\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $name = null,
        public readonly ?string $templateId = null,
        WorkloadIdentityResourceScopeType|string|null $resourceScope = null,
        public readonly ?string $arn = null,
        public readonly ?string $workloadIdentityProviderArn = null,
        public readonly ?string $pathPattern = null,
        public readonly ?float $createDate = null,
        public readonly ?string $description = null,
        public readonly ?string $pathPrefix = null,
        public readonly ?string $attestationPolicy = null,
        public readonly ?array $tags = null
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
        $s = Schemas::createWorkloadIdentityTemplateResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NAME = $m[0];
        self::$SCHEMA_TEMPLATE_ID = $m[1];
        self::$SCHEMA_RESOURCE_SCOPE = $m[2];
        self::$SCHEMA_ARN = $m[3];
        self::$SCHEMA_WORKLOAD_IDENTITY_PROVIDER_ARN = $m[4];
        self::$SCHEMA_PATH_PATTERN = $m[5];
        self::$SCHEMA_CREATE_DATE = $m[6];
        self::$SCHEMA_DESCRIPTION = $m[7];
        self::$SCHEMA_PATH_PREFIX = $m[8];
        self::$SCHEMA_ATTESTATION_POLICY = $m[9];
        self::$SCHEMA_TAGS = $m[10];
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
        if (isset($this->templateId)) {
            $serializer->serializeString(self::$SCHEMA_TEMPLATE_ID, $this->templateId, 1);
        }
        if (isset($this->resourceScope)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_SCOPE, $this->resourceScope->value, 2);
        }
        if (isset($this->arn)) {
            $serializer->serializeString(self::$SCHEMA_ARN, $this->arn, 3);
        }
        if (isset($this->workloadIdentityProviderArn)) {
            $serializer->serializeString(self::$SCHEMA_WORKLOAD_IDENTITY_PROVIDER_ARN, $this->workloadIdentityProviderArn, 4);
        }
        if (isset($this->pathPattern)) {
            $serializer->serializeString(self::$SCHEMA_PATH_PATTERN, $this->pathPattern, 5);
        }
        if (isset($this->createDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATE_DATE, $this->createDate, 6);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 7);
        }
        if (isset($this->pathPrefix)) {
            $serializer->serializeString(self::$SCHEMA_PATH_PREFIX, $this->pathPrefix, 8);
        }
        if (isset($this->attestationPolicy)) {
            $serializer->serializeString(self::$SCHEMA_ATTESTATION_POLICY, $this->attestationPolicy, 9);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 10);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->name,
            1 => $this->templateId,
            2 => $this->resourceScope,
            3 => $this->arn,
            4 => $this->workloadIdentityProviderArn,
            5 => $this->pathPattern,
            6 => $this->createDate,
            7 => $this->description,
            8 => $this->pathPrefix,
            9 => $this->attestationPolicy,
            10 => $this->tags,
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
            $this->templateId,
            $this->resourceScope,
            $this->arn,
            $this->workloadIdentityProviderArn,
            $this->pathPattern,
            $this->createDate,
            $this->description,
            $this->pathPrefix,
            $this->attestationPolicy,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
