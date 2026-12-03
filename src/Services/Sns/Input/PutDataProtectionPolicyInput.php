<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sns\Input;

use Aws\Services\Sns\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class PutDataProtectionPolicyInput implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sns#PutDataProtectionPolicyInput';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RESOURCE_ARN;
    private static Schema $SCHEMA_DATA_PROTECTION_POLICY;

    /**
     * @param ?string $resourceArn The ARN of the topic whose DataProtectionPolicy you want to add or update. For more
     *        information about ARNs, see Amazon Resource Names (ARNs) in the Amazon Web Services General Reference.
     * @param ?string $dataProtectionPolicy The JSON serialization of the topic's DataProtectionPolicy. The
     *        DataProtectionPolicy must be in JSON string format. Length Constraints: Maximum length of 30,720.
     */
    public function __construct(
        public readonly ?string $resourceArn = null,
        public readonly ?string $dataProtectionPolicy = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::putDataProtectionPolicyInput();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RESOURCE_ARN = $m[0];
        self::$SCHEMA_DATA_PROTECTION_POLICY = $m[1];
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
        if (isset($this->dataProtectionPolicy)) {
            $serializer->serializeString(self::$SCHEMA_DATA_PROTECTION_POLICY, $this->dataProtectionPolicy, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->resourceArn,
            1 => $this->dataProtectionPolicy,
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
            $this->dataProtectionPolicy
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
