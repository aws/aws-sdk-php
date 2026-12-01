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
 * Describes a NAT gateway rule to apply to a transit gateway attachment. A NAT gateway rule translates source addresses
 * in the MatchSourceCidr range to the corresponding addresses in the NatCidr range.
 */
final class TransitGatewayNatRuleRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayNatRuleRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RULE_NUMBER;
    private static Schema $SCHEMA_MATCH_SOURCE_CIDR;
    private static Schema $SCHEMA_NAT_CIDR;

    /**
     * @param ?int $ruleNumber The rule number. Valid values are 1 to 32766. Each rule number must be unique within the
     *        request.
     * @param ?string $matchSourceCidr The IPv4 CIDR block of the source addresses to translate. The CIDR block can't
     *        overlap the multicast range (224.0.0.0/4) or the link-local range (169.254.0.0/16).
     * @param ?string $natCidr The IPv4 CIDR block to translate the source addresses to. The CIDR block must be in a private
     *        (RFC 1918) or shared address space (RFC 6598) range, and must have the same prefix length as MatchSourceCidr.
     * The
     *        CIDR blocks in the rules for an attachment can't overlap each other.
     */
    public function __construct(
        public readonly ?int $ruleNumber = null,
        public readonly ?string $matchSourceCidr = null,
        public readonly ?string $natCidr = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::transitGatewayNatRuleRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RULE_NUMBER = $m[0];
        self::$SCHEMA_MATCH_SOURCE_CIDR = $m[1];
        self::$SCHEMA_NAT_CIDR = $m[2];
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
        if (isset($this->ruleNumber)) {
            $serializer->serializeInteger(self::$SCHEMA_RULE_NUMBER, $this->ruleNumber, 0);
        }
        if (isset($this->matchSourceCidr)) {
            $serializer->serializeString(self::$SCHEMA_MATCH_SOURCE_CIDR, $this->matchSourceCidr, 1);
        }
        if (isset($this->natCidr)) {
            $serializer->serializeString(self::$SCHEMA_NAT_CIDR, $this->natCidr, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ruleNumber,
            1 => $this->matchSourceCidr,
            2 => $this->natCidr,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ruleNumber,
            $this->matchSourceCidr,
            $this->natCidr
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
