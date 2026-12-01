<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\ModifyTransitGatewayVpcAttachmentRequestOptions;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyTransitGatewayVpcAttachmentRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyTransitGatewayVpcAttachmentRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID;
    private static Schema $SCHEMA_ADD_SUBNET_IDS;
    private static Schema $SCHEMA_REMOVE_SUBNET_IDS;
    private static Schema $SCHEMA_OPTIONS;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $transitGatewayAttachmentId The ID of the attachment.
     * @param list<string>|null $addSubnetIds
     * @param list<string>|null $removeSubnetIds
     * @param ?ModifyTransitGatewayVpcAttachmentRequestOptions $options The new VPC attachment options.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $transitGatewayAttachmentId = null,
        public readonly ?array $addSubnetIds = null,
        public readonly ?array $removeSubnetIds = null,
        public readonly ?ModifyTransitGatewayVpcAttachmentRequestOptions $options = null,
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
        $s = Schemas::modifyTransitGatewayVpcAttachmentRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID = $m[0];
        self::$SCHEMA_ADD_SUBNET_IDS = $m[1];
        self::$SCHEMA_REMOVE_SUBNET_IDS = $m[2];
        self::$SCHEMA_OPTIONS = $m[3];
        self::$SCHEMA_DRY_RUN = $m[4];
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
        if (isset($this->transitGatewayAttachmentId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID, $this->transitGatewayAttachmentId, 0);
        }
        if (isset($this->addSubnetIds)) {
            $serializer->serializeList(self::$SCHEMA_ADD_SUBNET_IDS, $this->addSubnetIds, 1);
        }
        if (isset($this->removeSubnetIds)) {
            $serializer->serializeList(self::$SCHEMA_REMOVE_SUBNET_IDS, $this->removeSubnetIds, 2);
        }
        if (isset($this->options)) {
            $serializer->serializeStruct(self::$SCHEMA_OPTIONS, $this->options, 3);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->transitGatewayAttachmentId,
            1 => $this->addSubnetIds,
            2 => $this->removeSubnetIds,
            3 => $this->options,
            4 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->transitGatewayAttachmentId,
            $this->addSubnetIds,
            $this->removeSubnetIds,
            $this->options,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
