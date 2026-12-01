<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\IntegrateServices;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class GetFlowLogsIntegrationTemplateRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#GetFlowLogsIntegrationTemplateRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FLOW_LOG_ID;
    private static Schema $SCHEMA_CONFIG_DELIVERY_S3_DESTINATION_ARN;
    private static Schema $SCHEMA_INTEGRATE_SERVICES;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $flowLogId The ID of the flow log.
     * @param ?string $configDeliveryS3DestinationArn To store the CloudFormation template in Amazon S3, specify the
     *        location in Amazon S3.
     * @param ?IntegrateServices $integrateServices Information about the service integration.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $flowLogId = null,
        public readonly ?string $configDeliveryS3DestinationArn = null,
        public readonly ?IntegrateServices $integrateServices = null,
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
        $s = Schemas::getFlowLogsIntegrationTemplateRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FLOW_LOG_ID = $m[0];
        self::$SCHEMA_CONFIG_DELIVERY_S3_DESTINATION_ARN = $m[1];
        self::$SCHEMA_INTEGRATE_SERVICES = $m[2];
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
        if (isset($this->flowLogId)) {
            $serializer->serializeString(self::$SCHEMA_FLOW_LOG_ID, $this->flowLogId, 0);
        }
        if (isset($this->configDeliveryS3DestinationArn)) {
            $serializer->serializeString(self::$SCHEMA_CONFIG_DELIVERY_S3_DESTINATION_ARN, $this->configDeliveryS3DestinationArn, 1);
        }
        if (isset($this->integrateServices)) {
            $serializer->serializeStruct(self::$SCHEMA_INTEGRATE_SERVICES, $this->integrateServices, 2);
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
            0 => $this->flowLogId,
            1 => $this->configDeliveryS3DestinationArn,
            2 => $this->integrateServices,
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
            $this->flowLogId,
            $this->configDeliveryS3DestinationArn,
            $this->integrateServices,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
