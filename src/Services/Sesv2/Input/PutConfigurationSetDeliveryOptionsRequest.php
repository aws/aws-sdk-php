<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\SharedPoolDeliveryMode;
use Aws\Services\Sesv2\Shape\TlsPolicy;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * A request to associate a configuration set with a dedicated IP pool.
 */
final class PutConfigurationSetDeliveryOptionsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#PutConfigurationSetDeliveryOptionsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CONFIGURATION_SET_NAME;
    private static Schema $SCHEMA_TLS_POLICY;
    private static Schema $SCHEMA_SENDING_POOL_NAME;
    private static Schema $SCHEMA_MAX_DELIVERY_SECONDS;
    private static Schema $SCHEMA_SHARED_POOL_DELIVERY_MODE;

    public readonly ?TlsPolicy $tlsPolicy;
    public readonly ?SharedPoolDeliveryMode $sharedPoolDeliveryMode;

    /**
     * @param ?string $configurationSetName The name of the configuration set to associate with a dedicated IP pool.
     * @param ?TlsPolicy $tlsPolicy Specifies whether messages that use the configuration set are required to use Transport
     *        Layer Security (TLS). If the value is REQUIRE, messages are only delivered if a TLS connection can be
     * established. If
     *        the value is OPTIONAL, messages can be delivered in plain text if a TLS connection can't be established.
     * @param ?string $sendingPoolName The name of the dedicated IP pool to associate with the configuration set.
     * @param ?int $maxDeliverySeconds The maximum amount of time, in seconds, that Amazon SES API v2 will attempt delivery
     *        of email. If specified, the value must greater than or equal to 300 seconds (5 minutes) and less than or equal
     * to
     *        50400 seconds (840 minutes).
     * @param ?SharedPoolDeliveryMode $sharedPoolDeliveryMode The shared pool delivery mode for email that you send with the
     *        configuration set from shared IP addresses. This setting overrides the shared pool delivery mode of your
     * account. Can
     *        be one of the following: GLOBAL – Amazon SES delivers from your sending Region first and, when it improves
     * your
     *        deliverability, also uses Amazon SES shared IP addresses with established sending history in other Amazon Web
     *        Services Regions within the same Amazon Web Services partition. REGIONAL – Amazon SES delivers your email
     * only from
     *        shared IP addresses in your sending Region. ACCOUNT – The configuration set uses the shared pool delivery
     * mode of
     *        your account. If you don't specify a value, the current value doesn't change.
     */
    public function __construct(
        public readonly ?string $configurationSetName = null,
        TlsPolicy|string|null $tlsPolicy = null,
        public readonly ?string $sendingPoolName = null,
        public readonly ?int $maxDeliverySeconds = null,
        SharedPoolDeliveryMode|string|null $sharedPoolDeliveryMode = null
    ) {
        $this->tlsPolicy = $tlsPolicy === null || $tlsPolicy instanceof TlsPolicy ? $tlsPolicy : TlsPolicy::fromValue($tlsPolicy);
        $this->sharedPoolDeliveryMode = $sharedPoolDeliveryMode === null || $sharedPoolDeliveryMode instanceof SharedPoolDeliveryMode ? $sharedPoolDeliveryMode : SharedPoolDeliveryMode::fromValue($sharedPoolDeliveryMode);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::putConfigurationSetDeliveryOptionsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CONFIGURATION_SET_NAME = $m[0];
        self::$SCHEMA_TLS_POLICY = $m[1];
        self::$SCHEMA_SENDING_POOL_NAME = $m[2];
        self::$SCHEMA_MAX_DELIVERY_SECONDS = $m[3];
        self::$SCHEMA_SHARED_POOL_DELIVERY_MODE = $m[4];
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
        if (isset($this->configurationSetName)) {
            $serializer->serializeString(self::$SCHEMA_CONFIGURATION_SET_NAME, $this->configurationSetName, 0);
        }
        if (isset($this->tlsPolicy)) {
            $serializer->serializeString(self::$SCHEMA_TLS_POLICY, $this->tlsPolicy->value, 1);
        }
        if (isset($this->sendingPoolName)) {
            $serializer->serializeString(self::$SCHEMA_SENDING_POOL_NAME, $this->sendingPoolName, 2);
        }
        if (isset($this->maxDeliverySeconds)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_DELIVERY_SECONDS, $this->maxDeliverySeconds, 3);
        }
        if (isset($this->sharedPoolDeliveryMode)) {
            $serializer->serializeString(self::$SCHEMA_SHARED_POOL_DELIVERY_MODE, $this->sharedPoolDeliveryMode->value, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->configurationSetName,
            1 => $this->tlsPolicy,
            2 => $this->sendingPoolName,
            3 => $this->maxDeliverySeconds,
            4 => $this->sharedPoolDeliveryMode,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->configurationSetName,
            $this->tlsPolicy,
            $this->sendingPoolName,
            $this->maxDeliverySeconds,
            $this->sharedPoolDeliveryMode
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
