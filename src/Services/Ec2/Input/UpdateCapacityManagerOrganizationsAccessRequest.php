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

final class UpdateCapacityManagerOrganizationsAccessRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#UpdateCapacityManagerOrganizationsAccessRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ORGANIZATIONS_ACCESS;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_CLIENT_TOKEN;

    /**
     * @param ?bool $organizationsAccess Specifies whether to enable or disable cross-account access for Amazon Web Services
     *        Organizations. When enabled, Capacity Manager aggregates data from all accounts in your organization.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request.
     */
    public function __construct(
        public readonly ?bool $organizationsAccess = null,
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
        $s = Schemas::updateCapacityManagerOrganizationsAccessRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ORGANIZATIONS_ACCESS = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_CLIENT_TOKEN = $m[2];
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
        if (isset($this->organizationsAccess)) {
            $serializer->serializeBoolean(self::$SCHEMA_ORGANIZATIONS_ACCESS, $this->organizationsAccess, 0);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->organizationsAccess,
            1 => $this->dryRun,
            2 => $this->clientToken,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->organizationsAccess,
            $this->dryRun,
            $this->clientToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
