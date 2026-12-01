<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyLaunchTemplateRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyLaunchTemplateRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_LAUNCH_TEMPLATE_ID;
    private static Schema $SCHEMA_LAUNCH_TEMPLATE_NAME;
    private static Schema $SCHEMA_DEFAULT_VERSION;

    /**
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
     * @param ?string $defaultVersion The version number of the launch template to set as the default version.
     */
    public function __construct(
        public readonly ?bool $dryRun = null,
        public readonly ?string $clientToken = null,
        public readonly ?string $launchTemplateId = null,
        public readonly ?string $launchTemplateName = null,
        public readonly ?string $defaultVersion = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyLaunchTemplateRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DRY_RUN = $m[0];
        self::$SCHEMA_CLIENT_TOKEN = $m[1];
        self::$SCHEMA_LAUNCH_TEMPLATE_ID = $m[2];
        self::$SCHEMA_LAUNCH_TEMPLATE_NAME = $m[3];
        self::$SCHEMA_DEFAULT_VERSION = $m[4];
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
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 0);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 1);
        }
        if (isset($this->launchTemplateId)) {
            $serializer->serializeString(self::$SCHEMA_LAUNCH_TEMPLATE_ID, $this->launchTemplateId, 2);
        }
        if (isset($this->launchTemplateName)) {
            $serializer->serializeString(self::$SCHEMA_LAUNCH_TEMPLATE_NAME, $this->launchTemplateName, 3);
        }
        if (isset($this->defaultVersion)) {
            $serializer->serializeString(self::$SCHEMA_DEFAULT_VERSION, $this->defaultVersion, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->dryRun,
            1 => $this->clientToken,
            2 => $this->launchTemplateId,
            3 => $this->launchTemplateName,
            4 => $this->defaultVersion,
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
            $this->clientToken,
            $this->launchTemplateId,
            $this->launchTemplateName,
            $this->defaultVersion
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
