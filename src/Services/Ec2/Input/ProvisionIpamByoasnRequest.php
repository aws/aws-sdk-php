<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\AsnAuthorizationContext;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ProvisionIpamByoasnRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ProvisionIpamByoasnRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPAM_ID;
    private static Schema $SCHEMA_ASN;
    private static Schema $SCHEMA_ASN_AUTHORIZATION_CONTEXT;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $ipamId An IPAM ID.
     * @param ?string $asn A public 2-byte or 4-byte ASN.
     * @param ?AsnAuthorizationContext $asnAuthorizationContext An ASN authorization context.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $ipamId = null,
        public readonly ?string $asn = null,
        public readonly ?AsnAuthorizationContext $asnAuthorizationContext = null,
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
        $s = Schemas::provisionIpamByoasnRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPAM_ID = $m[0];
        self::$SCHEMA_ASN = $m[1];
        self::$SCHEMA_ASN_AUTHORIZATION_CONTEXT = $m[2];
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
        if (isset($this->ipamId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_ID, $this->ipamId, 0);
        }
        if (isset($this->asn)) {
            $serializer->serializeString(self::$SCHEMA_ASN, $this->asn, 1);
        }
        if (isset($this->asnAuthorizationContext)) {
            $serializer->serializeStruct(self::$SCHEMA_ASN_AUTHORIZATION_CONTEXT, $this->asnAuthorizationContext, 2);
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
            0 => $this->ipamId,
            1 => $this->asn,
            2 => $this->asnAuthorizationContext,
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
            $this->ipamId,
            $this->asn,
            $this->asnAuthorizationContext,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
