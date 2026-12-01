<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Specific access configuration settings that tell Lambda how to authenticate with your schema registry. If you're
 * working with an Glue schema registry, don't provide authentication details in this object. Instead, ensure that your
 * execution role has the required permissions for Lambda to access your cluster. If you're working with a Confluent
 * schema registry, choose the authentication method in the Type field, and provide the Secrets Manager secret ARN in
 * the URI field.
 */
final class KafkaSchemaRegistryAccessConfig implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#KafkaSchemaRegistryAccessConfig';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TYPE;
    private static Schema $SCHEMA_URI;

    public readonly ?KafkaSchemaRegistryAuthType $type;

    /**
     * @param ?KafkaSchemaRegistryAuthType $type The type of authentication Lambda uses to access your schema registry.
     *        BASIC_AUTH – The Secrets Manager ARN of your secret key used for basic authentication with your Confluent
     * schema
     *        registry. CLIENT_CERTIFICATE_TLS_AUTH – The Secrets Manager ARN of your secret key containing the
     * certificate chain
     *        (X.509 PEM), private key (PKCS#8 PEM), and private key password (optional) used for mutual TLS authentication
     * with
     *        your Confluent schema registry. SERVER_ROOT_CA_CERTIFICATE – The Secrets Manager ARN of your secret key
     * containing
     *        the root CA certificate (X.509 PEM) used for TLS encryption with your Confluent schema registry.
     * OAUTHBEARER_AUTH –
     *        The Secrets Manager ARN of your secret key containing the OAuth 2.0 credentials that Lambda uses to acquire an
     * access
     *        token for your Confluent schema registry. For the contents of the secret, see Configuring the OAuth secret.
     * @param ?string $uRI The URI of the secret (Secrets Manager secret ARN) to authenticate with your schema registry.
     */
    public function __construct(
        KafkaSchemaRegistryAuthType|string|null $type = null,
        public readonly ?string $uRI = null
    ) {
        $this->type = $type === null || $type instanceof KafkaSchemaRegistryAuthType ? $type : KafkaSchemaRegistryAuthType::fromValue($type);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::kafkaSchemaRegistryAccessConfig();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TYPE = $m[0];
        self::$SCHEMA_URI = $m[1];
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
        if (isset($this->type)) {
            $serializer->serializeString(self::$SCHEMA_TYPE, $this->type->value, 0);
        }
        if (isset($this->uRI)) {
            $serializer->serializeString(self::$SCHEMA_URI, $this->uRI, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->type,
            1 => $this->uRI,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->type,
            $this->uRI
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
