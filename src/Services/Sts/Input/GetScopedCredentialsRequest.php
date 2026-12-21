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

final class GetScopedCredentialsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sts#GetScopedCredentialsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_POLICY;
    private static Schema $SCHEMA_DURATION_SECONDS;
    private static Schema $SCHEMA_MINIMUM_SESSION_TOKEN_SIZE;
    private static Schema $SCHEMA_SCOPED_SESSION_DESCRIPTION;

    /**
     * @param ?string $policy An IAM policy in JSON format that you want to use as a scope down policy. A request must
     *        provide at least one of Policy or DurationSeconds. Both parameters are optional individually, but you must
     * specify at
     *        least one of them. The resulting session's permissions are the intersection of the calling session's existing
     *        permissions and this scope down policy. You cannot use this scope down policy to grant more permissions than
     * the
     *        calling session already has. The plaintext of the scope down policy cannot exceed 2,048 characters. The JSON
     * policy
     *        characters can be any ASCII character from the space character to the end of the valid character list (\u0020
     * through
     *        \u00FF). It can also include the tab (\u0009), linefeed (\u000A), and carriage return (\u000D) characters. If
     * the
     *        session token exceeds the maximum allowed size, GetScopedCredentials returns a PackedPolicyTooLarge error.
     * Reduce the
     *        size of the scope down policy and try again. If the document is not valid IAM policy JSON,
     * GetScopedCredentials
     *        returns a MalformedPolicyDocument error. Correct the policy document and try again.
     * @param ?int $durationSeconds The duration, in seconds, of the resulting scoped down credentials. The value can range
     *        from 1 second to 129,600 seconds (36 hours). If you do not specify this value, the scoped down credentials
     * will
     *        inherit the calling session's expiration time.
     * @param ?string $scopedSessionDescription A caller-supplied description of the scoped session. The value cannot exceed
     *        256 characters. This description is logged to CloudTrail for the request, so you can use it to record the
     * purpose of
     *        the scoped session.
     */
    public function __construct(
        public readonly ?string $policy = null,
        public readonly ?int $durationSeconds = null,
        public readonly ?int $minimumSessionTokenSize = null,
        public readonly ?string $scopedSessionDescription = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getScopedCredentialsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_POLICY = $m[0];
        self::$SCHEMA_DURATION_SECONDS = $m[1];
        self::$SCHEMA_MINIMUM_SESSION_TOKEN_SIZE = $m[2];
        self::$SCHEMA_SCOPED_SESSION_DESCRIPTION = $m[3];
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
        if (isset($this->policy)) {
            $serializer->serializeString(self::$SCHEMA_POLICY, $this->policy, 0);
        }
        if (isset($this->durationSeconds)) {
            $serializer->serializeInteger(self::$SCHEMA_DURATION_SECONDS, $this->durationSeconds, 1);
        }
        if (isset($this->minimumSessionTokenSize)) {
            $serializer->serializeInteger(self::$SCHEMA_MINIMUM_SESSION_TOKEN_SIZE, $this->minimumSessionTokenSize, 2);
        }
        if (isset($this->scopedSessionDescription)) {
            $serializer->serializeString(self::$SCHEMA_SCOPED_SESSION_DESCRIPTION, $this->scopedSessionDescription, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->policy,
            1 => $this->durationSeconds,
            2 => $this->minimumSessionTokenSize,
            3 => $this->scopedSessionDescription,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->policy,
            $this->durationSeconds,
            $this->minimumSessionTokenSize,
            $this->scopedSessionDescription
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
