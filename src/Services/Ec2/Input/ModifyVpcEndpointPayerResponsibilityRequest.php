<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\PayerResponsibilityScope;
use Aws\Services\Ec2\Shape\PayerResponsibilityType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyVpcEndpointPayerResponsibilityRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyVpcEndpointPayerResponsibilityRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VPC_ENDPOINT_ID;
    private static Schema $SCHEMA_PAYER_RESPONSIBILITY;
    private static Schema $SCHEMA_SCOPE;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_SERVICE_ID;

    public readonly ?PayerResponsibilityType $payerResponsibility;
    public readonly ?PayerResponsibilityScope $scope;

    /**
     * @param ?string $vpcEndpointId The ID of the VPC endpoint.
     * @param ?PayerResponsibilityType $payerResponsibility The Amazon Web Services account to which the usage of VPC
     *        endpoint is charged.
     * @param ?PayerResponsibilityScope $scope The scope of usage/charges for which the billing account is being modified.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $serviceId The ID of the VPC endpoint service.
     */
    public function __construct(
        public readonly ?string $vpcEndpointId = null,
        PayerResponsibilityType|string|null $payerResponsibility = null,
        PayerResponsibilityScope|string|null $scope = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $serviceId = null
    ) {
        $this->payerResponsibility = $payerResponsibility === null || $payerResponsibility instanceof PayerResponsibilityType ? $payerResponsibility : PayerResponsibilityType::fromValue($payerResponsibility);
        $this->scope = $scope === null || $scope instanceof PayerResponsibilityScope ? $scope : PayerResponsibilityScope::fromValue($scope);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyVpcEndpointPayerResponsibilityRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VPC_ENDPOINT_ID = $m[0];
        self::$SCHEMA_PAYER_RESPONSIBILITY = $m[1];
        self::$SCHEMA_SCOPE = $m[2];
        self::$SCHEMA_DRY_RUN = $m[3];
        self::$SCHEMA_SERVICE_ID = $m[4];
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
        if (isset($this->vpcEndpointId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ENDPOINT_ID, $this->vpcEndpointId, 0);
        }
        if (isset($this->payerResponsibility)) {
            $serializer->serializeString(self::$SCHEMA_PAYER_RESPONSIBILITY, $this->payerResponsibility->value, 1);
        }
        if (isset($this->scope)) {
            $serializer->serializeString(self::$SCHEMA_SCOPE, $this->scope->value, 2);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 3);
        }
        if (isset($this->serviceId)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_ID, $this->serviceId, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->vpcEndpointId,
            1 => $this->payerResponsibility,
            2 => $this->scope,
            3 => $this->dryRun,
            4 => $this->serviceId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->vpcEndpointId,
            $this->payerResponsibility,
            $this->scope,
            $this->dryRun,
            $this->serviceId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
