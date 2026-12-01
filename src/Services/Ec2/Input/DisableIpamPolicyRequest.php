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

final class DisableIpamPolicyRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DisableIpamPolicyRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPAM_POLICY_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_ORGANIZATION_TARGET_ID;

    /**
     * @param ?string $ipamPolicyId The ID of the IPAM policy to disable.
     * @param ?bool $dryRun A check for whether you have the required permissions for the action without actually making the
     *        request and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $organizationTargetId The ID of the Amazon Web Services Organizations target for which to disable the
     *        IPAM policy. This parameter is required only when IPAM is integrated with Amazon Web Services Organizations.
     * When
     *        IPAM is not integrated with Amazon Web Services Organizations, omit this parameter and the policy will be
     * disabled
     *        for the current account. A target can be an individual Amazon Web Services account or an entity within an
     * Amazon Web
     *        Services Organization to which an IPAM policy can be applied.
     */
    public function __construct(
        public readonly ?string $ipamPolicyId = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $organizationTargetId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::disableIpamPolicyRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPAM_POLICY_ID = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_ORGANIZATION_TARGET_ID = $m[2];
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
        if (isset($this->ipamPolicyId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_POLICY_ID, $this->ipamPolicyId, 0);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->organizationTargetId)) {
            $serializer->serializeString(self::$SCHEMA_ORGANIZATION_TARGET_ID, $this->organizationTargetId, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ipamPolicyId,
            1 => $this->dryRun,
            2 => $this->organizationTargetId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ipamPolicyId,
            $this->dryRun,
            $this->organizationTargetId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
