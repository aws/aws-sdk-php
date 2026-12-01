<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\VerifiedAccessSseSpecificationResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class ModifyVerifiedAccessEndpointPolicyResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyVerifiedAccessEndpointPolicyResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_POLICY_ENABLED;
    private static Schema $SCHEMA_POLICY_DOCUMENT;
    private static Schema $SCHEMA_SSE_SPECIFICATION;

    /**
     * @param ?bool $policyEnabled The status of the Verified Access policy.
     * @param ?string $policyDocument The Verified Access policy document.
     * @param ?VerifiedAccessSseSpecificationResponse $sseSpecification The options in use for server side encryption.
     */
    public function __construct(
        public readonly ?bool $policyEnabled = null,
        public readonly ?string $policyDocument = null,
        public readonly ?VerifiedAccessSseSpecificationResponse $sseSpecification = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyVerifiedAccessEndpointPolicyResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_POLICY_ENABLED = $m[0];
        self::$SCHEMA_POLICY_DOCUMENT = $m[1];
        self::$SCHEMA_SSE_SPECIFICATION = $m[2];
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
        if (isset($this->policyEnabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_POLICY_ENABLED, $this->policyEnabled, 0);
        }
        if (isset($this->policyDocument)) {
            $serializer->serializeString(self::$SCHEMA_POLICY_DOCUMENT, $this->policyDocument, 1);
        }
        if (isset($this->sseSpecification)) {
            $serializer->serializeStruct(self::$SCHEMA_SSE_SPECIFICATION, $this->sseSpecification, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->policyEnabled,
            1 => $this->policyDocument,
            2 => $this->sseSpecification,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->policyEnabled,
            $this->policyDocument,
            $this->sseSpecification
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
