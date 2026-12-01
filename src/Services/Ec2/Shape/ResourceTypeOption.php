<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * The options that affect the scope of the response.
 */
final class ResourceTypeOption implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ResourceTypeOption';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_OPTION_NAME;
    private static Schema $SCHEMA_OPTION_VALUES;

    public readonly ?ImageReferenceOptionName $optionName;

    /**
     * @param ?ImageReferenceOptionName $optionName The name of the option. For ec2:Instance: Specify state-name - The
     *        current state of the EC2 instance. For ec2:LaunchTemplate: Specify version-depth - The number of launch
     * template
     *        versions to check, starting from the most recent version.
     * @param list<string>|null $optionValues
     */
    public function __construct(
        ImageReferenceOptionName|string|null $optionName = null,
        public readonly ?array $optionValues = null
    ) {
        $this->optionName = $optionName === null || $optionName instanceof ImageReferenceOptionName ? $optionName : ImageReferenceOptionName::fromValue($optionName);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::resourceTypeOption();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_OPTION_NAME = $m[0];
        self::$SCHEMA_OPTION_VALUES = $m[1];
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
        if (isset($this->optionName)) {
            $serializer->serializeString(self::$SCHEMA_OPTION_NAME, $this->optionName->value, 0);
        }
        if (isset($this->optionValues)) {
            $serializer->serializeList(self::$SCHEMA_OPTION_VALUES, $this->optionValues, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->optionName,
            1 => $this->optionValues,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->optionName,
            $this->optionValues
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
