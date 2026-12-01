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
 * Information about the EC2 Mac Dedicated Host.
 */
final class MacHost implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#MacHost';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_HOST_ID;
    private static Schema $SCHEMA_MAC_OS_LATEST_SUPPORTED_VERSIONS;

    /**
     * @param ?string $hostId The EC2 Mac Dedicated Host ID.
     * @param list<string>|null $macOSLatestSupportedVersions
     */
    public function __construct(
        public readonly ?string $hostId = null,
        public readonly ?array $macOSLatestSupportedVersions = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::macHost();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_HOST_ID = $m[0];
        self::$SCHEMA_MAC_OS_LATEST_SUPPORTED_VERSIONS = $m[1];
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
        if (isset($this->hostId)) {
            $serializer->serializeString(self::$SCHEMA_HOST_ID, $this->hostId, 0);
        }
        if (isset($this->macOSLatestSupportedVersions)) {
            $serializer->serializeList(self::$SCHEMA_MAC_OS_LATEST_SUPPORTED_VERSIONS, $this->macOSLatestSupportedVersions, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->hostId,
            1 => $this->macOSLatestSupportedVersions,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->hostId,
            $this->macOSLatestSupportedVersions
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
