<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Describes the reason for an application status check result.
 */
final class ApplicationStatusReason implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ApplicationStatusReason';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CODE;
    private static Schema $SCHEMA_STATUS_CODE;
    private static Schema $SCHEMA_PROTOCOL;

    /**
     * @param ?string $code The reason code for the application status check result. Possible values: ResponseCodeMatched
     *        – The HTTP status code returned by the health check matched the configured StatusCodeMatcher.
     * ResponseCodeMismatch
     *        – The HTTP status code returned by the health check did not match the configured StatusCodeMatcher.
     *        ConnectionTimeout – The connection to the target timed out. ResponseTimeout – The health check timed out
     * while
     *        waiting for a response from the target. ConnectionRefused – The target refused the health check connection.
     *        ConnectionReset – The target reset the health check connection before returning a response. Current health
     * check
     *        results use the values in the preceding list. Legacy results that do not contain structured reason metadata
     * can
     *        instead contain a producer error type, such as Http Status Code or HttpConnectTimeoutException. For
     *        ResponseCodeMatched and ResponseCodeMismatch, the statusCode field contains the returned HTTP status code. The
     *        protocol field contains the protocol used for the health check.
     * @param ?int $statusCode The HTTP status code returned by the health check.
     * @param ?string $protocol The protocol used for the health check. Possible values: HTTP and HTTPS.
     */
    public function __construct(
        public readonly ?string $code = null,
        public readonly ?int $statusCode = null,
        public readonly ?string $protocol = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::applicationStatusReason();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CODE = $m[0];
        self::$SCHEMA_STATUS_CODE = $m[1];
        self::$SCHEMA_PROTOCOL = $m[2];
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
        if (isset($this->code)) {
            $serializer->serializeString(self::$SCHEMA_CODE, $this->code, 0);
        }
        if (isset($this->statusCode)) {
            $serializer->serializeInteger(self::$SCHEMA_STATUS_CODE, $this->statusCode, 1);
        }
        if (isset($this->protocol)) {
            $serializer->serializeString(self::$SCHEMA_PROTOCOL, $this->protocol, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->code,
            1 => $this->statusCode,
            2 => $this->protocol,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->code,
            $this->statusCode,
            $this->protocol
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
