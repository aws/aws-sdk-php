<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Input;

use Aws\Services\Sts\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class GetSessionTokenRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sts#GetSessionTokenRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DURATION_SECONDS;
    private static Schema $SCHEMA_SERIAL_NUMBER;
    private static Schema $SCHEMA_TOKEN_CODE;
    private static Schema $SCHEMA_MINIMUM_SESSION_TOKEN_SIZE;

    /**
     * @param ?int $durationSeconds The duration, in seconds, that the credentials should remain valid. Acceptable durations
     *        for IAM user sessions range from 900 seconds (15 minutes) to 129,600 seconds (36 hours), with 43,200 seconds
     * (12
     *        hours) as the default. Sessions for Amazon Web Services account owners are restricted to a maximum of 3,600
     * seconds
     *        (one hour). If the duration is longer than one hour, the session for Amazon Web Services account owners
     * defaults to
     *        one hour.
     * @param ?string $serialNumber The identification number of the MFA device that is associated with the IAM user who is
     *        making the GetSessionToken call. Specify this value if the IAM user has a policy that requires MFA
     * authentication.
     *        The value is either the serial number for a hardware device (such as GAHT12345678) or an Amazon Resource Name
     * (ARN)
     *        for a virtual device (such as arn:aws:iam::123456789012:mfa/user). You can find the device for an IAM user by
     * going
     *        to the Amazon Web Services Management Console and viewing the user's security credentials. The regex used to
     * validate
     *        this parameter is a string of characters consisting of upper- and lower-case alphanumeric characters with no
     * spaces.
     *        You can also include underscores or any of the following characters: =,.@:/-
     * @param ?string $tokenCode The value provided by the MFA device, if MFA is required. If any policy requires the IAM
     *        user to submit an MFA code, specify this value. If MFA authentication is required, the user must provide a
     * code when
     *        requesting a set of temporary security credentials. A user who fails to provide the code receives an "access
     * denied"
     *        response when requesting resources that require MFA authentication. The format for this parameter, as
     * described by
     *        its regex pattern, is a sequence of six numeric digits.
     */
    public function __construct(
        public readonly ?int $durationSeconds = null,
        public readonly ?string $serialNumber = null,
        public readonly ?string $tokenCode = null,
        public readonly ?int $minimumSessionTokenSize = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getSessionTokenRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DURATION_SECONDS = $m[0];
        self::$SCHEMA_SERIAL_NUMBER = $m[1];
        self::$SCHEMA_TOKEN_CODE = $m[2];
        self::$SCHEMA_MINIMUM_SESSION_TOKEN_SIZE = $m[3];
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
        if (isset($this->durationSeconds)) {
            $serializer->serializeInteger(self::$SCHEMA_DURATION_SECONDS, $this->durationSeconds, 0);
        }
        if (isset($this->serialNumber)) {
            $serializer->serializeString(self::$SCHEMA_SERIAL_NUMBER, $this->serialNumber, 1);
        }
        if (isset($this->tokenCode)) {
            $serializer->serializeString(self::$SCHEMA_TOKEN_CODE, $this->tokenCode, 2);
        }
        if (isset($this->minimumSessionTokenSize)) {
            $serializer->serializeInteger(self::$SCHEMA_MINIMUM_SESSION_TOKEN_SIZE, $this->minimumSessionTokenSize, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->durationSeconds,
            1 => $this->serialNumber,
            2 => $this->tokenCode,
            3 => $this->minimumSessionTokenSize,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->durationSeconds,
            $this->serialNumber,
            $this->tokenCode,
            $this->minimumSessionTokenSize
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
