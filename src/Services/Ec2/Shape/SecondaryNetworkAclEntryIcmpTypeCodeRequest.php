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
 * Describes the ICMP type and code that a secondary network ACL entry applies to.
 */
final class SecondaryNetworkAclEntryIcmpTypeCodeRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SecondaryNetworkAclEntryIcmpTypeCodeRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CODE;
    private static Schema $SCHEMA_TYPE;

    /**
     * @param ?int $code The ICMP code. Specify -1 for all codes for the ICMP type, or a code from 0 to 255. Code is
     *        required when you specify IcmpTypeCode.
     * @param ?int $type The ICMP type. Specify -1 for all types, or a type from 0 to 255. Type is required when you specify
     *        IcmpTypeCode.
     */
    public function __construct(
        public readonly ?int $code = null,
        public readonly ?int $type = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::secondaryNetworkAclEntryIcmpTypeCodeRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CODE = $m[0];
        self::$SCHEMA_TYPE = $m[1];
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
        if (isset($this->code)) {
            $serializer->serializeInteger(self::$SCHEMA_CODE, $this->code, 0);
        }
        if (isset($this->type)) {
            $serializer->serializeInteger(self::$SCHEMA_TYPE, $this->type, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->code,
            1 => $this->type,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->code,
            $this->type
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
