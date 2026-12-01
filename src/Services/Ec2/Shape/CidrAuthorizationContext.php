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
 * Provides authorization for Amazon to bring a specific IP address range to a specific Amazon Web Services account
 * using bring your own IP addresses (BYOIP). For more information, see Configuring your BYOIP address range in the
 * Amazon EC2 User Guide.
 */
final class CidrAuthorizationContext implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CidrAuthorizationContext';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_MESSAGE;
    private static Schema $SCHEMA_SIGNATURE;

    /**
     * @param ?string $message The plain-text authorization message for the prefix and account.
     * @param ?string $signature The signed authorization message for the prefix and account.
     */
    public function __construct(
        public readonly ?string $message = null,
        public readonly ?string $signature = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::cidrAuthorizationContext();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_MESSAGE = $m[0];
        self::$SCHEMA_SIGNATURE = $m[1];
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
        if (isset($this->message)) {
            $serializer->serializeString(self::$SCHEMA_MESSAGE, $this->message, 0);
        }
        if (isset($this->signature)) {
            $serializer->serializeString(self::$SCHEMA_SIGNATURE, $this->signature, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->message,
            1 => $this->signature,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->message,
            $this->signature
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
