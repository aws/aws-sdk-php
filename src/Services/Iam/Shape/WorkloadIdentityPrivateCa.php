<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Shape;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Contains an Amazon Web Services Private CA certificate authority, identified by its ID and its owning account.
 */
final class WorkloadIdentityPrivateCa implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#WorkloadIdentityPrivateCa';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CERTIFICATE_AUTHORITY_ID;
    private static Schema $SCHEMA_ACCOUNT_ID;

    /**
     * @param ?string $certificateAuthorityId The certificate authority's ID, which is the last segment of its Amazon
     *        Resource Name (ARN), for example a1b2c3d4-5678-90ab-cdef-EXAMPLE11111. IAM looks the certificate authority up
     * in the
     *        Amazon Web Services Region of the IAM endpoint you call.
     * @param ?string $accountId The account that owns the certificate authority. You must specify it even when the
     *        certificate authority is in your own account.
     */
    public function __construct(
        public readonly ?string $certificateAuthorityId = null,
        public readonly ?string $accountId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::workloadIdentityPrivateCa();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CERTIFICATE_AUTHORITY_ID = $m[0];
        self::$SCHEMA_ACCOUNT_ID = $m[1];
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
        if (isset($this->certificateAuthorityId)) {
            $serializer->serializeString(self::$SCHEMA_CERTIFICATE_AUTHORITY_ID, $this->certificateAuthorityId, 0);
        }
        if (isset($this->accountId)) {
            $serializer->serializeString(self::$SCHEMA_ACCOUNT_ID, $this->accountId, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->certificateAuthorityId,
            1 => $this->accountId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->certificateAuthorityId,
            $this->accountId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
