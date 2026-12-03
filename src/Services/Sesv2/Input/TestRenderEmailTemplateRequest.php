<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * >Represents a request to create a preview of the MIME content of an email when provided with a template and a set of
 * replacement data.
 */
final class TestRenderEmailTemplateRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#TestRenderEmailTemplateRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TEMPLATE_NAME;
    private static Schema $SCHEMA_TEMPLATE_DATA;

    /**
     * @param ?string $templateName The name of the template.
     * @param ?string $templateData A list of replacement values to apply to the template. This parameter is a JSON object,
     *        typically consisting of key-value pairs in which the keys correspond to replacement tags in the email
     * template.
     */
    public function __construct(
        public readonly ?string $templateName = null,
        public readonly ?string $templateData = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::testRenderEmailTemplateRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TEMPLATE_NAME = $m[0];
        self::$SCHEMA_TEMPLATE_DATA = $m[1];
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
        if (isset($this->templateName)) {
            $serializer->serializeString(self::$SCHEMA_TEMPLATE_NAME, $this->templateName, 0);
        }
        if (isset($this->templateData)) {
            $serializer->serializeString(self::$SCHEMA_TEMPLATE_DATA, $this->templateData, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->templateName,
            1 => $this->templateData,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->templateName,
            $this->templateData
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
