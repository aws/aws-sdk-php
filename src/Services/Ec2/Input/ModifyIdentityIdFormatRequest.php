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

final class ModifyIdentityIdFormatRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyIdentityIdFormatRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RESOURCE;
    private static Schema $SCHEMA_USE_LONG_IDS;
    private static Schema $SCHEMA_PRINCIPAL_ARN;

    /**
     * @param ?string $resource The type of resource: bundle | conversion-task | customer-gateway | dhcp-options |
     *        elastic-ip-allocation | elastic-ip-association | export-task | flow-log | image | import-task |
     * internet-gateway |
     *        network-acl | network-acl-association | network-interface | network-interface-attachment | prefix-list |
     * route-table
     *        | route-table-association | security-group | subnet | subnet-cidr-block-association | vpc |
     *        vpc-cidr-block-association | vpc-endpoint | vpc-peering-connection | vpn-connection | vpn-gateway.
     * Alternatively, use
     *        the all-current option to include all resource types that are currently within their opt-in period for longer
     * IDs.
     * @param ?bool $useLongIds Indicates whether the resource should use longer IDs (17-character IDs)
     * @param ?string $principalArn The ARN of the principal, which can be an IAM user, IAM role, or the root user. Specify
     *        all to modify the ID format for all IAM users, IAM roles, and the root user of the account.
     */
    public function __construct(
        public readonly ?string $resource = null,
        public readonly ?bool $useLongIds = null,
        public readonly ?string $principalArn = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyIdentityIdFormatRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RESOURCE = $m[0];
        self::$SCHEMA_USE_LONG_IDS = $m[1];
        self::$SCHEMA_PRINCIPAL_ARN = $m[2];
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
        if (isset($this->resource)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE, $this->resource, 0);
        }
        if (isset($this->useLongIds)) {
            $serializer->serializeBoolean(self::$SCHEMA_USE_LONG_IDS, $this->useLongIds, 1);
        }
        if (isset($this->principalArn)) {
            $serializer->serializeString(self::$SCHEMA_PRINCIPAL_ARN, $this->principalArn, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->resource,
            1 => $this->useLongIds,
            2 => $this->principalArn,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->resource,
            $this->useLongIds,
            $this->principalArn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
