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
 * Describes a set of routes.
 */
final class VerifiedAccessInstanceOpenVpnClientConfiguration implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VerifiedAccessInstanceOpenVpnClientConfiguration';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CONFIG;
    private static Schema $SCHEMA_ROUTES;

    /**
     * @param ?string $config The base64-encoded Open VPN client configuration.
     * @param list<\Aws\Services\Ec2\Shape\VerifiedAccessInstanceOpenVpnClientConfigurationRoute>|null $routes
     */
    public function __construct(
        public readonly ?string $config = null,
        public readonly ?array $routes = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::verifiedAccessInstanceOpenVpnClientConfiguration();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CONFIG = $m[0];
        self::$SCHEMA_ROUTES = $m[1];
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
        if (isset($this->config)) {
            $serializer->serializeString(self::$SCHEMA_CONFIG, $this->config, 0);
        }
        if (isset($this->routes)) {
            $serializer->serializeList(self::$SCHEMA_ROUTES, $this->routes, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->config,
            1 => $this->routes,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->config,
            $this->routes
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
