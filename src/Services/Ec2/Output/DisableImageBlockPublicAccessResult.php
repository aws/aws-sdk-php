<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\ImageBlockPublicAccessDisabledState;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class DisableImageBlockPublicAccessResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DisableImageBlockPublicAccessResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IMAGE_BLOCK_PUBLIC_ACCESS_STATE;

    public readonly ?ImageBlockPublicAccessDisabledState $imageBlockPublicAccessState;

    /**
     * @param ?ImageBlockPublicAccessDisabledState $imageBlockPublicAccessState Returns unblocked if the request succeeds;
     *        otherwise, it returns an error.
     */
    public function __construct(
        ImageBlockPublicAccessDisabledState|string|null $imageBlockPublicAccessState = null
    ) {
        $this->imageBlockPublicAccessState = $imageBlockPublicAccessState === null || $imageBlockPublicAccessState instanceof ImageBlockPublicAccessDisabledState ? $imageBlockPublicAccessState : ImageBlockPublicAccessDisabledState::fromValue($imageBlockPublicAccessState);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::disableImageBlockPublicAccessResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IMAGE_BLOCK_PUBLIC_ACCESS_STATE = $m[0];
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
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->imageBlockPublicAccessState,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->imageBlockPublicAccessState
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
