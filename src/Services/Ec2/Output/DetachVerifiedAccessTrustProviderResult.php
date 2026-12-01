<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\VerifiedAccessInstance;
use Aws\Services\Ec2\Shape\VerifiedAccessTrustProvider;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class DetachVerifiedAccessTrustProviderResult implements
    SerializableStructInterface,
    \ArrayAccess,
    JsonSerializable
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DetachVerifiedAccessTrustProviderResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VERIFIED_ACCESS_TRUST_PROVIDER;
    private static Schema $SCHEMA_VERIFIED_ACCESS_INSTANCE;

    /**
     * @param ?VerifiedAccessTrustProvider $verifiedAccessTrustProvider Details about the Verified Access trust provider.
     * @param ?VerifiedAccessInstance $verifiedAccessInstance Details about the Verified Access instance.
     */
    public function __construct(
        public readonly ?VerifiedAccessTrustProvider $verifiedAccessTrustProvider = null,
        public readonly ?VerifiedAccessInstance $verifiedAccessInstance = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::detachVerifiedAccessTrustProviderResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VERIFIED_ACCESS_TRUST_PROVIDER = $m[0];
        self::$SCHEMA_VERIFIED_ACCESS_INSTANCE = $m[1];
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
        if (isset($this->verifiedAccessTrustProvider)) {
            $serializer->serializeStruct(self::$SCHEMA_VERIFIED_ACCESS_TRUST_PROVIDER, $this->verifiedAccessTrustProvider, 0);
        }
        if (isset($this->verifiedAccessInstance)) {
            $serializer->serializeStruct(self::$SCHEMA_VERIFIED_ACCESS_INSTANCE, $this->verifiedAccessInstance, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->verifiedAccessTrustProvider,
            1 => $this->verifiedAccessInstance,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->verifiedAccessTrustProvider,
            $this->verifiedAccessInstance
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
