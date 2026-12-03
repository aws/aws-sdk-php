<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Output;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\EmailTemplateContent;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * The following element is returned by the service.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class GetEmailTemplateResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#GetEmailTemplateResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TEMPLATE_NAME;
    private static Schema $SCHEMA_TEMPLATE_CONTENT;
    private static Schema $SCHEMA_TAGS;

    /**
     * @param ?string $templateName The name of the template.
     * @param ?EmailTemplateContent $templateContent The content of the email template, composed of a subject line, an HTML
     *        part, and a text-only part.
     * @param list<\Aws\Services\Sesv2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $templateName = null,
        public readonly ?EmailTemplateContent $templateContent = null,
        public readonly ?array $tags = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getEmailTemplateResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TEMPLATE_NAME = $m[0];
        self::$SCHEMA_TEMPLATE_CONTENT = $m[1];
        self::$SCHEMA_TAGS = $m[2];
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
        if (isset($this->templateContent)) {
            $serializer->serializeStruct(self::$SCHEMA_TEMPLATE_CONTENT, $this->templateContent, 1);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->templateName,
            1 => $this->templateContent,
            2 => $this->tags,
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
            $this->templateContent,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
