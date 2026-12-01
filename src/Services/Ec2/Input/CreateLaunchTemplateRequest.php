<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\OperatorRequest;
use Aws\Services\Ec2\Shape\RequestLaunchTemplateData;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

final class CreateLaunchTemplateRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateLaunchTemplateRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_LAUNCH_TEMPLATE_NAME;
    private static Schema $SCHEMA_LAUNCH_TEMPLATE_DATA;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_VERSION_DESCRIPTION;
    private static Schema $SCHEMA_OPERATOR;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;

    /**
     * @param ?string $launchTemplateName A name for the launch template.
     * @param ?RequestLaunchTemplateData $launchTemplateData The information for the launch template.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $clientToken Unique, case-sensitive identifier you provide to ensure the idempotency of the request.
     *        If a client token isn't specified, a randomly generated token is used in the request to ensure idempotency.
     * For more
     *        information, see Ensuring idempotency. Constraint: Maximum 128 ASCII characters.
     * @param ?string $versionDescription A description for the first version of the launch template.
     * @param ?OperatorRequest $operator Reserved for internal use.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     */
    public function __construct(
        public readonly ?string $launchTemplateName = null,
        public readonly ?RequestLaunchTemplateData $launchTemplateData = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $clientToken = null,
        public readonly ?string $versionDescription = null,
        public readonly ?OperatorRequest $operator = null,
        public readonly ?array $tagSpecifications = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createLaunchTemplateRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_LAUNCH_TEMPLATE_NAME = $m[0];
        self::$SCHEMA_LAUNCH_TEMPLATE_DATA = $m[1];
        self::$SCHEMA_DRY_RUN = $m[2];
        self::$SCHEMA_CLIENT_TOKEN = $m[3];
        self::$SCHEMA_VERSION_DESCRIPTION = $m[4];
        self::$SCHEMA_OPERATOR = $m[5];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[6];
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
        if (isset($this->launchTemplateName)) {
            $serializer->serializeString(self::$SCHEMA_LAUNCH_TEMPLATE_NAME, $this->launchTemplateName, 0);
        }
        if (isset($this->launchTemplateData)) {
            $serializer->serializeStruct(self::$SCHEMA_LAUNCH_TEMPLATE_DATA, $this->launchTemplateData, 1);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 2);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 3);
        }
        if (isset($this->versionDescription)) {
            $serializer->serializeString(self::$SCHEMA_VERSION_DESCRIPTION, $this->versionDescription, 4);
        }
        if (isset($this->operator)) {
            $serializer->serializeStruct(self::$SCHEMA_OPERATOR, $this->operator, 5);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->launchTemplateName,
            1 => $this->launchTemplateData,
            2 => $this->dryRun,
            3 => $this->clientToken,
            4 => $this->versionDescription,
            5 => $this->operator,
            6 => $this->tagSpecifications,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->launchTemplateName,
            $this->launchTemplateData,
            $this->dryRun,
            $this->clientToken,
            $this->versionDescription,
            $this->operator,
            $this->tagSpecifications
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
