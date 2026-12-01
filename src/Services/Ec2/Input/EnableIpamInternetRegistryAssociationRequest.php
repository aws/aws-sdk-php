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

final class EnableIpamInternetRegistryAssociationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#EnableIpamInternetRegistryAssociationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPAM_INTERNET_REGISTRY_ASSOCIATION_ID;
    private static Schema $SCHEMA_RPKI_VERSION;
    private static Schema $SCHEMA_SERVICE_URI;
    private static Schema $SCHEMA_CHILD_HANDLE;
    private static Schema $SCHEMA_PARENT_HANDLE;
    private static Schema $SCHEMA_PARENT_BPKI_TA;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_CLIENT_TOKEN;

    /**
     * @param ?string $ipamInternetRegistryAssociationId The ID of the IPAM internet registry association to enable.
     * @param ?string $rpkiVersion The RPKI version to use from the Parent Response XML.
     * @param ?string $serviceUri The RPKI service URI for the publication point from the Parent Response XML.
     * @param ?string $childHandle The child handle for the BPKI certificate hierarchy from the Parent Response XML.
     * @param ?string $parentHandle The parent handle for the BPKI certificate hierarchy from the Parent Response XML.
     * @param ?string $parentBpkiTa The parent BPKI Trust Anchor certificate in PEM format from the Parent Response XML.
     * @param ?bool $dryRun Checks whether you have the required permissions for the operation, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $clientToken A unique, case-sensitive identifier to ensure that the operation completes no more than
     *        one time. If this token matches a previous request, the operation ignores the request, but does not return an
     * error.
     */
    public function __construct(
        public readonly ?string $ipamInternetRegistryAssociationId = null,
        public readonly ?string $rpkiVersion = null,
        public readonly ?string $serviceUri = null,
        public readonly ?string $childHandle = null,
        public readonly ?string $parentHandle = null,
        public readonly ?string $parentBpkiTa = null,
        public readonly ?bool $dryRun = null,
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
        $s = Schemas::enableIpamInternetRegistryAssociationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPAM_INTERNET_REGISTRY_ASSOCIATION_ID = $m[0];
        self::$SCHEMA_RPKI_VERSION = $m[1];
        self::$SCHEMA_SERVICE_URI = $m[2];
        self::$SCHEMA_CHILD_HANDLE = $m[3];
        self::$SCHEMA_PARENT_HANDLE = $m[4];
        self::$SCHEMA_PARENT_BPKI_TA = $m[5];
        self::$SCHEMA_DRY_RUN = $m[6];
        self::$SCHEMA_CLIENT_TOKEN = $m[7];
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
        if (isset($this->rpkiVersion)) {
            $serializer->serializeString(self::$SCHEMA_RPKI_VERSION, $this->rpkiVersion, 1);
        }
        if (isset($this->serviceUri)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_URI, $this->serviceUri, 2);
        }
        if (isset($this->childHandle)) {
            $serializer->serializeString(self::$SCHEMA_CHILD_HANDLE, $this->childHandle, 3);
        }
        if (isset($this->parentHandle)) {
            $serializer->serializeString(self::$SCHEMA_PARENT_HANDLE, $this->parentHandle, 4);
        }
        if (isset($this->parentBpkiTa)) {
            $serializer->serializeString(self::$SCHEMA_PARENT_BPKI_TA, $this->parentBpkiTa, 5);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 6);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ipamInternetRegistryAssociationId,
            1 => $this->rpkiVersion,
            2 => $this->serviceUri,
            3 => $this->childHandle,
            4 => $this->parentHandle,
            5 => $this->parentBpkiTa,
            6 => $this->dryRun,
            7 => $this->clientToken,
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
            $this->rpkiVersion,
            $this->serviceUri,
            $this->childHandle,
            $this->parentHandle,
            $this->parentBpkiTa,
            $this->dryRun,
            $this->clientToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
