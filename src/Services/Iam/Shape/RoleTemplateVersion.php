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
 * Contains information about a version of an IAM role template, including the configuration that is used to create
 * roles with AcquireRole. This structure is returned as a response element by the GetRoleTemplateVersion operation.
 */
final class RoleTemplateVersion implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#RoleTemplateVersion';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ENABLED;
    private static Schema $SCHEMA_VERSION_ENABLED;
    private static Schema $SCHEMA_TEMPLATE_ARN;
    private static Schema $SCHEMA_TEMPLATE_NAME;
    private static Schema $SCHEMA_TEMPLATE_VERSION_ID;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_MAJOR_VERSION;
    private static Schema $SCHEMA_DEFAULT_MINOR_VERSION;
    private static Schema $SCHEMA_MANAGED_BY_TYPE;
    private static Schema $SCHEMA_MANAGED_BY_VALUE;
    private static Schema $SCHEMA_MINOR_VERSION;
    private static Schema $SCHEMA_ROLE_NAME_PATTERN;
    private static Schema $SCHEMA_ROLE_PATH_PATTERN;
    private static Schema $SCHEMA_ROLE_DESCRIPTION_PATTERN;
    private static Schema $SCHEMA_ASSUME_ROLE_POLICY_DOCUMENT_TEMPLATE;
    private static Schema $SCHEMA_INLINE_POLICY_TEMPLATES;
    private static Schema $SCHEMA_MANAGED_POLICY_ARNS;
    private static Schema $SCHEMA_PERMISSION_BOUNDARY_ARN;
    private static Schema $SCHEMA_PARAMETERS_DEFINITION;
    private static Schema $SCHEMA_ROLE_TAGS_TEMPLATE;
    private static Schema $SCHEMA_MAX_SESSION_DURATION;
    private static Schema $SCHEMA_CREATE_TIMESTAMP;
    private static Schema $SCHEMA_UPDATE_TIMESTAMP;

    public readonly bool $enabled;
    public readonly bool $versionEnabled;
    public readonly ?managedByTypeType $managedByType;

    /**
     * @param ?bool $enabled Specifies whether the role template is enabled. When a template is disabled, you cannot create
     *        roles from it.
     * @param ?bool $versionEnabled Specifies whether this specific minor version of the role template is enabled.
     * @param ?string $templateArn The Amazon Resource Name (ARN) that identifies the role template. For more information
     *        about ARNs, see Amazon Resource Names (ARNs) in the Amazon Web Services General Reference.
     * @param ?string $templateName The friendly name that identifies the role template.
     * @param ?string $templateVersionId The identifier of the role template version.
     * @param ?string $description The description of the role template.
     * @param ?int $majorVersion The major version number of the role template.
     * @param ?int $defaultMinorVersion The minor version that the service uses by default when you create a role from this
     *        template without specifying a minor version.
     * @param ?managedByTypeType $managedByType Indicates that the role template is managed by an Amazon Web Services
     *        service.
     * @param ?string $managedByValue The identifier of the Amazon Web Services service that manages the role template.
     * @param ?int $minorVersion The minor version number of this role template version.
     * @param ?string $roleNamePattern The pattern that is used to generate the name of a role that is created from this
     *        template. The pattern can include @{parameter} placeholders that are replaced with the values you supply in
     * the
     *        ReplacementValues parameter of AcquireRole.
     * @param ?string $rolePathPattern The pattern that is used to generate the path of a role that is created from this
     *        template.
     * @param ?string $roleDescriptionPattern The pattern that is used to generate the description of a role that is created
     *        from this template.
     * @param ?string $assumeRolePolicyDocumentTemplate The trust policy template that grants an entity permission to assume
     *        roles that you create from this template.
     * @param list<\Aws\Services\Iam\Shape\InlinePolicy>|null $inlinePolicyTemplates
     * @param list<string>|null $managedPolicyArns
     * @param ?string $permissionBoundaryArn The ARN of the policy that sets the permissions boundary for roles that you
     *        create from this template. For more information about ARNs, see Amazon Resource Names (ARNs) in the Amazon Web
     *        Services General Reference.
     * @param list<\Aws\Services\Iam\Shape\ParameterDefinition>|null $parametersDefinition
     * @param list<\Aws\Services\Iam\Shape\TagTemplate>|null $roleTagsTemplate
     * @param ?int $maxSessionDuration The maximum session duration (in seconds) for roles that are created from this
     *        template.
     * @param ?float $createTimestamp The date and time, in ISO 8601 date-time format, when the role template version was
     *        created.
     * @param ?float $updateTimestamp The date and time, in ISO 8601 date-time format, when the role template version was
     *        last updated.
     */
    public function __construct(
        ?bool $enabled = null,
        ?bool $versionEnabled = null,
        public readonly ?string $templateArn = null,
        public readonly ?string $templateName = null,
        public readonly ?string $templateVersionId = null,
        public readonly ?string $description = null,
        public readonly ?int $majorVersion = null,
        public readonly ?int $defaultMinorVersion = null,
        managedByTypeType|string|null $managedByType = null,
        public readonly ?string $managedByValue = null,
        public readonly ?int $minorVersion = null,
        public readonly ?string $roleNamePattern = null,
        public readonly ?string $rolePathPattern = null,
        public readonly ?string $roleDescriptionPattern = null,
        public readonly ?string $assumeRolePolicyDocumentTemplate = null,
        public readonly ?array $inlinePolicyTemplates = null,
        public readonly ?array $managedPolicyArns = null,
        public readonly ?string $permissionBoundaryArn = null,
        public readonly ?array $parametersDefinition = null,
        public readonly ?array $roleTagsTemplate = null,
        public readonly ?int $maxSessionDuration = null,
        public readonly ?float $createTimestamp = null,
        public readonly ?float $updateTimestamp = null
    ) {
        $this->enabled = $enabled ?? false;
        $this->versionEnabled = $versionEnabled ?? false;
        $this->managedByType = $managedByType === null || $managedByType instanceof managedByTypeType ? $managedByType : managedByTypeType::fromValue($managedByType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::roleTemplateVersion();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ENABLED = $m[0];
        self::$SCHEMA_VERSION_ENABLED = $m[1];
        self::$SCHEMA_TEMPLATE_ARN = $m[2];
        self::$SCHEMA_TEMPLATE_NAME = $m[3];
        self::$SCHEMA_TEMPLATE_VERSION_ID = $m[4];
        self::$SCHEMA_DESCRIPTION = $m[5];
        self::$SCHEMA_MAJOR_VERSION = $m[6];
        self::$SCHEMA_DEFAULT_MINOR_VERSION = $m[7];
        self::$SCHEMA_MANAGED_BY_TYPE = $m[8];
        self::$SCHEMA_MANAGED_BY_VALUE = $m[9];
        self::$SCHEMA_MINOR_VERSION = $m[10];
        self::$SCHEMA_ROLE_NAME_PATTERN = $m[11];
        self::$SCHEMA_ROLE_PATH_PATTERN = $m[12];
        self::$SCHEMA_ROLE_DESCRIPTION_PATTERN = $m[13];
        self::$SCHEMA_ASSUME_ROLE_POLICY_DOCUMENT_TEMPLATE = $m[14];
        self::$SCHEMA_INLINE_POLICY_TEMPLATES = $m[15];
        self::$SCHEMA_MANAGED_POLICY_ARNS = $m[16];
        self::$SCHEMA_PERMISSION_BOUNDARY_ARN = $m[17];
        self::$SCHEMA_PARAMETERS_DEFINITION = $m[18];
        self::$SCHEMA_ROLE_TAGS_TEMPLATE = $m[19];
        self::$SCHEMA_MAX_SESSION_DURATION = $m[20];
        self::$SCHEMA_CREATE_TIMESTAMP = $m[21];
        self::$SCHEMA_UPDATE_TIMESTAMP = $m[22];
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
        $serializer->serializeBoolean(self::$SCHEMA_ENABLED, $this->enabled, 0);
        $serializer->serializeBoolean(self::$SCHEMA_VERSION_ENABLED, $this->versionEnabled, 1);
        if (isset($this->templateArn)) {
            $serializer->serializeString(self::$SCHEMA_TEMPLATE_ARN, $this->templateArn, 2);
        }
        if (isset($this->templateName)) {
            $serializer->serializeString(self::$SCHEMA_TEMPLATE_NAME, $this->templateName, 3);
        }
        if (isset($this->templateVersionId)) {
            $serializer->serializeString(self::$SCHEMA_TEMPLATE_VERSION_ID, $this->templateVersionId, 4);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 5);
        }
        if (isset($this->majorVersion)) {
            $serializer->serializeInteger(self::$SCHEMA_MAJOR_VERSION, $this->majorVersion, 6);
        }
        if (isset($this->defaultMinorVersion)) {
            $serializer->serializeInteger(self::$SCHEMA_DEFAULT_MINOR_VERSION, $this->defaultMinorVersion, 7);
        }
        if (isset($this->managedByType)) {
            $serializer->serializeString(self::$SCHEMA_MANAGED_BY_TYPE, $this->managedByType->value, 8);
        }
        if (isset($this->managedByValue)) {
            $serializer->serializeString(self::$SCHEMA_MANAGED_BY_VALUE, $this->managedByValue, 9);
        }
        if (isset($this->minorVersion)) {
            $serializer->serializeInteger(self::$SCHEMA_MINOR_VERSION, $this->minorVersion, 10);
        }
        if (isset($this->roleNamePattern)) {
            $serializer->serializeString(self::$SCHEMA_ROLE_NAME_PATTERN, $this->roleNamePattern, 11);
        }
        if (isset($this->rolePathPattern)) {
            $serializer->serializeString(self::$SCHEMA_ROLE_PATH_PATTERN, $this->rolePathPattern, 12);
        }
        if (isset($this->roleDescriptionPattern)) {
            $serializer->serializeString(self::$SCHEMA_ROLE_DESCRIPTION_PATTERN, $this->roleDescriptionPattern, 13);
        }
        if (isset($this->assumeRolePolicyDocumentTemplate)) {
            $serializer->serializeString(self::$SCHEMA_ASSUME_ROLE_POLICY_DOCUMENT_TEMPLATE, $this->assumeRolePolicyDocumentTemplate, 14);
        }
        if (isset($this->inlinePolicyTemplates)) {
            $serializer->serializeList(self::$SCHEMA_INLINE_POLICY_TEMPLATES, $this->inlinePolicyTemplates, 15);
        }
        if (isset($this->managedPolicyArns)) {
            $serializer->serializeList(self::$SCHEMA_MANAGED_POLICY_ARNS, $this->managedPolicyArns, 16);
        }
        if (isset($this->permissionBoundaryArn)) {
            $serializer->serializeString(self::$SCHEMA_PERMISSION_BOUNDARY_ARN, $this->permissionBoundaryArn, 17);
        }
        if (isset($this->parametersDefinition)) {
            $serializer->serializeList(self::$SCHEMA_PARAMETERS_DEFINITION, $this->parametersDefinition, 18);
        }
        if (isset($this->roleTagsTemplate)) {
            $serializer->serializeList(self::$SCHEMA_ROLE_TAGS_TEMPLATE, $this->roleTagsTemplate, 19);
        }
        if (isset($this->maxSessionDuration)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_SESSION_DURATION, $this->maxSessionDuration, 20);
        }
        if (isset($this->createTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATE_TIMESTAMP, $this->createTimestamp, 21);
        }
        if (isset($this->updateTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_UPDATE_TIMESTAMP, $this->updateTimestamp, 22);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->enabled,
            1 => $this->versionEnabled,
            2 => $this->templateArn,
            3 => $this->templateName,
            4 => $this->templateVersionId,
            5 => $this->description,
            6 => $this->majorVersion,
            7 => $this->defaultMinorVersion,
            8 => $this->managedByType,
            9 => $this->managedByValue,
            10 => $this->minorVersion,
            11 => $this->roleNamePattern,
            12 => $this->rolePathPattern,
            13 => $this->roleDescriptionPattern,
            14 => $this->assumeRolePolicyDocumentTemplate,
            15 => $this->inlinePolicyTemplates,
            16 => $this->managedPolicyArns,
            17 => $this->permissionBoundaryArn,
            18 => $this->parametersDefinition,
            19 => $this->roleTagsTemplate,
            20 => $this->maxSessionDuration,
            21 => $this->createTimestamp,
            22 => $this->updateTimestamp,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->enabled,
            $this->versionEnabled,
            $this->templateArn,
            $this->templateName,
            $this->templateVersionId,
            $this->description,
            $this->majorVersion,
            $this->defaultMinorVersion,
            $this->managedByType,
            $this->managedByValue,
            $this->minorVersion,
            $this->roleNamePattern,
            $this->rolePathPattern,
            $this->roleDescriptionPattern,
            $this->assumeRolePolicyDocumentTemplate,
            $this->inlinePolicyTemplates,
            $this->managedPolicyArns,
            $this->permissionBoundaryArn,
            $this->parametersDefinition,
            $this->roleTagsTemplate,
            $this->maxSessionDuration,
            $this->createTimestamp,
            $this->updateTimestamp
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
