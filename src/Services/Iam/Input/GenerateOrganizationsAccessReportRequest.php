<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Input;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class GenerateOrganizationsAccessReportRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#GenerateOrganizationsAccessReportRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ENTITY_PATH;
    private static Schema $SCHEMA_ORGANIZATIONS_POLICY_ID;

    /**
     * @param ?string $entityPath The path of the Organizations entity (root, OU, or account). You can build an entity path
     *        using the known structure of your organization. For example, assume that your account ID is 123456789012 and
     * its
     *        parent OU ID is ou-rge0-awsabcde. The organization root ID is r-f6g7h8i9j0example and your organization ID is
     *        o-a1b2c3d4e5. Your entity path is o-a1b2c3d4e5/r-f6g7h8i9j0example/ou-rge0-awsabcde/123456789012.
     * @param ?string $organizationsPolicyId The identifier of the Organizations service control policy (SCP). This
     *        parameter is optional. This ID is used to generate information about when an account principal that is limited
     * by the
     *        SCP attempted to access an Amazon Web Services service.
     */
    public function __construct(
        public readonly ?string $entityPath = null,
        public readonly ?string $organizationsPolicyId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::generateOrganizationsAccessReportRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ENTITY_PATH = $m[0];
        self::$SCHEMA_ORGANIZATIONS_POLICY_ID = $m[1];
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
        if (isset($this->entityPath)) {
            $serializer->serializeString(self::$SCHEMA_ENTITY_PATH, $this->entityPath, 0);
        }
        if (isset($this->organizationsPolicyId)) {
            $serializer->serializeString(self::$SCHEMA_ORGANIZATIONS_POLICY_ID, $this->organizationsPolicyId, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->entityPath,
            1 => $this->organizationsPolicyId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->entityPath,
            $this->organizationsPolicyId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
