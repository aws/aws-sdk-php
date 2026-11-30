<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Input;

use Aws\Services\Sts\Schemas;
use Aws\Services\Sts\Shape\PolicyDescriptorType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class AssumeRootRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sts#AssumeRootRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TARGET_PRINCIPAL;
    private static Schema $SCHEMA_TASK_POLICY_ARN;
    private static Schema $SCHEMA_DURATION_SECONDS;
    private static Schema $SCHEMA_MINIMUM_SESSION_TOKEN_SIZE;

    /**
     * @param ?string $targetPrincipal The member account principal ARN or account ID.
     * @param ?PolicyDescriptorType $taskPolicyArn The identity based policy that scopes the session to the privileged tasks
     *        that can be performed. You must use one of following Amazon Web Services managed policies to scope root
     * session
     *        actions: IAMAuditRootUserCredentials IAMCreateRootUserPassword IAMDeleteRootUserCredentials
     * S3UnlockBucketPolicy
     *        SQSUnlockQueuePolicy
     * @param ?int $durationSeconds The duration, in seconds, of the privileged session. The value can range from 0 seconds
     *        up to the maximum session duration of 900 seconds (15 minutes). If you specify a value higher than this
     * setting, the
     *        operation fails. By default, the value is set to 900 seconds.
     */
    public function __construct(
        public readonly ?string $targetPrincipal = null,
        public readonly ?PolicyDescriptorType $taskPolicyArn = null,
        public readonly ?int $durationSeconds = null,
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
        $s = Schemas::assumeRootRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TARGET_PRINCIPAL = $m[0];
        self::$SCHEMA_TASK_POLICY_ARN = $m[1];
        self::$SCHEMA_DURATION_SECONDS = $m[2];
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
        if (isset($this->targetPrincipal)) {
            $serializer->serializeString(self::$SCHEMA_TARGET_PRINCIPAL, $this->targetPrincipal, 0);
        }
        if (isset($this->taskPolicyArn)) {
            $serializer->serializeStruct(self::$SCHEMA_TASK_POLICY_ARN, $this->taskPolicyArn, 1);
        }
        if (isset($this->durationSeconds)) {
            $serializer->serializeInteger(self::$SCHEMA_DURATION_SECONDS, $this->durationSeconds, 2);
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
            0 => $this->targetPrincipal,
            1 => $this->taskPolicyArn,
            2 => $this->durationSeconds,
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
            $this->targetPrincipal,
            $this->taskPolicyArn,
            $this->durationSeconds,
            $this->minimumSessionTokenSize
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
