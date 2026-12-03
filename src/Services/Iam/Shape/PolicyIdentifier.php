<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Shape;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ShapeType;
use Smithy\Core\Shape\UnionInterface;
use Smithy\Core\Shape\Utils\ArrayShapeSerializer;

/**
 * Identifies one or more policies as a union type. Specify exactly one of PolicyType, PolicyArn, or
 * InlinePolicyIdentifier to identify policies by their type, by Amazon Resource Name (ARN), or by the name of an inline
 * policy and the entity it is attached to.
 */
abstract readonly class PolicyIdentifier implements UnionInterface
{
    public const SHAPE_ID = 'com.amazonaws.iam#PolicyIdentifier';

    abstract public function getMemberIndex(): int;

    abstract public function tag(): string;

    abstract public function value(): mixed;

    /**
     * Serialize the shape to the desired wire format.
     *
     * @return void
     */
    public function serialize(ShapeSerializerInterface $serializer, int $idx): void
    {
        $serializer->serializeUnion(self::schema(), $this, $idx);
    }

    /**
     * <p>The policy type to identify. All policies of the specified type are matched.</p>
     */
    public static function policyType(PolicyIdentifierPolicyType $value): self
    {
        return new PolicyIdentifierPolicyTypeVariant($value);
    }

    /**
     * <p>The Amazon Resource Name (ARN) of an Amazon Web Services managed policy or a customer managed policy
         that
     * is attached to an IAM user, group, or role. Wildcard characters are supported in
         the resource name portion
     * of the ARN to match multiple managed policies: use at most one
         <code>*</code> (matches any sequence of
     * characters, including none), and any number of
         <code>?</code> (each matches exactly one character).</p>
    
     * <p>For more information about ARNs, see <a
     * href="https://docs.aws.amazon.com/general/latest/gr/aws-arns-and-namespaces.html">Amazon Resource Names (ARNs)</a> in
     * the <i>Amazon Web Services General Reference</i>.</p>
     */
    public static function policyArn(string $value): self
    {
        return new PolicyIdentifierPolicyArn($value);
    }

    /**
     * <p>An inline policy identifier consisting of a policy name and the entity it is attached
         to. Wildcard
     * characters (<code>*</code> and <code>?</code>) in the entity name can match
         multiple entities.</p>
     */
    public static function inlinePolicyIdentifier(InlinePolicyIdentifierType $value): self
    {
        return new PolicyIdentifierInlinePolicyIdentifier($value);
    }

    /**
     * Create an unknown variant for forward-compatibility.
     */
    public static function unknown(string $tag, mixed $value): self
    {
        return new PolicyIdentifierUnknown($tag, $value);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        return Schemas::policyIdentifier();
    }

    /**
     * Get the shape schema for this instance.
     */
    public function getSchema(): Schema
    {
        return self::schema();
    }


    /**
     * Create a union variant from a tag and value.
     *
     * @param string $tag The variant name
     * @param mixed $value The variant value
     * @return self
     */
    public static function create(string $tag, mixed $value): self
    {
        return match ($tag) {
            'PolicyType' => new PolicyIdentifierPolicyTypeVariant($value instanceof PolicyIdentifierPolicyType ? $value : PolicyIdentifierPolicyType::fromValue($value)),
            'PolicyArn' => new PolicyIdentifierPolicyArn($value),
            'InlinePolicyIdentifier' => new PolicyIdentifierInlinePolicyIdentifier($value instanceof InlinePolicyIdentifierType ? $value : ArrayShapeSerializer::fromArray(InlinePolicyIdentifierType::class, $value)),
            default => new PolicyIdentifierUnknown($tag, $value),
        };
    }

    /**
     * Create a known union variant from its schema member index.
     *
     * @param int $index The variant member index
     * @param mixed $value The variant value
     * @return self
     */
    public static function createByIndex(int $index, mixed $value): self
    {
        return match ($index) {
            0 => new PolicyIdentifierPolicyTypeVariant($value instanceof PolicyIdentifierPolicyType ? $value : PolicyIdentifierPolicyType::fromValue($value)),
            1 => new PolicyIdentifierPolicyArn($value),
            2 => new PolicyIdentifierInlinePolicyIdentifier($value instanceof InlinePolicyIdentifierType ? $value : ArrayShapeSerializer::fromArray(InlinePolicyIdentifierType::class, $value)),
            default => throw new \InvalidArgumentException('Unknown PolicyIdentifier variant index: ' . $index),
        };
    }
}
