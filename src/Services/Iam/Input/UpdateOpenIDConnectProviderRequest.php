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

final class UpdateOpenIDConnectProviderRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#UpdateOpenIDConnectProviderRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_OPEN_ID_CONNECT_PROVIDER_ARN;
    private static Schema $SCHEMA_CONTEXT_PROVIDER;
    private static Schema $SCHEMA_IDENTITY_CENTER_INSTANCE_ARN;
    private static Schema $SCHEMA_REMOVE_CONTEXT_PROVIDER;
    private static Schema $SCHEMA_REMOVE_IDENTITY_CENTER_INSTANCE;

    /**
     * @param ?string $openIDConnectProviderArn The Amazon Resource Name (ARN) of the IAM OIDC provider resource object to
     *        update. You can get a list of OIDC provider resource ARNs by using the ListOpenIDConnectProviders operation.
     * For more
     *        information about ARNs, see Amazon Resource Names (ARNs) in the Amazon Web Services General Reference.
     * @param ?ContextProvider $contextProvider The trusted identity propagation context provider configuration to set on
     *        the OIDC provider. This configuration defines the subject mapping and the source-to-target key mappings that
     * are used
     *        when trusted context is injected. For more information, see ContextProvider. To remove the existing context
     * provider
     *        instead of replacing it, use RemoveContextProvider. Do not specify both ContextProvider and
     * RemoveContextProvider in
     *        the same request.
     * @param ?string $identityCenterInstanceArn The Amazon Resource Name (ARN) of the IAM Identity Center instance to
     *        associate with the OIDC provider. For the format, see InstanceMetadata in the IAM Identity Center API
     * Reference. To
     *        disassociate the currently associated instance instead of changing it, use RemoveIdentityCenterInstance. Do
     * not
     *        specify both IdentityCenterInstanceArn and RemoveIdentityCenterInstance in the same request.
     * @param ?bool $removeContextProvider Specifies whether to remove the existing context provider configuration from the
     *        OIDC provider. Set this value to true to remove the context provider. This parameter is mutually exclusive
     * with
     *        ContextProvider. In a single request, specify either a new ContextProvider value or RemoveContextProvider, but
     * not
     *        both.
     * @param ?bool $removeIdentityCenterInstance Specifies whether to disassociate the IAM Identity Center instance from
     *        the OIDC provider. Set this value to true to remove the association. This parameter is mutually exclusive with
     *        IdentityCenterInstanceArn. In a single request, specify either a new IdentityCenterInstanceArn value or
     *        RemoveIdentityCenterInstance, but not both.
     */
    public function __construct(
        public readonly ?string $openIDConnectProviderArn = null,
        public readonly ?ContextProvider $contextProvider = null,
        public readonly ?string $identityCenterInstanceArn = null,
        public readonly ?bool $removeContextProvider = null,
        public readonly ?bool $removeIdentityCenterInstance = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::updateOpenIDConnectProviderRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_OPEN_ID_CONNECT_PROVIDER_ARN = $m[0];
        self::$SCHEMA_CONTEXT_PROVIDER = $m[1];
        self::$SCHEMA_IDENTITY_CENTER_INSTANCE_ARN = $m[2];
        self::$SCHEMA_REMOVE_CONTEXT_PROVIDER = $m[3];
        self::$SCHEMA_REMOVE_IDENTITY_CENTER_INSTANCE = $m[4];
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
        if (isset($this->contextProvider)) {
            $serializer->serializeStruct(self::$SCHEMA_CONTEXT_PROVIDER, $this->contextProvider, 1);
        }
        if (isset($this->identityCenterInstanceArn)) {
            $serializer->serializeString(self::$SCHEMA_IDENTITY_CENTER_INSTANCE_ARN, $this->identityCenterInstanceArn, 2);
        }
        if (isset($this->removeContextProvider)) {
            $serializer->serializeBoolean(self::$SCHEMA_REMOVE_CONTEXT_PROVIDER, $this->removeContextProvider, 3);
        }
        if (isset($this->removeIdentityCenterInstance)) {
            $serializer->serializeBoolean(self::$SCHEMA_REMOVE_IDENTITY_CENTER_INSTANCE, $this->removeIdentityCenterInstance, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->openIDConnectProviderArn,
            1 => $this->contextProvider,
            2 => $this->identityCenterInstanceArn,
            3 => $this->removeContextProvider,
            4 => $this->removeIdentityCenterInstance,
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
            $this->contextProvider,
            $this->identityCenterInstanceArn,
            $this->removeContextProvider,
            $this->removeIdentityCenterInstance
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
