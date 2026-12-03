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
 * Represents a request to create a sending authorization policy for an identity. Sending authorization is an Amazon SES
 * feature that enables you to authorize other senders to use your identities. For information, see the Amazon SES
 * Developer Guide.
 */
final class CreateEmailIdentityPolicyRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#CreateEmailIdentityPolicyRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_EMAIL_IDENTITY;
    private static Schema $SCHEMA_POLICY_NAME;
    private static Schema $SCHEMA_POLICY;

    /**
     * @param ?string $emailIdentity The email identity.
     * @param ?string $policyName The name of the policy. The policy name cannot exceed 64 characters and can only include
     *        alphanumeric characters, dashes, and underscores.
     * @param ?string $policy The text of the policy in JSON format. The policy cannot exceed 4 KB. For information about
     *        the syntax of sending authorization policies, see the Amazon SES Developer Guide.
     */
    public function __construct(
        public readonly ?string $emailIdentity = null,
        public readonly ?string $policyName = null,
        public readonly ?string $policy = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createEmailIdentityPolicyRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_EMAIL_IDENTITY = $m[0];
        self::$SCHEMA_POLICY_NAME = $m[1];
        self::$SCHEMA_POLICY = $m[2];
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
        if (isset($this->emailIdentity)) {
            $serializer->serializeString(self::$SCHEMA_EMAIL_IDENTITY, $this->emailIdentity, 0);
        }
        if (isset($this->policyName)) {
            $serializer->serializeString(self::$SCHEMA_POLICY_NAME, $this->policyName, 1);
        }
        if (isset($this->policy)) {
            $serializer->serializeString(self::$SCHEMA_POLICY, $this->policy, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->emailIdentity,
            1 => $this->policyName,
            2 => $this->policy,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->emailIdentity,
            $this->policyName,
            $this->policy
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
