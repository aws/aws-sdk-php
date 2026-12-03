<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Output;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * The following elements are returned by the service.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class ListCustomVerificationEmailTemplatesResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#ListCustomVerificationEmailTemplatesResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CUSTOM_VERIFICATION_EMAIL_TEMPLATES;
    private static Schema $SCHEMA_NEXT_TOKEN;

    /**
     * @param list<\Aws\Services\Sesv2\Shape\CustomVerificationEmailTemplateMetadata>|null $customVerificationEmailTemplates
     * @param ?string $nextToken A token indicating that there are additional custom verification email templates available
     *        to be listed. Pass this token to a subsequent call to ListCustomVerificationEmailTemplates to retrieve the
     * next 50
     *        custom verification email templates.
     */
    public function __construct(
        public readonly ?array $customVerificationEmailTemplates = null,
        public readonly ?string $nextToken = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::listCustomVerificationEmailTemplatesResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CUSTOM_VERIFICATION_EMAIL_TEMPLATES = $m[0];
        self::$SCHEMA_NEXT_TOKEN = $m[1];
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
        if (isset($this->customVerificationEmailTemplates)) {
            $serializer->serializeList(self::$SCHEMA_CUSTOM_VERIFICATION_EMAIL_TEMPLATES, $this->customVerificationEmailTemplates, 0);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->customVerificationEmailTemplates,
            1 => $this->nextToken,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->customVerificationEmailTemplates,
            $this->nextToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
