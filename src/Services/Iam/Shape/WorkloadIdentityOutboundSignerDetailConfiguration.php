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
 * Contains the authority of a listed outbound signer. This data type is a union: only one member is set, and SignerType
 * on the enclosing WorkloadIdentityOutboundSignerSummary says which one.
 */
abstract readonly class WorkloadIdentityOutboundSignerDetailConfiguration implements UnionInterface
{
    public const SHAPE_ID = 'com.amazonaws.iam#WorkloadIdentityOutboundSignerDetailConfiguration';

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
     * <p>The Amazon Web Services Private CA certificate authority of the signer. Set when
           
     * <code>SignerType</code> is <code>X509</code>.</p>
     */
    public static function x509(WorkloadIdentityPrivateCa $value): self
    {
        return new WorkloadIdentityOutboundSignerDetailConfigurationX509($value);
    }

    /**
     * <p>The IAM-managed signing key of the signer. Set when <code>SignerType</code> is
            <code>JWT</code>.</p>
     */
    public static function jwt(WorkloadIdentityJwtSignerConfiguration $value): self
    {
        return new WorkloadIdentityOutboundSignerDetailConfigurationJwt($value);
    }

    /**
     * Create an unknown variant for forward-compatibility.
     */
    public static function unknown(string $tag, mixed $value): self
    {
        return new WorkloadIdentityOutboundSignerDetailConfigurationUnknown($tag, $value);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        return Schemas::workloadIdentityOutboundSignerDetailConfiguration();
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
            'X509' => new WorkloadIdentityOutboundSignerDetailConfigurationX509($value instanceof WorkloadIdentityPrivateCa ? $value : ArrayShapeSerializer::fromArray(WorkloadIdentityPrivateCa::class, $value)),
            'Jwt' => new WorkloadIdentityOutboundSignerDetailConfigurationJwt($value instanceof WorkloadIdentityJwtSignerConfiguration ? $value : ArrayShapeSerializer::fromArray(WorkloadIdentityJwtSignerConfiguration::class, $value)),
            default => new WorkloadIdentityOutboundSignerDetailConfigurationUnknown($tag, $value),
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
            0 => new WorkloadIdentityOutboundSignerDetailConfigurationX509($value instanceof WorkloadIdentityPrivateCa ? $value : ArrayShapeSerializer::fromArray(WorkloadIdentityPrivateCa::class, $value)),
            1 => new WorkloadIdentityOutboundSignerDetailConfigurationJwt($value instanceof WorkloadIdentityJwtSignerConfiguration ? $value : ArrayShapeSerializer::fromArray(WorkloadIdentityJwtSignerConfiguration::class, $value)),
            default => throw new \InvalidArgumentException('Unknown WorkloadIdentityOutboundSignerDetailConfiguration variant index: ' . $index),
        };
    }
}
