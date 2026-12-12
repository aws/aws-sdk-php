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
 * To secure and define access to your event source, you can specify the authentication protocol, VPC components, or
 * virtual host.
 */
final class SourceAccessConfiguration implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#SourceAccessConfiguration';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TYPE;
    private static Schema $SCHEMA_URI;

    public readonly ?SourceAccessType $type;

    /**
     * @param ?SourceAccessType $type The type of authentication protocol, VPC components, or virtual host for your event
     *        source. For example: &quot;Type&quot;:&quot;SASL_SCRAM_512_AUTH&quot;. BASIC_AUTH – (Amazon MQ) The Secrets
     * Manager secret that stores
     *        your broker credentials. BASIC_AUTH – (Self-managed Apache Kafka) The Secrets Manager ARN of your secret key
     * used
     *        for SASL/PLAIN authentication of your Apache Kafka brokers. VPC_SUBNET – (Self-managed Apache Kafka) The
     * subnets
     *        associated with your VPC. Lambda connects to these subnets to fetch data from your self-managed Apache Kafka
     * cluster.
     *        VPC_SECURITY_GROUP – (Self-managed Apache Kafka) The VPC security group used to manage access to your
     * self-managed
     *        Apache Kafka brokers. SASL_SCRAM_256_AUTH – (Self-managed Apache Kafka) The Secrets Manager ARN of your
     * secret key
     *        used for SASL SCRAM-256 authentication of your self-managed Apache Kafka brokers. SASL_SCRAM_512_AUTH –
     * (Amazon
     *        MSK, Self-managed Apache Kafka) The Secrets Manager ARN of your secret key used for SASL SCRAM-512
     * authentication of
     *        your self-managed Apache Kafka brokers. VIRTUAL_HOST –- (RabbitMQ) The name of the virtual host in your
     * RabbitMQ
     *        broker. Lambda uses this RabbitMQ host as the event source. This property cannot be specified in an
     *        UpdateEventSourceMapping API call. CLIENT_CERTIFICATE_TLS_AUTH – (Amazon MSK, self-managed Apache Kafka) The
     *        Secrets Manager ARN of your secret key containing the certificate chain (X.509 PEM), private key (PKCS#8 PEM),
     * and
     *        private key password (optional) used for mutual TLS authentication of your MSK/Apache Kafka brokers.
     *        SERVER_ROOT_CA_CERTIFICATE – (Self-managed Apache Kafka) The Secrets Manager ARN of your secret key
     * containing the
     *        root CA certificate (X.509 PEM) used for TLS encryption of your Apache Kafka brokers. OAUTHBEARER_AUTH –
     *        (Self-managed Apache Kafka) The Secrets Manager ARN of your secret key containing the OAuth 2.0 credentials
     * that
     *        Lambda uses for SASL/OAUTHBEARER authentication with your Apache Kafka brokers. For the contents of the
     * secret, see
     *        Configuring the OAuth secret. OAUTHBEARER_SCOPE – (Self-managed Apache Kafka) The OAuth 2.0 scope that
     * Lambda
     *        requests when it acquires an access token. The URI field holds the scope value, not a secret ARN. This type
     * requires
     *        OAUTHBEARER_AUTH. OAUTHBEARER_AUDIENCE – (Self-managed Apache Kafka) The OAuth 2.0 audience that Lambda
     * requests
     *        when it acquires an access token. The URI field holds the audience value, not a secret ARN. This type requires
     * either
     *        OAUTHBEARER_AUTH or IAM_OAUTHBEARER_AUTH. OAUTHBEARER_LOGICAL_CLUSTER – (Self-managed Apache Kafka) The
     * logical
     *        cluster identifier that Lambda sends to a Confluent Cloud broker. The URI field holds the identifier, not a
     * secret
     *        ARN. This type requires OAUTHBEARER_AUTH. OAUTHBEARER_IDENTITY_POOL – (Self-managed Apache Kafka) The
     * identity pool
     *        identifier that Lambda sends to a Confluent Cloud broker. The URI field holds the identifier, not a secret
     * ARN. This
     *        type requires OAUTHBEARER_AUTH. IAM_AUTH – (Self-managed Apache Kafka) Authenticate with Identity and Access
     *        Management (IAM). Your function's execution role signs each connection, so there is no secret to provide. Omit
     * the
     *        URI field for this type. IAM_OAUTHBEARER_AUTH – (Self-managed Apache Kafka) Authenticate with an Amazon Web
     *        Services web identity token over SASL/OAUTHBEARER. Lambda requests the token for your function's execution
     * role, so
     *        there is no secret to provide. Omit the URI field for this type. This type requires OAUTHBEARER_AUDIENCE and
     * does not
     *        support the other OAUTHBEARER types.
     * @param ?string $uRI The value for your chosen configuration in Type. For example: &quot;URI&quot;:
     *        &quot;arn:aws:secretsmanager:us-east-1:01234567890:secret:MyBrokerSecretName&quot;.
     */
    public function __construct(
        SourceAccessType|string|null $type = null,
        public readonly ?string $uRI = null
    ) {
        $this->type = $type === null || $type instanceof SourceAccessType ? $type : SourceAccessType::fromValue($type);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::sourceAccessConfiguration();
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
