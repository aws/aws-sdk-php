<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Output;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * Contains the response to a successful ListOpenIDConnectProviders request.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class ListOpenIDConnectProvidersResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#ListOpenIDConnectProvidersResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_OPEN_ID_CONNECT_PROVIDER_LIST;

    /**
     * @param list<\Aws\Services\Iam\Shape\OpenIDConnectProviderListEntry>|null $openIDConnectProviderList
     */
    public function __construct(
        public readonly ?array $openIDConnectProviderList = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::listOpenIDConnectProvidersResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_OPEN_ID_CONNECT_PROVIDER_LIST = $m[0];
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
        if (isset($this->openIDConnectProviderList)) {
            $serializer->serializeList(self::$SCHEMA_OPEN_ID_CONNECT_PROVIDER_LIST, $this->openIDConnectProviderList, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->openIDConnectProviderList,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->openIDConnectProviderList
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
