<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Contains the CPU configuration options for a Dedicated Host allocation request. Options include AMD Secure Encrypted
 * Virtualization-Secure Nested Paging (AMD SEV-SNP) settings.
 */
final class HostCpuOptionsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#HostCpuOptionsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_AMD_SEV_SNP;

    public readonly ?AmdSevSnp $amdSevSnp;

    /**
     * @param ?AmdSevSnp $amdSevSnp Specifies whether AMD Secure Encrypted Virtualization-Secure Nested Paging (AMD SEV-SNP)
     *        is enabled or disabled for the Dedicated Host. If you don't specify a value, AMD SEV-SNP is disabled.
     */
    public function __construct(
        AmdSevSnp|string|null $amdSevSnp = null
    ) {
        $this->amdSevSnp = $amdSevSnp === null || $amdSevSnp instanceof AmdSevSnp ? $amdSevSnp : AmdSevSnp::fromValue($amdSevSnp);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::hostCpuOptionsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_AMD_SEV_SNP = $m[0];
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
        if (isset($this->amdSevSnp)) {
            $serializer->serializeString(self::$SCHEMA_AMD_SEV_SNP, $this->amdSevSnp->value, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->amdSevSnp,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->amdSevSnp
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
