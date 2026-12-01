<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\PayerResponsibility;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyVpcEndpointServicePayerResponsibilityRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyVpcEndpointServicePayerResponsibilityRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SERVICE_ID;
    private static Schema $SCHEMA_PAYER_RESPONSIBILITY;
    private static Schema $SCHEMA_DRY_RUN;

    public readonly ?PayerResponsibility $payerResponsibility;

    /**
     * @param ?string $serviceId The ID of the service.
     * @param ?PayerResponsibility $payerResponsibility The entity that is responsible for the endpoint costs. The default
     *        is the endpoint owner. If you set the payer responsibility to the service owner, you cannot set it back to the
     *        endpoint owner.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $serviceId = null,
        PayerResponsibility|string|null $payerResponsibility = null,
        public readonly ?bool $dryRun = null
    ) {
        $this->payerResponsibility = $payerResponsibility === null || $payerResponsibility instanceof PayerResponsibility ? $payerResponsibility : PayerResponsibility::fromValue($payerResponsibility);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyVpcEndpointServicePayerResponsibilityRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SERVICE_ID = $m[0];
        self::$SCHEMA_PAYER_RESPONSIBILITY = $m[1];
        self::$SCHEMA_DRY_RUN = $m[2];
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
        if (isset($this->serviceId)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_ID, $this->serviceId, 0);
        }
        if (isset($this->payerResponsibility)) {
            $serializer->serializeString(self::$SCHEMA_PAYER_RESPONSIBILITY, $this->payerResponsibility->value, 1);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->serviceId,
            1 => $this->payerResponsibility,
            2 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->serviceId,
            $this->payerResponsibility,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
