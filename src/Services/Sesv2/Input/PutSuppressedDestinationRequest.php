<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\SuppressionListReason;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * A request to add an email destination to the suppression list for your account or for a specific tenant.
 */
final class PutSuppressedDestinationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#PutSuppressedDestinationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_EMAIL_ADDRESS;
    private static Schema $SCHEMA_REASON;
    private static Schema $SCHEMA_TENANT_NAME;

    public readonly ?SuppressionListReason $reason;

    /**
     * @param ?string $emailAddress The email address that should be added to the suppression list for your account or for
     *        the specified tenant.
     * @param ?SuppressionListReason $reason The factors that should cause the email address to be added to the suppression
     *        list for your account or for the specified tenant.
     * @param ?string $tenantName The name of the tenant whose suppression list you want to add the address to. If you omit
     *        this parameter, the address is added to the account-level suppression list.
     */
    public function __construct(
        public readonly ?string $emailAddress = null,
        SuppressionListReason|string|null $reason = null,
        public readonly ?string $tenantName = null
    ) {
        $this->reason = $reason === null || $reason instanceof SuppressionListReason ? $reason : SuppressionListReason::fromValue($reason);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::putSuppressedDestinationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_EMAIL_ADDRESS = $m[0];
        self::$SCHEMA_REASON = $m[1];
        self::$SCHEMA_TENANT_NAME = $m[2];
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
        if (isset($this->reason)) {
            $serializer->serializeString(self::$SCHEMA_REASON, $this->reason->value, 1);
        }
        if (isset($this->tenantName)) {
            $serializer->serializeString(self::$SCHEMA_TENANT_NAME, $this->tenantName, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->emailAddress,
            1 => $this->reason,
            2 => $this->tenantName,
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
            $this->reason,
            $this->tenantName
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
