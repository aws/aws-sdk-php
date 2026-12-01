<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\ImageBlockPublicAccessEnabledState;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class EnableImageBlockPublicAccessRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#EnableImageBlockPublicAccessRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IMAGE_BLOCK_PUBLIC_ACCESS_STATE;
    private static Schema $SCHEMA_DRY_RUN;

    public readonly ?ImageBlockPublicAccessEnabledState $imageBlockPublicAccessState;

    /**
     * @param ?ImageBlockPublicAccessEnabledState $imageBlockPublicAccessState Specify block-new-sharing to enable block
     *        public access for AMIs at the account level in the specified Region. This will block any attempt to publicly
     * share
     *        your AMIs in the specified Region.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        ImageBlockPublicAccessEnabledState|string|null $imageBlockPublicAccessState = null,
        public readonly ?bool $dryRun = null
    ) {
        $this->imageBlockPublicAccessState = $imageBlockPublicAccessState === null || $imageBlockPublicAccessState instanceof ImageBlockPublicAccessEnabledState ? $imageBlockPublicAccessState : ImageBlockPublicAccessEnabledState::fromValue($imageBlockPublicAccessState);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::enableImageBlockPublicAccessRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IMAGE_BLOCK_PUBLIC_ACCESS_STATE = $m[0];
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
        if (isset($this->imageBlockPublicAccessState)) {
            $serializer->serializeString(self::$SCHEMA_IMAGE_BLOCK_PUBLIC_ACCESS_STATE, $this->imageBlockPublicAccessState->value, 0);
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
            0 => $this->imageBlockPublicAccessState,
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
            $this->imageBlockPublicAccessState,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
