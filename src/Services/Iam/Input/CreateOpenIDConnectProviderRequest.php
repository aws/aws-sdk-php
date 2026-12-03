<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Input;

use Aws\Services\Iam\Schemas;
use Aws\Services\Iam\Shape\ContextProvider;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateOpenIDConnectProviderRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#CreateOpenIDConnectProviderRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_URL;
    private static Schema $SCHEMA_CLIENT_ID_LIST;
    private static Schema $SCHEMA_THUMBPRINT_LIST;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_CONTEXT_PROVIDER;
    private static Schema $SCHEMA_IDENTITY_CENTER_INSTANCE_ARN;

    /**
     * @param ?string $url The URL of the identity provider. The URL must begin with https:// and should correspond to the
     *        iss claim in the provider's OpenID Connect ID tokens. Per the OIDC standard, path components are allowed but
     * query
     *        parameters are not. Typically the URL consists of only a hostname, like https://server.example.org or
     *        https://example.com. The URL should not contain a port number. You cannot register the same provider multiple
     * times
     *        in a single Amazon Web Services account. If you try to submit a URL that has already been used for an OpenID
     * Connect
     *        provider in the Amazon Web Services account, you will get an error.
     * @param list<string>|null $clientIDList
     * @param list<string>|null $thumbprintList
     * @param list<\Aws\Services\Iam\Shape\Tag>|null $tags
     * @param ?ContextProvider $contextProvider The trusted identity propagation context provider configuration to associate
     *        with the OpenID Connect (OIDC) provider. The context provider defines how the subject is derived and how keys
     * from
     *        the provider's token are mapped into trusted context keys. Specifying a context provider enables trusted
     * identity
     *        propagation for the provider. For more information, see ContextProvider.
     * @param ?string $identityCenterInstanceArn The Amazon Resource Name (ARN) of the IAM Identity Center instance to
     *        associate with the OpenID Connect (OIDC) provider. If you specify this parameter, you must also specify
     *        ContextProvider. For the format, see InstanceMetadata in the IAM Identity Center API Reference.
     */
    public function __construct(
        public readonly ?string $url = null,
        public readonly ?array $clientIDList = null,
        public readonly ?array $thumbprintList = null,
        public readonly ?array $tags = null,
        public readonly ?ContextProvider $contextProvider = null,
        public readonly ?string $identityCenterInstanceArn = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createOpenIDConnectProviderRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_URL = $m[0];
        self::$SCHEMA_CLIENT_ID_LIST = $m[1];
        self::$SCHEMA_THUMBPRINT_LIST = $m[2];
        self::$SCHEMA_TAGS = $m[3];
        self::$SCHEMA_CONTEXT_PROVIDER = $m[4];
        self::$SCHEMA_IDENTITY_CENTER_INSTANCE_ARN = $m[5];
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
        if (isset($this->url)) {
            $serializer->serializeString(self::$SCHEMA_URL, $this->url, 0);
        }
        if (isset($this->clientIDList)) {
            $serializer->serializeList(self::$SCHEMA_CLIENT_ID_LIST, $this->clientIDList, 1);
        }
        if (isset($this->thumbprintList)) {
            $serializer->serializeList(self::$SCHEMA_THUMBPRINT_LIST, $this->thumbprintList, 2);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 3);
        }
        if (isset($this->contextProvider)) {
            $serializer->serializeStruct(self::$SCHEMA_CONTEXT_PROVIDER, $this->contextProvider, 4);
        }
        if (isset($this->identityCenterInstanceArn)) {
            $serializer->serializeString(self::$SCHEMA_IDENTITY_CENTER_INSTANCE_ARN, $this->identityCenterInstanceArn, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->url,
            1 => $this->clientIDList,
            2 => $this->thumbprintList,
            3 => $this->tags,
            4 => $this->contextProvider,
            5 => $this->identityCenterInstanceArn,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->url,
            $this->clientIDList,
            $this->thumbprintList,
            $this->tags,
            $this->contextProvider,
            $this->identityCenterInstanceArn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
