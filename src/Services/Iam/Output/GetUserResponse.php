<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Output;

use Aws\Services\Iam\Schemas;
use Aws\Services\Iam\Shape\User;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * Contains the response to a successful GetUser request.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class GetUserResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#GetUserResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_USER;

    /**
     * @param ?User $user A structure containing details about the IAM user. Due to a service issue, password last used data
     *        does not include password use from May 3, 2018 22:50 PDT to May 23, 2018 14:08 PDT. This affects last sign-in
     * dates
     *        shown in the IAM console and password last used dates in the IAM credential report, and returned by this
     * operation.
     *        If users signed in during the affected time, the password last used date that is returned is the date the user
     * last
     *        signed in before May 3, 2018. For users that signed in after May 23, 2018 14:08 PDT, the returned password
     * last used
     *        date is accurate. You can use password last used information to identify unused credentials for deletion. For
     *        example, you might delete users who did not sign in to Amazon Web Services in the last 90 days. In cases like
     * this,
     *        we recommend that you adjust your evaluation window to include dates after May 23, 2018. Alternatively, if
     * your users
     *        use access keys to access Amazon Web Services programmatically you can refer to access key last used
     * information
     *        because it is accurate for all dates.
     */
    public function __construct(
        public readonly ?User $user = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getUserResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_USER = $m[0];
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
        if (isset($this->user)) {
            $serializer->serializeStruct(self::$SCHEMA_USER, $this->user, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->user,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->user
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
