<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Verified Access provides server side encryption by default to data at rest using Amazon Web Services-owned KMS keys.
 * You also have the option of using customer managed KMS keys, which can be specified using the options below.
 */
final class VerifiedAccessSseSpecificationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VerifiedAccessSseSpecificationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CUSTOMER_MANAGED_KEY_ENABLED;
    private static Schema $SCHEMA_KMS_KEY_ARN;

    /**
     * @param ?bool $customerManagedKeyEnabled Enable or disable the use of customer managed KMS keys for server side
     *        encryption. Valid values: True | False
     * @param ?string $kmsKeyArn The ARN of the KMS key.
     */
    public function __construct(
        public readonly ?bool $customerManagedKeyEnabled = null,
        public readonly ?string $kmsKeyArn = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::verifiedAccessSseSpecificationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CUSTOMER_MANAGED_KEY_ENABLED = $m[0];
        self::$SCHEMA_KMS_KEY_ARN = $m[1];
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
        if (isset($this->customerManagedKeyEnabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_CUSTOMER_MANAGED_KEY_ENABLED, $this->customerManagedKeyEnabled, 0);
        }
        if (isset($this->kmsKeyArn)) {
            $serializer->serializeString(self::$SCHEMA_KMS_KEY_ARN, $this->kmsKeyArn, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->customerManagedKeyEnabled,
            1 => $this->kmsKeyArn,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->customerManagedKeyEnabled,
            $this->kmsKeyArn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
