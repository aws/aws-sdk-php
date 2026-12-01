<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\AllowedImagesSettingsEnabledState;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class EnableAllowedImagesSettingsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#EnableAllowedImagesSettingsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ALLOWED_IMAGES_SETTINGS_STATE;
    private static Schema $SCHEMA_DRY_RUN;

    public readonly ?AllowedImagesSettingsEnabledState $allowedImagesSettingsState;

    /**
     * @param ?AllowedImagesSettingsEnabledState $allowedImagesSettingsState Specify enabled to apply the image criteria
     *        specified by the Allowed AMIs settings. Specify audit-mode so that you can check which AMIs will be allowed or
     * not
     *        allowed by the image criteria.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        AllowedImagesSettingsEnabledState|string|null $allowedImagesSettingsState = null,
        public readonly ?bool $dryRun = null
    ) {
        $this->allowedImagesSettingsState = $allowedImagesSettingsState === null || $allowedImagesSettingsState instanceof AllowedImagesSettingsEnabledState ? $allowedImagesSettingsState : AllowedImagesSettingsEnabledState::fromValue($allowedImagesSettingsState);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::enableAllowedImagesSettingsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ALLOWED_IMAGES_SETTINGS_STATE = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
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
        if (isset($this->allowedImagesSettingsState)) {
            $serializer->serializeString(self::$SCHEMA_ALLOWED_IMAGES_SETTINGS_STATE, $this->allowedImagesSettingsState->value, 0);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->allowedImagesSettingsState,
            1 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->allowedImagesSettingsState,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
