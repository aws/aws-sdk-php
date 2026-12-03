<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Input;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class AcquireRoleRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#AcquireRoleRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TEMPLATE_ARN;
    private static Schema $SCHEMA_TEMPLATE_MINOR_VERSION;
    private static Schema $SCHEMA_REPLACEMENT_VALUES;

    /**
     * @param ?string $templateArn The Amazon Resource Name (ARN) of the role template to create the role from. For more
     *        information about ARNs, see Amazon Resource Names (ARNs) in the Amazon Web Services General Reference.
     * @param ?int $templateMinorVersion The minor version of the role template to use. If you do not specify a minor
     *        version, the service uses the template's default minor version.
     * @param array<string, \Aws\Services\Iam\Shape\ReplacementValueEntry>|null $replacementValues
     */
    public function __construct(
        public readonly ?string $templateArn = null,
        public readonly ?int $templateMinorVersion = null,
        public readonly ?array $replacementValues = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::acquireRoleRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TEMPLATE_ARN = $m[0];
        self::$SCHEMA_TEMPLATE_MINOR_VERSION = $m[1];
        self::$SCHEMA_REPLACEMENT_VALUES = $m[2];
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
        if (isset($this->templateArn)) {
            $serializer->serializeString(self::$SCHEMA_TEMPLATE_ARN, $this->templateArn, 0);
        }
        if (isset($this->templateMinorVersion)) {
            $serializer->serializeInteger(self::$SCHEMA_TEMPLATE_MINOR_VERSION, $this->templateMinorVersion, 1);
        }
        if (isset($this->replacementValues)) {
            $serializer->serializeMap(self::$SCHEMA_REPLACEMENT_VALUES, $this->replacementValues, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->templateArn,
            1 => $this->templateMinorVersion,
            2 => $this->replacementValues,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->templateArn,
            $this->templateMinorVersion,
            $this->replacementValues
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
