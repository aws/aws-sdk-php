<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Output;

use Aws\Services\Sts\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * Contains the response to a successful GetCallerIdentity request, including information about the entity making the
 * request.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class GetCallerIdentityResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sts#GetCallerIdentityResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_USER_ID;
    private static Schema $SCHEMA_ACCOUNT;
    private static Schema $SCHEMA_ARN;

    /**
     * @param ?string $userId The unique identifier of the calling entity. The exact value depends on the type of entity
     *        that is making the call. The values returned are those listed in the aws:userid column in the Principal table
     * found
     *        on the Policy Variables reference page in the IAM User Guide.
     * @param ?string $account The Amazon Web Services account ID number of the account that owns or contains the calling
     *        entity.
     * @param ?string $arn The Amazon Web Services ARN associated with the calling entity.
     */
    public function __construct(
        public readonly ?string $userId = null,
        public readonly ?string $account = null,
        public readonly ?string $arn = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getCallerIdentityResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_USER_ID = $m[0];
        self::$SCHEMA_ACCOUNT = $m[1];
        self::$SCHEMA_ARN = $m[2];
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
        if (isset($this->userId)) {
            $serializer->serializeString(self::$SCHEMA_USER_ID, $this->userId, 0);
        }
        if (isset($this->account)) {
            $serializer->serializeString(self::$SCHEMA_ACCOUNT, $this->account, 1);
        }
        if (isset($this->arn)) {
            $serializer->serializeString(self::$SCHEMA_ARN, $this->arn, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->userId,
            1 => $this->account,
            2 => $this->arn,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->userId,
            $this->account,
            $this->arn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
