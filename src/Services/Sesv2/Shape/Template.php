<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * An object that defines the email template to use for an email message, and the values to use for any message
 * variables in that template. An email template is a type of message template that contains content that you want to
 * reuse in email messages that you send. You can specifiy the email template by providing the name or ARN of an email
 * template previously saved in your Amazon SES account or by providing the full template content.
 */
final class Template implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#Template';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TEMPLATE_NAME;
    private static Schema $SCHEMA_TEMPLATE_ARN;
    private static Schema $SCHEMA_TEMPLATE_CONTENT;
    private static Schema $SCHEMA_TEMPLATE_DATA;
    private static Schema $SCHEMA_HEADERS;
    private static Schema $SCHEMA_ATTACHMENTS;

    /**
     * @param ?string $templateName The name of the template. You will refer to this name when you send email using the
     *        SendEmail or SendBulkEmail operations.
     * @param ?string $templateArn The Amazon Resource Name (ARN) of the template.
     * @param ?EmailTemplateContent $templateContent The content of the template. Amazon SES supports only simple
     *        substitions when you send email using the SendEmail or SendBulkEmail operations and you provide the full
     * template
     *        content in the request.
     * @param ?string $templateData An object that defines the values to use for message variables in the template. This
     *        object is a set of key-value pairs. Each key defines a message variable in the template. The corresponding
     * value
     *        defines the value to use for that variable.
     * @param list<\Aws\Services\Sesv2\Shape\MessageHeader>|null $headers
     * @param list<\Aws\Services\Sesv2\Shape\Attachment>|null $attachments
     */
    public function __construct(
        public readonly ?string $templateName = null,
        public readonly ?string $templateArn = null,
        public readonly ?EmailTemplateContent $templateContent = null,
        public readonly ?string $templateData = null,
        public readonly ?array $headers = null,
        public readonly ?array $attachments = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::template();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TEMPLATE_NAME = $m[0];
        self::$SCHEMA_TEMPLATE_ARN = $m[1];
        self::$SCHEMA_TEMPLATE_CONTENT = $m[2];
        self::$SCHEMA_TEMPLATE_DATA = $m[3];
        self::$SCHEMA_HEADERS = $m[4];
        self::$SCHEMA_ATTACHMENTS = $m[5];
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
        if (isset($this->templateArn)) {
            $serializer->serializeString(self::$SCHEMA_TEMPLATE_ARN, $this->templateArn, 1);
        }
        if (isset($this->templateContent)) {
            $serializer->serializeStruct(self::$SCHEMA_TEMPLATE_CONTENT, $this->templateContent, 2);
        }
        if (isset($this->templateData)) {
            $serializer->serializeString(self::$SCHEMA_TEMPLATE_DATA, $this->templateData, 3);
        }
        if (isset($this->headers)) {
            $serializer->serializeList(self::$SCHEMA_HEADERS, $this->headers, 4);
        }
        if (isset($this->attachments)) {
            $serializer->serializeList(self::$SCHEMA_ATTACHMENTS, $this->attachments, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->templateName,
            1 => $this->templateArn,
            2 => $this->templateContent,
            3 => $this->templateData,
            4 => $this->headers,
            5 => $this->attachments,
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
            $this->templateArn,
            $this->templateContent,
            $this->templateData,
            $this->headers,
            $this->attachments
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
