<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Shape;

use Aws\Services\Sts\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Identifiers for the federated user that is associated with the credentials.
 */
final class FederatedUser implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sts#FederatedUser';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FEDERATED_USER_ID;
    private static Schema $SCHEMA_ARN;

    /**
     * @param ?string $federatedUserId The string that identifies the federated user associated with the credentials,
     *        similar to the unique ID of an IAM user.
     * @param ?string $arn The ARN that specifies the federated user that is associated with the credentials. For more
     *        information about ARNs and how to use them in policies, see IAM Identifiers in the IAM User Guide.
     */
    public function __construct(
        public readonly ?string $federatedUserId = null,
        public readonly ?string $arn = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::federatedUser();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FEDERATED_USER_ID = $m[0];
        self::$SCHEMA_ARN = $m[1];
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
        if (isset($this->federatedUserId)) {
            $serializer->serializeString(self::$SCHEMA_FEDERATED_USER_ID, $this->federatedUserId, 0);
        }
        if (isset($this->arn)) {
            $serializer->serializeString(self::$SCHEMA_ARN, $this->arn, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->federatedUserId,
            1 => $this->arn,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->federatedUserId,
            $this->arn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
