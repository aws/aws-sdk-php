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
 * Contains the certificate authority of an X.509 outbound signer, as you specify it on the
 * CreateWorkloadIdentityProviderOutboundSigner, UpdateWorkloadIdentityProviderOutboundSigner and
 * DeleteWorkloadIdentityProviderOutboundSigner operations. This data type is a union, and X509 is its only member.
 * There is no JWT member, because IAM manages JWT signing keys itself.
 */
abstract readonly class WorkloadIdentityOutboundSignerConfiguration implements UnionInterface
{
    public const SHAPE_ID = 'com.amazonaws.iam#WorkloadIdentityOutboundSignerConfiguration';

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
     * <p>The Amazon Web Services Private CA certificate authority of the X.509 signer.</p>
     */
    public static function x509(WorkloadIdentityPrivateCa $value): self
    {
        return new WorkloadIdentityOutboundSignerConfigurationX509($value);
    }

    /**
     * Create an unknown variant for forward-compatibility.
     */
    public static function unknown(string $tag, mixed $value): self
    {
        return new WorkloadIdentityOutboundSignerConfigurationUnknown($tag, $value);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        return Schemas::workloadIdentityOutboundSignerConfiguration();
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
            'X509' => new WorkloadIdentityOutboundSignerConfigurationX509($value instanceof WorkloadIdentityPrivateCa ? $value : ArrayShapeSerializer::fromArray(WorkloadIdentityPrivateCa::class, $value)),
            default => new WorkloadIdentityOutboundSignerConfigurationUnknown($tag, $value),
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
            0 => new WorkloadIdentityOutboundSignerConfigurationX509($value instanceof WorkloadIdentityPrivateCa ? $value : ArrayShapeSerializer::fromArray(WorkloadIdentityPrivateCa::class, $value)),
            default => throw new \InvalidArgumentException('Unknown WorkloadIdentityOutboundSignerConfiguration variant index: ' . $index),
        };
    }
}
