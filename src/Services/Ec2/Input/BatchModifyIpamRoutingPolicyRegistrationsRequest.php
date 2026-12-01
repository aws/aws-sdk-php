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

final class BatchModifyIpamRoutingPolicyRegistrationsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#BatchModifyIpamRoutingPolicyRegistrationsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPAM_INTERNET_REGISTRY_ASSOCIATION_ID;
    private static Schema $SCHEMA_DELTA_JSON;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_FORCE;
    private static Schema $SCHEMA_CLIENT_TOKEN;

    /**
     * @param ?string $ipamInternetRegistryAssociationId The ID of the IPAM internet registry association.
     * @param ?string $deltaJson The batch modifications to apply, in JSON format.
     * @param ?bool $dryRun Checks whether you have the required permissions for the operation, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?bool $force Forces the batch modification even if individual changes conflict with announced routes. Default:
     *        false.
     * @param ?string $clientToken A unique, case-sensitive identifier to ensure that the operation completes no more than
     *        one time. If this token matches a previous request, the operation ignores the request, but does not return an
     * error.
     */
    public function __construct(
        public readonly ?string $ipamInternetRegistryAssociationId = null,
        public readonly ?string $deltaJson = null,
        public readonly ?bool $dryRun = null,
        public readonly ?bool $force = null,
        public readonly ?string $clientToken = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::batchModifyIpamRoutingPolicyRegistrationsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPAM_INTERNET_REGISTRY_ASSOCIATION_ID = $m[0];
        self::$SCHEMA_DELTA_JSON = $m[1];
        self::$SCHEMA_DRY_RUN = $m[2];
        self::$SCHEMA_FORCE = $m[3];
        self::$SCHEMA_CLIENT_TOKEN = $m[4];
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
        if (isset($this->ipamInternetRegistryAssociationId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_INTERNET_REGISTRY_ASSOCIATION_ID, $this->ipamInternetRegistryAssociationId, 0);
        }
        if (isset($this->deltaJson)) {
            $serializer->serializeString(self::$SCHEMA_DELTA_JSON, $this->deltaJson, 1);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 2);
        }
        if (isset($this->force)) {
            $serializer->serializeBoolean(self::$SCHEMA_FORCE, $this->force, 3);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ipamInternetRegistryAssociationId,
            1 => $this->deltaJson,
            2 => $this->dryRun,
            3 => $this->force,
            4 => $this->clientToken,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ipamInternetRegistryAssociationId,
            $this->deltaJson,
            $this->dryRun,
            $this->force,
            $this->clientToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
