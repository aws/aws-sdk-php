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

final class GetContextKeysForPrincipalPolicyRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#GetContextKeysForPrincipalPolicyRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_POLICY_SOURCE_ARN;
    private static Schema $SCHEMA_POLICY_INPUT_LIST;

    /**
     * @param ?string $policySourceArn The ARN of a user, group, or role whose policies contain the context keys that you
     *        want listed. If you specify a user, the list includes context keys that are found in all policies that are
     * attached
     *        to the user. The list also includes all groups that the user is a member of. If you pick a group or a role,
     * then it
     *        includes only those context keys that are found in policies attached to that entity. Note that all parameters
     * are
     *        shown in unencoded form here for clarity, but must be URL encoded to be included as a part of a real HTML
     * request.
     *        For more information about ARNs, see Amazon Resource Names (ARNs) in the Amazon Web Services General
     * Reference.
     * @param list<string>|null $policyInputList
     */
    public function __construct(
        public readonly ?string $policySourceArn = null,
        public readonly ?array $policyInputList = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getContextKeysForPrincipalPolicyRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_POLICY_SOURCE_ARN = $m[0];
        self::$SCHEMA_POLICY_INPUT_LIST = $m[1];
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
        if (isset($this->policySourceArn)) {
            $serializer->serializeString(self::$SCHEMA_POLICY_SOURCE_ARN, $this->policySourceArn, 0);
        }
        if (isset($this->policyInputList)) {
            $serializer->serializeList(self::$SCHEMA_POLICY_INPUT_LIST, $this->policyInputList, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->policySourceArn,
            1 => $this->policyInputList,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->policySourceArn,
            $this->policyInputList
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
