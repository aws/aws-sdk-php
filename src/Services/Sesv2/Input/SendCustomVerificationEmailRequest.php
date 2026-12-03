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
 * Represents a request to send a custom verification email to a specified recipient.
 */
final class SendCustomVerificationEmailRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#SendCustomVerificationEmailRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_EMAIL_ADDRESS;
    private static Schema $SCHEMA_TEMPLATE_NAME;
    private static Schema $SCHEMA_CONFIGURATION_SET_NAME;

    /**
     * @param ?string $emailAddress The email address to verify.
     * @param ?string $templateName The name of the custom verification email template to use when sending the verification
     *        email.
     * @param ?string $configurationSetName Name of a configuration set to use when sending the verification email.
     */
    public function __construct(
        public readonly ?string $emailAddress = null,
        public readonly ?string $templateName = null,
        public readonly ?string $configurationSetName = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::sendCustomVerificationEmailRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_EMAIL_ADDRESS = $m[0];
        self::$SCHEMA_TEMPLATE_NAME = $m[1];
        self::$SCHEMA_CONFIGURATION_SET_NAME = $m[2];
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
        if (isset($this->emailAddress)) {
            $serializer->serializeString(self::$SCHEMA_EMAIL_ADDRESS, $this->emailAddress, 0);
        }
        if (isset($this->templateName)) {
            $serializer->serializeString(self::$SCHEMA_TEMPLATE_NAME, $this->templateName, 1);
        }
        if (isset($this->configurationSetName)) {
            $serializer->serializeString(self::$SCHEMA_CONFIGURATION_SET_NAME, $this->configurationSetName, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->emailAddress,
            1 => $this->templateName,
            2 => $this->configurationSetName,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->emailAddress,
            $this->templateName,
            $this->configurationSetName
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
