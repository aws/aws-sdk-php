<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\SensitiveStringableTrait;
use Smithy\Core\Shape\ShapeType;
use Smithy\Core\Shape\UnionInterface;
use Smithy\Core\Shape\Utils\ArrayShapeSerializer;

/**
 * An expression on one contact attribute. This is a union type, so you specify exactly one of its members. Every
 * Operator value except NOT_EXISTS matches only contacts that have the attribute. This includes NOT_EQUALS,
 * NOT_CONTAINS, and IS_FALSE. To also match contacts that don't have the attribute, add an ExistenceExpression whose
 * Operator is NOT_EXISTS to the same filter group, and set the LogicalOperator of the filter group to OR. Amazon SES
 * API v2 rejects the request with a BadRequestException, and returns no contacts, if an expression names one of the
 * following attributes: An attribute that isn't in the contact attributes schema of the contact list. If the contact
 * list has no schema, this applies to every attribute. An attribute whose status is PENDING. An attribute whose type in
 * the schema doesn't match the type of the expression. An ExistenceExpression accepts an attribute of any type. An
 * attribute name that starts with ses: is an Amazon SES attribute, and the preceding schema rules don't apply to it.
 * The name must be a supported Amazon SES attribute, the expression must match the type of that attribute unless it is
 * an ExistenceExpression, and the attribute must support the Operator value. Otherwise, Amazon SES API v2 rejects the
 * request with a BadRequestException.
 */
abstract readonly class ContactAttributeExpression implements UnionInterface, JsonSerializable
{
    use SensitiveStringableTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#ContactAttributeExpression';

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
     * <p>An expression on an attribute of type <code>STRING</code>.</p>
     */
    public static function stringExpression(ContactAttributeStringExpression $value): self
    {
        return new ContactAttributeExpressionStringExpression($value);
    }

    /**
     * <p>An expression on an attribute of type <code>NUMBER</code>.</p>
     */
    public static function numberExpression(ContactAttributeNumberExpression $value): self
    {
        return new ContactAttributeExpressionNumberExpression($value);
    }

    /**
     * <p>An expression on an attribute of type <code>BOOLEAN</code>.</p>
     */
    public static function booleanExpression(ContactAttributeBooleanExpression $value): self
    {
        return new ContactAttributeExpressionBooleanExpression($value);
    }

    /**
     * <p>An expression on an attribute of type <code>DATE</code>.</p>
     */
    public static function dateExpression(ContactAttributeDateExpression $value): self
    {
        return new ContactAttributeExpressionDateExpression($value);
    }

    /**
     * <p>An expression that tests whether a contact has an attribute, for an attribute of any
            type.</p>
     */
    public static function existenceExpression(ContactAttributeExistenceExpression $value): self
    {
        return new ContactAttributeExpressionExistenceExpression($value);
    }

    /**
     * Create an unknown variant for forward-compatibility.
     */
    public static function unknown(string $tag, mixed $value): self
    {
        return new ContactAttributeExpressionUnknown($tag, $value);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        return Schemas::contactAttributeExpression();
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
            'StringExpression' => new ContactAttributeExpressionStringExpression($value instanceof ContactAttributeStringExpression ? $value : ArrayShapeSerializer::fromArray(ContactAttributeStringExpression::class, $value)),
            'NumberExpression' => new ContactAttributeExpressionNumberExpression($value instanceof ContactAttributeNumberExpression ? $value : ArrayShapeSerializer::fromArray(ContactAttributeNumberExpression::class, $value)),
            'BooleanExpression' => new ContactAttributeExpressionBooleanExpression($value instanceof ContactAttributeBooleanExpression ? $value : ArrayShapeSerializer::fromArray(ContactAttributeBooleanExpression::class, $value)),
            'DateExpression' => new ContactAttributeExpressionDateExpression($value instanceof ContactAttributeDateExpression ? $value : ArrayShapeSerializer::fromArray(ContactAttributeDateExpression::class, $value)),
            'ExistenceExpression' => new ContactAttributeExpressionExistenceExpression($value instanceof ContactAttributeExistenceExpression ? $value : ArrayShapeSerializer::fromArray(ContactAttributeExistenceExpression::class, $value)),
            default => new ContactAttributeExpressionUnknown($tag, $value),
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
            0 => new ContactAttributeExpressionStringExpression($value instanceof ContactAttributeStringExpression ? $value : ArrayShapeSerializer::fromArray(ContactAttributeStringExpression::class, $value)),
            1 => new ContactAttributeExpressionNumberExpression($value instanceof ContactAttributeNumberExpression ? $value : ArrayShapeSerializer::fromArray(ContactAttributeNumberExpression::class, $value)),
            2 => new ContactAttributeExpressionBooleanExpression($value instanceof ContactAttributeBooleanExpression ? $value : ArrayShapeSerializer::fromArray(ContactAttributeBooleanExpression::class, $value)),
            3 => new ContactAttributeExpressionDateExpression($value instanceof ContactAttributeDateExpression ? $value : ArrayShapeSerializer::fromArray(ContactAttributeDateExpression::class, $value)),
            4 => new ContactAttributeExpressionExistenceExpression($value instanceof ContactAttributeExistenceExpression ? $value : ArrayShapeSerializer::fromArray(ContactAttributeExistenceExpression::class, $value)),
            default => throw new \InvalidArgumentException('Unknown ContactAttributeExpression variant index: ' . $index),
        };
    }
}
