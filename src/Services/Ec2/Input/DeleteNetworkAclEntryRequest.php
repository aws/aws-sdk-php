<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class DeleteNetworkAclEntryRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DeleteNetworkAclEntryRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NETWORK_ACL_ID;
    private static Schema $SCHEMA_RULE_NUMBER;
    private static Schema $SCHEMA_EGRESS;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $networkAclId The ID of the network ACL.
     * @param ?int $ruleNumber The rule number of the entry to delete.
     * @param ?bool $egress Indicates whether the rule is an egress rule.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $networkAclId = null,
        public readonly ?int $ruleNumber = null,
        public readonly ?bool $egress = null,
        public readonly ?bool $dryRun = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::deleteNetworkAclEntryRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NETWORK_ACL_ID = $m[0];
        self::$SCHEMA_RULE_NUMBER = $m[1];
        self::$SCHEMA_EGRESS = $m[2];
        self::$SCHEMA_DRY_RUN = $m[3];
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
        if (isset($this->networkAclId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_ACL_ID, $this->networkAclId, 0);
        }
        if (isset($this->ruleNumber)) {
            $serializer->serializeInteger(self::$SCHEMA_RULE_NUMBER, $this->ruleNumber, 1);
        }
        if (isset($this->egress)) {
            $serializer->serializeBoolean(self::$SCHEMA_EGRESS, $this->egress, 2);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->networkAclId,
            1 => $this->ruleNumber,
            2 => $this->egress,
            3 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->networkAclId,
            $this->ruleNumber,
            $this->egress,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
