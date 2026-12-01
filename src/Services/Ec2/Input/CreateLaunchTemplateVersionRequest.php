<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\RequestLaunchTemplateData;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

final class CreateLaunchTemplateVersionRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateLaunchTemplateVersionRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_LAUNCH_TEMPLATE_DATA;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_LAUNCH_TEMPLATE_ID;
    private static Schema $SCHEMA_LAUNCH_TEMPLATE_NAME;
    private static Schema $SCHEMA_SOURCE_VERSION;
    private static Schema $SCHEMA_VERSION_DESCRIPTION;
    private static Schema $SCHEMA_RESOLVE_ALIAS;

    /**
     * @param ?RequestLaunchTemplateData $launchTemplateData The information for the launch template.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $clientToken Unique, case-sensitive identifier you provide to ensure the idempotency of the request.
     *        If a client token isn't specified, a randomly generated token is used in the request to ensure idempotency.
     * For more
     *        information, see Ensuring idempotency. Constraint: Maximum 128 ASCII characters.
     * @param ?string $launchTemplateId The ID of the launch template. You must specify either the launch template ID or the
     *        launch template name, but not both.
     * @param ?string $launchTemplateName The name of the launch template. You must specify either the launch template ID or
     *        the launch template name, but not both.
     * @param ?string $sourceVersion The version of the launch template on which to base the new version. Snapshots applied
     *        to the block device mapping are ignored when creating a new version unless they are explicitly included. If
     * you
     *        specify this parameter, the new version inherits the launch parameters from the source version. If you specify
     *        additional launch parameters for the new version, they overwrite any corresponding launch parameters inherited
     * from
     *        the source version. If you omit this parameter, the new version contains only the launch parameters that you
     * specify
     *        for the new version.
     * @param ?string $versionDescription A description for the version of the launch template.
     * @param ?bool $resolveAlias If true, and if a Systems Manager parameter is specified for ImageId, the AMI ID is
     *        displayed in the response for imageID. For more information, see Use a Systems Manager parameter instead of an
     * AMI ID
     *        in the Amazon EC2 User Guide. Default: false
     */
    public function __construct(
        public readonly ?RequestLaunchTemplateData $launchTemplateData = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $clientToken = null,
        public readonly ?string $launchTemplateId = null,
        public readonly ?string $launchTemplateName = null,
        public readonly ?string $sourceVersion = null,
        public readonly ?string $versionDescription = null,
        public readonly ?bool $resolveAlias = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createLaunchTemplateVersionRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_LAUNCH_TEMPLATE_DATA = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_CLIENT_TOKEN = $m[2];
        self::$SCHEMA_LAUNCH_TEMPLATE_ID = $m[3];
        self::$SCHEMA_LAUNCH_TEMPLATE_NAME = $m[4];
        self::$SCHEMA_SOURCE_VERSION = $m[5];
        self::$SCHEMA_VERSION_DESCRIPTION = $m[6];
        self::$SCHEMA_RESOLVE_ALIAS = $m[7];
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
        if (isset($this->launchTemplateData)) {
            $serializer->serializeStruct(self::$SCHEMA_LAUNCH_TEMPLATE_DATA, $this->launchTemplateData, 0);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 2);
        }
        if (isset($this->launchTemplateId)) {
            $serializer->serializeString(self::$SCHEMA_LAUNCH_TEMPLATE_ID, $this->launchTemplateId, 3);
        }
        if (isset($this->launchTemplateName)) {
            $serializer->serializeString(self::$SCHEMA_LAUNCH_TEMPLATE_NAME, $this->launchTemplateName, 4);
        }
        if (isset($this->sourceVersion)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_VERSION, $this->sourceVersion, 5);
        }
        if (isset($this->versionDescription)) {
            $serializer->serializeString(self::$SCHEMA_VERSION_DESCRIPTION, $this->versionDescription, 6);
        }
        if (isset($this->resolveAlias)) {
            $serializer->serializeBoolean(self::$SCHEMA_RESOLVE_ALIAS, $this->resolveAlias, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->launchTemplateData,
            1 => $this->dryRun,
            2 => $this->clientToken,
            3 => $this->launchTemplateId,
            4 => $this->launchTemplateName,
            5 => $this->sourceVersion,
            6 => $this->versionDescription,
            7 => $this->resolveAlias,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->launchTemplateData,
            $this->dryRun,
            $this->clientToken,
            $this->launchTemplateId,
            $this->launchTemplateName,
            $this->sourceVersion,
            $this->versionDescription,
            $this->resolveAlias
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
