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
 * Describes the device posture options for a Client VPN endpoint. Device posture options specify the device trust
 * providers that the endpoint uses to evaluate the security posture of connecting devices.
 */
final class DevicePostureOptions implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DevicePostureOptions';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRUST_PROVIDERS;
    private static Schema $SCHEMA_ENABLED;

    /**
     * @param list<\Aws\Services\Ec2\Shape\ClientVpnTrustProviderRequest>|null $trustProviders
     * @param ?bool $enabled Indicates whether device posture evaluation is enabled for the Client VPN endpoint. Specify
     *        false to disable device posture, which clears the configured device trust providers.
     */
    public function __construct(
        public readonly ?array $trustProviders = null,
        public readonly ?bool $enabled = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::devicePostureOptions();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRUST_PROVIDERS = $m[0];
        self::$SCHEMA_ENABLED = $m[1];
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
        if (isset($this->trustProviders)) {
            $serializer->serializeList(self::$SCHEMA_TRUST_PROVIDERS, $this->trustProviders, 0);
        }
        if (isset($this->enabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENABLED, $this->enabled, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->trustProviders,
            1 => $this->enabled,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->trustProviders,
            $this->enabled
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
