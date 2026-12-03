<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Output;

use Aws\Services\Iam\Schemas;
use Aws\Services\Iam\Shape\ContextProvider;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * Contains the response to a successful GetOpenIDConnectProvider request.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class GetOpenIDConnectProviderResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#GetOpenIDConnectProviderResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_URL;
    private static Schema $SCHEMA_CLIENT_ID_LIST;
    private static Schema $SCHEMA_THUMBPRINT_LIST;
    private static Schema $SCHEMA_CREATE_DATE;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_CONTEXT_PROVIDER;
    private static Schema $SCHEMA_IDENTITY_CENTER_INSTANCE_ARN;
    private static Schema $SCHEMA_IDENTITY_STORE_ARN;

    /**
     * @param ?string $url The URL that the IAM OIDC provider resource object is associated with. For more information, see
     *        CreateOpenIDConnectProvider.
     * @param list<string>|null $clientIDList
     * @param list<string>|null $thumbprintList
     * @param ?float $createDate The date and time when the IAM OIDC provider resource object was created in the Amazon Web
     *        Services account.
     * @param list<\Aws\Services\Iam\Shape\Tag>|null $tags
     * @param ?ContextProvider $contextProvider The trusted identity propagation context provider configuration associated
     *        with the IAM OIDC provider resource object. For more information, see ContextProvider. This element is
     * returned only
     *        when a trusted identity propagation context provider is configured for the OIDC provider.
     * @param ?string $identityCenterInstanceArn The Amazon Resource Name (ARN) of the IAM Identity Center instance
     *        associated with the IAM OIDC provider resource object. For the format, see InstanceMetadata in the IAM
     * Identity
     *        Center API Reference. This element is returned only when an IAM Identity Center instance is associated with
     * the OIDC
     *        provider.
     * @param ?string $identityStoreArn The Amazon Resource Name (ARN) of the identity store that is resolved from the
     *        associated IAM Identity Center instance. For the format, see InstanceMetadata in the IAM Identity Center API
     *        Reference. This element is returned only when an IAM Identity Center instance is associated with the OIDC
     * provider.
     */
    public function __construct(
        public readonly ?string $url = null,
        public readonly ?array $clientIDList = null,
        public readonly ?array $thumbprintList = null,
        public readonly ?float $createDate = null,
        public readonly ?array $tags = null,
        public readonly ?ContextProvider $contextProvider = null,
        public readonly ?string $identityCenterInstanceArn = null,
        public readonly ?string $identityStoreArn = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getOpenIDConnectProviderResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_URL = $m[0];
        self::$SCHEMA_CLIENT_ID_LIST = $m[1];
        self::$SCHEMA_THUMBPRINT_LIST = $m[2];
        self::$SCHEMA_CREATE_DATE = $m[3];
        self::$SCHEMA_TAGS = $m[4];
        self::$SCHEMA_CONTEXT_PROVIDER = $m[5];
        self::$SCHEMA_IDENTITY_CENTER_INSTANCE_ARN = $m[6];
        self::$SCHEMA_IDENTITY_STORE_ARN = $m[7];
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
        if (isset($this->createDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATE_DATE, $this->createDate, 3);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 4);
        }
        if (isset($this->contextProvider)) {
            $serializer->serializeStruct(self::$SCHEMA_CONTEXT_PROVIDER, $this->contextProvider, 5);
        }
        if (isset($this->identityCenterInstanceArn)) {
            $serializer->serializeString(self::$SCHEMA_IDENTITY_CENTER_INSTANCE_ARN, $this->identityCenterInstanceArn, 6);
        }
        if (isset($this->identityStoreArn)) {
            $serializer->serializeString(self::$SCHEMA_IDENTITY_STORE_ARN, $this->identityStoreArn, 7);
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
            3 => $this->createDate,
            4 => $this->tags,
            5 => $this->contextProvider,
            6 => $this->identityCenterInstanceArn,
            7 => $this->identityStoreArn,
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
            $this->createDate,
            $this->tags,
            $this->contextProvider,
            $this->identityCenterInstanceArn,
            $this->identityStoreArn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
