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

final class GetFederationTokenRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sts#GetFederationTokenRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NAME;
    private static Schema $SCHEMA_POLICY;
    private static Schema $SCHEMA_POLICY_ARNS;
    private static Schema $SCHEMA_DURATION_SECONDS;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_MINIMUM_SESSION_TOKEN_SIZE;

    /**
     * @param ?string $name The name of the federated user. The name is used as an identifier for the temporary security
     *        credentials (such as Bob). For example, you can reference the federated user name in a resource-based policy,
     * such as
     *        in an Amazon S3 bucket policy. The regex used to validate this parameter is a string of characters consisting
     * of
     *        upper- and lower-case alphanumeric characters with no spaces. You can also include underscores or any of the
     *        following characters: =,.@-
     * @param ?string $policy An IAM policy in JSON format that you want to use as an inline session policy. You must pass
     *        an inline or managed session policy to this operation. You can pass a single JSON policy document to use as an
     * inline
     *        session policy. You can also specify up to 10 managed policy Amazon Resource Names (ARNs) to use as managed
     * session
     *        policies. This parameter is optional. However, if you do not pass any session policies, then the resulting
     * federated
     *        user session has no permissions. When you pass session policies, the session permissions are the intersection
     * of the
     *        IAM user policies and the session policies that you pass. This gives you a way to further restrict the
     * permissions
     *        for a federated user. You cannot use session policies to grant more permissions than those that are defined in
     * the
     *        permissions policy of the IAM user. For more information, see Session Policies in the IAM User Guide. The
     * resulting
     *        credentials can be used to access a resource that has a resource-based policy. If that policy specifically
     * references
     *        the federated user session in the Principal element of the policy, the session has the permissions allowed by
     * the
     *        policy. These permissions are granted in addition to the permissions that are granted by the session policies.
     * The
     *        plaintext that you use for both inline and managed session policies can't exceed 2,048 characters. The JSON
     * policy
     *        characters can be any ASCII character from the space character to the end of the valid character list (\u0020
     * through
     *        \u00FF). It can also include the tab (\u0009), linefeed (\u000A), and carriage return (\u000D) characters.
     * @param list<\Aws\Services\Sts\Shape\PolicyDescriptorType>|null $policyArns
     * @param ?int $durationSeconds The duration, in seconds, that the session should last. Acceptable durations for
     *        federation sessions range from 900 seconds (15 minutes) to 129,600 seconds (36 hours), with 43,200 seconds (12
     * hours)
     *        as the default. Sessions obtained using root user credentials are restricted to a maximum of 3,600 seconds
     * (one
     *        hour). If the specified duration is longer than one hour, the session obtained by using root user credentials
     *        defaults to one hour.
     * @param list<\Aws\Services\Sts\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $name = null,
        public readonly ?string $policy = null,
        public readonly ?array $policyArns = null,
        public readonly ?int $durationSeconds = null,
        public readonly ?array $tags = null,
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
        $s = Schemas::getFederationTokenRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NAME = $m[0];
        self::$SCHEMA_POLICY = $m[1];
        self::$SCHEMA_POLICY_ARNS = $m[2];
        self::$SCHEMA_DURATION_SECONDS = $m[3];
        self::$SCHEMA_TAGS = $m[4];
        self::$SCHEMA_MINIMUM_SESSION_TOKEN_SIZE = $m[5];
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
        if (isset($this->name)) {
            $serializer->serializeString(self::$SCHEMA_NAME, $this->name, 0);
        }
        if (isset($this->policy)) {
            $serializer->serializeString(self::$SCHEMA_POLICY, $this->policy, 1);
        }
        if (isset($this->policyArns)) {
            $serializer->serializeList(self::$SCHEMA_POLICY_ARNS, $this->policyArns, 2);
        }
        if (isset($this->durationSeconds)) {
            $serializer->serializeInteger(self::$SCHEMA_DURATION_SECONDS, $this->durationSeconds, 3);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 4);
        }
        if (isset($this->minimumSessionTokenSize)) {
            $serializer->serializeInteger(self::$SCHEMA_MINIMUM_SESSION_TOKEN_SIZE, $this->minimumSessionTokenSize, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->name,
            1 => $this->policy,
            2 => $this->policyArns,
            3 => $this->durationSeconds,
            4 => $this->tags,
            5 => $this->minimumSessionTokenSize,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->name,
            $this->policy,
            $this->policyArns,
            $this->durationSeconds,
            $this->tags,
            $this->minimumSessionTokenSize
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
