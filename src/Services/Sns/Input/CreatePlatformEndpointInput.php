<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sns\Input;

use Aws\Services\Sns\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Input for CreatePlatformEndpoint action.
 */
final class CreatePlatformEndpointInput implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sns#CreatePlatformEndpointInput';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PLATFORM_APPLICATION_ARN;
    private static Schema $SCHEMA_TOKEN;
    private static Schema $SCHEMA_CUSTOM_USER_DATA;
    private static Schema $SCHEMA_ATTRIBUTES;

    /**
     * @param ?string $platformApplicationArn PlatformApplicationArn returned from CreatePlatformApplication is used to
     *        create a an endpoint.
     * @param ?string $token Unique identifier created by the notification service for an app on a device. The specific name
     *        for Token will vary, depending on which notification service is being used. For example, when using APNS as
     * the
     *        notification service, you need the device token. Alternatively, when using GCM (Firebase Cloud Messaging) or
     * ADM, the
     *        device token equivalent is called the registration ID.
     * @param ?string $customUserData Arbitrary user data to associate with the endpoint. Amazon SNS does not use this data.
     *        The data must be in UTF-8 format and less than 2KB.
     * @param array<string, string>|null $attributes
     */
    public function __construct(
        public readonly ?string $platformApplicationArn = null,
        public readonly ?string $token = null,
        public readonly ?string $customUserData = null,
        public readonly ?array $attributes = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createPlatformEndpointInput();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PLATFORM_APPLICATION_ARN = $m[0];
        self::$SCHEMA_TOKEN = $m[1];
        self::$SCHEMA_CUSTOM_USER_DATA = $m[2];
        self::$SCHEMA_ATTRIBUTES = $m[3];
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
        if (isset($this->platformApplicationArn)) {
            $serializer->serializeString(self::$SCHEMA_PLATFORM_APPLICATION_ARN, $this->platformApplicationArn, 0);
        }
        if (isset($this->token)) {
            $serializer->serializeString(self::$SCHEMA_TOKEN, $this->token, 1);
        }
        if (isset($this->customUserData)) {
            $serializer->serializeString(self::$SCHEMA_CUSTOM_USER_DATA, $this->customUserData, 2);
        }
        if (isset($this->attributes)) {
            $serializer->serializeMap(self::$SCHEMA_ATTRIBUTES, $this->attributes, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->platformApplicationArn,
            1 => $this->token,
            2 => $this->customUserData,
            3 => $this->attributes,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->platformApplicationArn,
            $this->token,
            $this->customUserData,
            $this->attributes
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
