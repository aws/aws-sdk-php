<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Input;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class PutResourcePolicyRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#PutResourcePolicyRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RESOURCE_ARN;
    private static Schema $SCHEMA_POLICY;
    private static Schema $SCHEMA_REVISION_ID;

    /**
     * @param ?string $resourceArn The Amazon Resource Name (ARN) of the Lambda resource you want to add the policy to. You
     *        can use a qualified or an unqualified ARN. The value must be a complete ARN, and the operation does not accept
     *        wildcard characters.
     * @param ?string $policy The policy document you want to add to your Lambda resource. This is formatted as a JSON
     *        string. For more information, see Working with resource-based policies in Lambda in the Lambda Developer
     * Guide.
     * @param ?string $revisionId The revision ID that the existing policy must match for the replacement to proceed. If the
     *        revision ID doesn't match, the operation fails with a PreconditionFailedException error. To retrieve the
     * current
     *        revision ID, use the GetResourcePolicy operation.
     */
    public function __construct(
        public readonly ?string $resourceArn = null,
        public readonly ?string $policy = null,
        public readonly ?string $revisionId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::putResourcePolicyRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RESOURCE_ARN = $m[0];
        self::$SCHEMA_POLICY = $m[1];
        self::$SCHEMA_REVISION_ID = $m[2];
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
        if (isset($this->resourceArn)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_ARN, $this->resourceArn, 0);
        }
        if (isset($this->policy)) {
            $serializer->serializeString(self::$SCHEMA_POLICY, $this->policy, 1);
        }
        if (isset($this->revisionId)) {
            $serializer->serializeString(self::$SCHEMA_REVISION_ID, $this->revisionId, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->resourceArn,
            1 => $this->policy,
            2 => $this->revisionId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->resourceArn,
            $this->policy,
            $this->revisionId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
