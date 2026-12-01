<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sso\Shape;

use Aws\Services\Sso\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Provides information about your AWS account.
 */
final class AccountInfo implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sso#AccountInfo';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ACCOUNT_ID;
    private static Schema $SCHEMA_ACCOUNT_NAME;
    private static Schema $SCHEMA_EMAIL_ADDRESS;

    /**
     * @param ?string $accountId The identifier of the AWS account that is assigned to the user.
     * @param ?string $accountName The display name of the AWS account that is assigned to the user.
     * @param ?string $emailAddress The email address of the AWS account that is assigned to the user.
     */
    public function __construct(
        public readonly ?string $accountId = null,
        public readonly ?string $accountName = null,
        public readonly ?string $emailAddress = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::accountInfo();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ACCOUNT_ID = $m[0];
        self::$SCHEMA_ACCOUNT_NAME = $m[1];
        self::$SCHEMA_EMAIL_ADDRESS = $m[2];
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
        if (isset($this->accountId)) {
            $serializer->serializeString(self::$SCHEMA_ACCOUNT_ID, $this->accountId, 0);
        }
        if (isset($this->accountName)) {
            $serializer->serializeString(self::$SCHEMA_ACCOUNT_NAME, $this->accountName, 1);
        }
        if (isset($this->emailAddress)) {
            $serializer->serializeString(self::$SCHEMA_EMAIL_ADDRESS, $this->emailAddress, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->accountId,
            1 => $this->accountName,
            2 => $this->emailAddress,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->accountId,
            $this->accountName,
            $this->emailAddress
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
