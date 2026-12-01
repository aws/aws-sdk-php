<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Output;

use Aws\Services\Lambda\Schemas;
use Aws\Services\Lambda\Shape\AliasRoutingConfiguration;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * Provides configuration information about a Lambda function alias.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class AliasConfiguration implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#AliasConfiguration';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ALIAS_ARN;
    private static Schema $SCHEMA_NAME;
    private static Schema $SCHEMA_FUNCTION_VERSION;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_ROUTING_CONFIG;
    private static Schema $SCHEMA_REVISION_ID;

    /**
     * @param ?string $aliasArn The Amazon Resource Name (ARN) of the alias.
     * @param ?string $name The name of the alias.
     * @param ?string $functionVersion The function version that the alias invokes.
     * @param ?string $description A description of the alias.
     * @param ?AliasRoutingConfiguration $routingConfig The routing configuration of the alias.
     * @param ?string $revisionId A unique identifier that changes when you update the alias.
     */
    public function __construct(
        public readonly ?string $aliasArn = null,
        public readonly ?string $name = null,
        public readonly ?string $functionVersion = null,
        public readonly ?string $description = null,
        public readonly ?AliasRoutingConfiguration $routingConfig = null,
        public readonly ?string $revisionId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::aliasConfiguration();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ALIAS_ARN = $m[0];
        self::$SCHEMA_NAME = $m[1];
        self::$SCHEMA_FUNCTION_VERSION = $m[2];
        self::$SCHEMA_DESCRIPTION = $m[3];
        self::$SCHEMA_ROUTING_CONFIG = $m[4];
        self::$SCHEMA_REVISION_ID = $m[5];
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
        if (isset($this->aliasArn)) {
            $serializer->serializeString(self::$SCHEMA_ALIAS_ARN, $this->aliasArn, 0);
        }
        if (isset($this->name)) {
            $serializer->serializeString(self::$SCHEMA_NAME, $this->name, 1);
        }
        if (isset($this->functionVersion)) {
            $serializer->serializeString(self::$SCHEMA_FUNCTION_VERSION, $this->functionVersion, 2);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 3);
        }
        if (isset($this->routingConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_ROUTING_CONFIG, $this->routingConfig, 4);
        }
        if (isset($this->revisionId)) {
            $serializer->serializeString(self::$SCHEMA_REVISION_ID, $this->revisionId, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->aliasArn,
            1 => $this->name,
            2 => $this->functionVersion,
            3 => $this->description,
            4 => $this->routingConfig,
            5 => $this->revisionId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->aliasArn,
            $this->name,
            $this->functionVersion,
            $this->description,
            $this->routingConfig,
            $this->revisionId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
