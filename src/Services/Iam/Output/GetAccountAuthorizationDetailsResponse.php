<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Output;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * Contains the response to a successful GetAccountAuthorizationDetails request.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class GetAccountAuthorizationDetailsResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#GetAccountAuthorizationDetailsResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IS_TRUNCATED;
    private static Schema $SCHEMA_USER_DETAIL_LIST;
    private static Schema $SCHEMA_GROUP_DETAIL_LIST;
    private static Schema $SCHEMA_ROLE_DETAIL_LIST;
    private static Schema $SCHEMA_POLICIES;
    private static Schema $SCHEMA_MARKER;

    public readonly bool $isTruncated;

    /**
     * @param ?bool $isTruncated A flag that indicates whether there are more items to return. If your results were
     *        truncated, you can make a subsequent pagination request using the Marker request parameter to retrieve more
     * items.
     *        Note that IAM might return fewer than the MaxItems number of results even when there are more results
     * available. We
     *        recommend that you check IsTruncated after every call to ensure that you receive all your results.
     * @param list<\Aws\Services\Iam\Shape\UserDetail>|null $userDetailList
     * @param list<\Aws\Services\Iam\Shape\GroupDetail>|null $groupDetailList
     * @param list<\Aws\Services\Iam\Shape\RoleDetail>|null $roleDetailList
     * @param list<\Aws\Services\Iam\Shape\ManagedPolicyDetail>|null $policies
     * @param ?string $marker When IsTruncated is true, this element is present and contains the value to use for the Marker
     *        parameter in a subsequent pagination request.
     */
    public function __construct(
        ?bool $isTruncated = null,
        public readonly ?array $userDetailList = null,
        public readonly ?array $groupDetailList = null,
        public readonly ?array $roleDetailList = null,
        public readonly ?array $policies = null,
        public readonly ?string $marker = null
    ) {
        $this->isTruncated = $isTruncated ?? false;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getAccountAuthorizationDetailsResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IS_TRUNCATED = $m[0];
        self::$SCHEMA_USER_DETAIL_LIST = $m[1];
        self::$SCHEMA_GROUP_DETAIL_LIST = $m[2];
        self::$SCHEMA_ROLE_DETAIL_LIST = $m[3];
        self::$SCHEMA_POLICIES = $m[4];
        self::$SCHEMA_MARKER = $m[5];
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
        $serializer->serializeBoolean(self::$SCHEMA_IS_TRUNCATED, $this->isTruncated, 0);
        if (isset($this->userDetailList)) {
            $serializer->serializeList(self::$SCHEMA_USER_DETAIL_LIST, $this->userDetailList, 1);
        }
        if (isset($this->groupDetailList)) {
            $serializer->serializeList(self::$SCHEMA_GROUP_DETAIL_LIST, $this->groupDetailList, 2);
        }
        if (isset($this->roleDetailList)) {
            $serializer->serializeList(self::$SCHEMA_ROLE_DETAIL_LIST, $this->roleDetailList, 3);
        }
        if (isset($this->policies)) {
            $serializer->serializeList(self::$SCHEMA_POLICIES, $this->policies, 4);
        }
        if (isset($this->marker)) {
            $serializer->serializeString(self::$SCHEMA_MARKER, $this->marker, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->isTruncated,
            1 => $this->userDetailList,
            2 => $this->groupDetailList,
            3 => $this->roleDetailList,
            4 => $this->policies,
            5 => $this->marker,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->isTruncated,
            $this->userDetailList,
            $this->groupDetailList,
            $this->roleDetailList,
            $this->policies,
            $this->marker
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
