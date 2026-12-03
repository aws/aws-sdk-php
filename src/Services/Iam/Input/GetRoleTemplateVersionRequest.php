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

final class GetRoleTemplateVersionRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#GetRoleTemplateVersionRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TEMPLATE_ARN;
    private static Schema $SCHEMA_MINOR_VERSION;

    /**
     * @param ?string $templateArn The Amazon Resource Name (ARN) of the role template whose version you want to retrieve.
     *        For more information about ARNs, see Amazon Resource Names (ARNs) in the Amazon Web Services General
     * Reference.
     * @param ?int $minorVersion The minor version of the role template to retrieve. If you do not specify a minor version,
     *        the service returns the template's default minor version.
     */
    public function __construct(
        public readonly ?string $templateArn = null,
        public readonly ?int $minorVersion = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getRoleTemplateVersionRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TEMPLATE_ARN = $m[0];
        self::$SCHEMA_MINOR_VERSION = $m[1];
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
        if (isset($this->minorVersion)) {
            $serializer->serializeInteger(self::$SCHEMA_MINOR_VERSION, $this->minorVersion, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->templateArn,
            1 => $this->minorVersion,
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
            $this->minorVersion
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
