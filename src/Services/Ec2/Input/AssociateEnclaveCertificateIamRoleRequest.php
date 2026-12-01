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

final class AssociateEnclaveCertificateIamRoleRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AssociateEnclaveCertificateIamRoleRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CERTIFICATE_ARN;
    private static Schema $SCHEMA_ROLE_ARN;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $certificateArn The ARN of the ACM certificate with which to associate the IAM role.
     * @param ?string $roleArn The ARN of the IAM role to associate with the ACM certificate. You can associate up to 16 IAM
     *        roles with an ACM certificate.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $certificateArn = null,
        public readonly ?string $roleArn = null,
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
        $s = Schemas::associateEnclaveCertificateIamRoleRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CERTIFICATE_ARN = $m[0];
        self::$SCHEMA_ROLE_ARN = $m[1];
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
        if (isset($this->certificateArn)) {
            $serializer->serializeString(self::$SCHEMA_CERTIFICATE_ARN, $this->certificateArn, 0);
        }
        if (isset($this->roleArn)) {
            $serializer->serializeString(self::$SCHEMA_ROLE_ARN, $this->roleArn, 1);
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
            0 => $this->certificateArn,
            1 => $this->roleArn,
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
            $this->certificateArn,
            $this->roleArn,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
