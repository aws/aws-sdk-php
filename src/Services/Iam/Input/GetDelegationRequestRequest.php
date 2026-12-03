<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Input;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class GetDelegationRequestRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#GetDelegationRequestRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DELEGATION_REQUEST_ID;
    private static Schema $SCHEMA_DELEGATION_PERMISSION_CHECK;

    /**
     * @param ?string $delegationRequestId The unique identifier of the delegation request to retrieve.
     * @param ?bool $delegationPermissionCheck Specifies whether to perform a permission check for the delegation request.
     *        If set to true, the GetDelegationRequest API call will start a permission check process. This process
     * calculates
     *        whether the caller has sufficient permissions to cover the asks from this delegation request. Setting this
     * parameter
     *        to true does not guarantee an answer in the response. See the PermissionCheckStatus and the
     * PermissionCheckResult
     *        response attributes for further details.
     */
    public function __construct(
        public readonly ?string $delegationRequestId = null,
        public readonly ?bool $delegationPermissionCheck = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getDelegationRequestRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DELEGATION_REQUEST_ID = $m[0];
        self::$SCHEMA_DELEGATION_PERMISSION_CHECK = $m[1];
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
        if (isset($this->delegationRequestId)) {
            $serializer->serializeString(self::$SCHEMA_DELEGATION_REQUEST_ID, $this->delegationRequestId, 0);
        }
        if (isset($this->delegationPermissionCheck)) {
            $serializer->serializeBoolean(self::$SCHEMA_DELEGATION_PERMISSION_CHECK, $this->delegationPermissionCheck, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->delegationRequestId,
            1 => $this->delegationPermissionCheck,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->delegationRequestId,
            $this->delegationPermissionCheck
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
