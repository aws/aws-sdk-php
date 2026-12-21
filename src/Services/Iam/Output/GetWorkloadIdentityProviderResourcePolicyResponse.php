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
 * Contains the response to a successful GetWorkloadIdentityProviderResourcePolicy request.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class GetWorkloadIdentityProviderResourcePolicyResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#GetWorkloadIdentityProviderResourcePolicyResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ARN;
    private static Schema $SCHEMA_POLICY_DOCUMENT;

    /**
     * @param ?string $arn The provider's Amazon Resource Name (ARN). Note that this element is named Arn, not
     *        WorkloadIdentityProviderArn as on the request.
     * @param ?string $policyDocument The resource policy attached to the provider, returned exactly as stored.
     */
    public function __construct(
        public readonly ?string $arn = null,
        public readonly ?string $policyDocument = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getWorkloadIdentityProviderResourcePolicyResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ARN = $m[0];
        self::$SCHEMA_POLICY_DOCUMENT = $m[1];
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
        if (isset($this->arn)) {
            $serializer->serializeString(self::$SCHEMA_ARN, $this->arn, 0);
        }
        if (isset($this->policyDocument)) {
            $serializer->serializeString(self::$SCHEMA_POLICY_DOCUMENT, $this->policyDocument, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->arn,
            1 => $this->policyDocument,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->arn,
            $this->policyDocument
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
