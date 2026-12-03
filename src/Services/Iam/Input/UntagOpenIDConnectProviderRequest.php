<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Input;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class UntagOpenIDConnectProviderRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#UntagOpenIDConnectProviderRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_OPEN_ID_CONNECT_PROVIDER_ARN;
    private static Schema $SCHEMA_TAG_KEYS;

    /**
     * @param ?string $openIDConnectProviderArn The ARN of the OIDC provider in IAM from which you want to remove tags. This
     *        parameter allows (through its regex pattern) a string of characters consisting of upper and lowercase
     * alphanumeric
     *        characters with no spaces. You can also include any of the following characters: _+=,.@-
     * @param list<string>|null $tagKeys
     */
    public function __construct(
        public readonly ?string $openIDConnectProviderArn = null,
        public readonly ?array $tagKeys = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::untagOpenIDConnectProviderRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_OPEN_ID_CONNECT_PROVIDER_ARN = $m[0];
        self::$SCHEMA_TAG_KEYS = $m[1];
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
        if (isset($this->openIDConnectProviderArn)) {
            $serializer->serializeString(self::$SCHEMA_OPEN_ID_CONNECT_PROVIDER_ARN, $this->openIDConnectProviderArn, 0);
        }
        if (isset($this->tagKeys)) {
            $serializer->serializeList(self::$SCHEMA_TAG_KEYS, $this->tagKeys, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->openIDConnectProviderArn,
            1 => $this->tagKeys,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->openIDConnectProviderArn,
            $this->tagKeys
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
