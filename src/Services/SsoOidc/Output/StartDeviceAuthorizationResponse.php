<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\SsoOidc\Output;

use Aws\Services\SsoOidc\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class StartDeviceAuthorizationResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ssooidc#StartDeviceAuthorizationResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_EXPIRES_IN;
    private static Schema $SCHEMA_INTERVAL;
    private static Schema $SCHEMA_DEVICE_CODE;
    private static Schema $SCHEMA_USER_CODE;
    private static Schema $SCHEMA_VERIFICATION_URI;
    private static Schema $SCHEMA_VERIFICATION_URI_COMPLETE;

    public readonly int $expiresIn;
    public readonly int $interval;

    /**
     * @param ?int $expiresIn Indicates the number of seconds in which the verification code will become invalid.
     * @param ?int $interval Indicates the number of seconds the client must wait between attempts when polling for a
     *        session.
     * @param ?string $deviceCode The short-lived code that is used by the device when polling for a session token.
     * @param ?string $userCode A one-time user verification code. This is needed to authorize an in-use device.
     * @param ?string $verificationUri The URI of the verification page that takes the userCode to authorize the device.
     * @param ?string $verificationUriComplete An alternate URL that the client can use to automatically launch a browser.
     *        This process skips the manual step in which the user visits the verification page and enters their code.
     */
    public function __construct(
        ?int $expiresIn = null,
        ?int $interval = null,
        public readonly ?string $deviceCode = null,
        public readonly ?string $userCode = null,
        public readonly ?string $verificationUri = null,
        public readonly ?string $verificationUriComplete = null
    ) {
        $this->expiresIn = $expiresIn ?? 0;
        $this->interval = $interval ?? 0;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::startDeviceAuthorizationResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_EXPIRES_IN = $m[0];
        self::$SCHEMA_INTERVAL = $m[1];
        self::$SCHEMA_DEVICE_CODE = $m[2];
        self::$SCHEMA_USER_CODE = $m[3];
        self::$SCHEMA_VERIFICATION_URI = $m[4];
        self::$SCHEMA_VERIFICATION_URI_COMPLETE = $m[5];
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
        $serializer->serializeInteger(self::$SCHEMA_EXPIRES_IN, $this->expiresIn, 0);
        $serializer->serializeInteger(self::$SCHEMA_INTERVAL, $this->interval, 1);
        if (isset($this->deviceCode)) {
            $serializer->serializeString(self::$SCHEMA_DEVICE_CODE, $this->deviceCode, 2);
        }
        if (isset($this->userCode)) {
            $serializer->serializeString(self::$SCHEMA_USER_CODE, $this->userCode, 3);
        }
        if (isset($this->verificationUri)) {
            $serializer->serializeString(self::$SCHEMA_VERIFICATION_URI, $this->verificationUri, 4);
        }
        if (isset($this->verificationUriComplete)) {
            $serializer->serializeString(self::$SCHEMA_VERIFICATION_URI_COMPLETE, $this->verificationUriComplete, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->expiresIn,
            1 => $this->interval,
            2 => $this->deviceCode,
            3 => $this->userCode,
            4 => $this->verificationUri,
            5 => $this->verificationUriComplete,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->expiresIn,
            $this->interval,
            $this->deviceCode,
            $this->userCode,
            $this->verificationUri,
            $this->verificationUriComplete
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
