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

final class ModifyTransitGatewayMeteringPolicyRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyTransitGatewayMeteringPolicyRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_METERING_POLICY_ID;
    private static Schema $SCHEMA_ADD_MIDDLEBOX_ATTACHMENT_IDS;
    private static Schema $SCHEMA_REMOVE_MIDDLEBOX_ATTACHMENT_IDS;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $transitGatewayMeteringPolicyId The ID of the transit gateway metering policy to modify.
     * @param list<string>|null $addMiddleboxAttachmentIds
     * @param list<string>|null $removeMiddleboxAttachmentIds
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $transitGatewayMeteringPolicyId = null,
        public readonly ?array $addMiddleboxAttachmentIds = null,
        public readonly ?array $removeMiddleboxAttachmentIds = null,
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
        $s = Schemas::modifyTransitGatewayMeteringPolicyRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRANSIT_GATEWAY_METERING_POLICY_ID = $m[0];
        self::$SCHEMA_ADD_MIDDLEBOX_ATTACHMENT_IDS = $m[1];
        self::$SCHEMA_REMOVE_MIDDLEBOX_ATTACHMENT_IDS = $m[2];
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
        if (isset($this->transitGatewayMeteringPolicyId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_METERING_POLICY_ID, $this->transitGatewayMeteringPolicyId, 0);
        }
        if (isset($this->addMiddleboxAttachmentIds)) {
            $serializer->serializeList(self::$SCHEMA_ADD_MIDDLEBOX_ATTACHMENT_IDS, $this->addMiddleboxAttachmentIds, 1);
        }
        if (isset($this->removeMiddleboxAttachmentIds)) {
            $serializer->serializeList(self::$SCHEMA_REMOVE_MIDDLEBOX_ATTACHMENT_IDS, $this->removeMiddleboxAttachmentIds, 2);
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
            0 => $this->transitGatewayMeteringPolicyId,
            1 => $this->addMiddleboxAttachmentIds,
            2 => $this->removeMiddleboxAttachmentIds,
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
            $this->transitGatewayMeteringPolicyId,
            $this->addMiddleboxAttachmentIds,
            $this->removeMiddleboxAttachmentIds,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
