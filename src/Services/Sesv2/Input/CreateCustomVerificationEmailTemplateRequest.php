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
 * Represents a request to create a custom verification email template.
 */
final class CreateCustomVerificationEmailTemplateRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#CreateCustomVerificationEmailTemplateRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TEMPLATE_NAME;
    private static Schema $SCHEMA_FROM_EMAIL_ADDRESS;
    private static Schema $SCHEMA_TEMPLATE_SUBJECT;
    private static Schema $SCHEMA_TEMPLATE_CONTENT;
    private static Schema $SCHEMA_SUCCESS_REDIRECTION_URL;
    private static Schema $SCHEMA_FAILURE_REDIRECTION_URL;
    private static Schema $SCHEMA_TAGS;

    /**
     * @param ?string $templateName The name of the custom verification email template.
     * @param ?string $fromEmailAddress The email address that the custom verification email is sent from.
     * @param ?string $templateSubject The subject line of the custom verification email.
     * @param ?string $templateContent The content of the custom verification email. The total size of the email must be
     *        less than 10 MB. The message body may contain HTML, with some limitations. For more information, see Custom
     *        verification email frequently asked questions in the Amazon SES Developer Guide.
     * @param ?string $successRedirectionURL The URL that the recipient of the verification email is sent to if his or her
     *        address is successfully verified.
     * @param ?string $failureRedirectionURL The URL that the recipient of the verification email is sent to if his or her
     *        address is not successfully verified.
     * @param list<\Aws\Services\Sesv2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $templateName = null,
        public readonly ?string $fromEmailAddress = null,
        public readonly ?string $templateSubject = null,
        public readonly ?string $templateContent = null,
        public readonly ?string $successRedirectionURL = null,
        public readonly ?string $failureRedirectionURL = null,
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
        $s = Schemas::createCustomVerificationEmailTemplateRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TEMPLATE_NAME = $m[0];
        self::$SCHEMA_FROM_EMAIL_ADDRESS = $m[1];
        self::$SCHEMA_TEMPLATE_SUBJECT = $m[2];
        self::$SCHEMA_TEMPLATE_CONTENT = $m[3];
        self::$SCHEMA_SUCCESS_REDIRECTION_URL = $m[4];
        self::$SCHEMA_FAILURE_REDIRECTION_URL = $m[5];
        self::$SCHEMA_TAGS = $m[6];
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
        if (isset($this->fromEmailAddress)) {
            $serializer->serializeString(self::$SCHEMA_FROM_EMAIL_ADDRESS, $this->fromEmailAddress, 1);
        }
        if (isset($this->templateSubject)) {
            $serializer->serializeString(self::$SCHEMA_TEMPLATE_SUBJECT, $this->templateSubject, 2);
        }
        if (isset($this->templateContent)) {
            $serializer->serializeString(self::$SCHEMA_TEMPLATE_CONTENT, $this->templateContent, 3);
        }
        if (isset($this->successRedirectionURL)) {
            $serializer->serializeString(self::$SCHEMA_SUCCESS_REDIRECTION_URL, $this->successRedirectionURL, 4);
        }
        if (isset($this->failureRedirectionURL)) {
            $serializer->serializeString(self::$SCHEMA_FAILURE_REDIRECTION_URL, $this->failureRedirectionURL, 5);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->templateName,
            1 => $this->fromEmailAddress,
            2 => $this->templateSubject,
            3 => $this->templateContent,
            4 => $this->successRedirectionURL,
            5 => $this->failureRedirectionURL,
            6 => $this->tags,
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
            $this->fromEmailAddress,
            $this->templateSubject,
            $this->templateContent,
            $this->successRedirectionURL,
            $this->failureRedirectionURL,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
