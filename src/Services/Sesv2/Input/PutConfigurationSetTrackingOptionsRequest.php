<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\HttpsPolicy;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * A request to add a custom domain for tracking open and click events to a configuration set.
 */
final class PutConfigurationSetTrackingOptionsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#PutConfigurationSetTrackingOptionsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CONFIGURATION_SET_NAME;
    private static Schema $SCHEMA_CUSTOM_REDIRECT_DOMAIN;
    private static Schema $SCHEMA_HTTPS_POLICY;

    public readonly ?HttpsPolicy $httpsPolicy;

    /**
     * @param ?string $configurationSetName The name of the configuration set.
     * @param ?string $customRedirectDomain The domain to use to track open and click events.
     */
    public function __construct(
        public readonly ?string $configurationSetName = null,
        public readonly ?string $customRedirectDomain = null,
        HttpsPolicy|string|null $httpsPolicy = null
    ) {
        $this->httpsPolicy = $httpsPolicy === null || $httpsPolicy instanceof HttpsPolicy ? $httpsPolicy : HttpsPolicy::fromValue($httpsPolicy);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::putConfigurationSetTrackingOptionsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CONFIGURATION_SET_NAME = $m[0];
        self::$SCHEMA_CUSTOM_REDIRECT_DOMAIN = $m[1];
        self::$SCHEMA_HTTPS_POLICY = $m[2];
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
        if (isset($this->customRedirectDomain)) {
            $serializer->serializeString(self::$SCHEMA_CUSTOM_REDIRECT_DOMAIN, $this->customRedirectDomain, 1);
        }
        if (isset($this->httpsPolicy)) {
            $serializer->serializeString(self::$SCHEMA_HTTPS_POLICY, $this->httpsPolicy->value, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->configurationSetName,
            1 => $this->customRedirectDomain,
            2 => $this->httpsPolicy,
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
            $this->customRedirectDomain,
            $this->httpsPolicy
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
