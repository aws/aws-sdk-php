<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Input;

use Aws\Services\Iam\Schemas;
use Aws\Services\Iam\Shape\globalEndpointTokenVersion;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class SetSecurityTokenServicePreferencesRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#SetSecurityTokenServicePreferencesRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_GLOBAL_ENDPOINT_TOKEN_VERSION;

    public readonly ?globalEndpointTokenVersion $globalEndpointTokenVersion;

    /**
     * @param ?globalEndpointTokenVersion $globalEndpointTokenVersion The version of the global endpoint token. Version 1
     *        tokens are valid only in Amazon Web Services Regions that are available by default. These tokens do not work
     * in
     *        manually enabled Regions, such as Asia Pacific (Hong Kong). Version 2 tokens are valid in all Regions.
     * However,
     *        version 2 tokens are longer and might affect systems where you temporarily store tokens. For information, see
     *        Activating and deactivating STS in an Amazon Web Services Region in the IAM User Guide.
     */
    public function __construct(
        globalEndpointTokenVersion|string|null $globalEndpointTokenVersion = null
    ) {
        $this->globalEndpointTokenVersion = $globalEndpointTokenVersion === null || $globalEndpointTokenVersion instanceof globalEndpointTokenVersion ? $globalEndpointTokenVersion : globalEndpointTokenVersion::fromValue($globalEndpointTokenVersion);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::setSecurityTokenServicePreferencesRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_GLOBAL_ENDPOINT_TOKEN_VERSION = $m[0];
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
        if (isset($this->globalEndpointTokenVersion)) {
            $serializer->serializeString(self::$SCHEMA_GLOBAL_ENDPOINT_TOKEN_VERSION, $this->globalEndpointTokenVersion->value, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->globalEndpointTokenVersion,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->globalEndpointTokenVersion
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
