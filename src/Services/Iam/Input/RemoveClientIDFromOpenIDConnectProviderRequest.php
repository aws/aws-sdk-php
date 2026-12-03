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

final class RemoveClientIDFromOpenIDConnectProviderRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#RemoveClientIDFromOpenIDConnectProviderRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_OPEN_ID_CONNECT_PROVIDER_ARN;
    private static Schema $SCHEMA_CLIENT_ID;

    /**
     * @param ?string $openIDConnectProviderArn The Amazon Resource Name (ARN) of the IAM OIDC provider resource to remove
     *        the client ID from. You can get a list of OIDC provider ARNs by using the ListOpenIDConnectProviders
     * operation. For
     *        more information about ARNs, see Amazon Resource Names (ARNs) in the Amazon Web Services General Reference.
     * @param ?string $clientID The client ID (also known as audience) to remove from the IAM OIDC provider resource. For
     *        more information about client IDs, see CreateOpenIDConnectProvider.
     */
    public function __construct(
        public readonly ?string $openIDConnectProviderArn = null,
        public readonly ?string $clientID = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::removeClientIDFromOpenIDConnectProviderRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_OPEN_ID_CONNECT_PROVIDER_ARN = $m[0];
        self::$SCHEMA_CLIENT_ID = $m[1];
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
        if (isset($this->clientID)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_ID, $this->clientID, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->openIDConnectProviderArn,
            1 => $this->clientID,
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
            $this->clientID
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
