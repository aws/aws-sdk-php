<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Information about the client certificate to be used for authentication.
 */
final class CertificateAuthenticationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CertificateAuthenticationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CLIENT_ROOT_CERTIFICATE_CHAIN_ARN;

    /**
     * @param ?string $clientRootCertificateChainArn The ARN of the client certificate. The certificate must be signed by a
     *        certificate authority (CA) and it must be provisioned in Certificate Manager (ACM).
     */
    public function __construct(
        public readonly ?string $clientRootCertificateChainArn = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::certificateAuthenticationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CLIENT_ROOT_CERTIFICATE_CHAIN_ARN = $m[0];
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
        if (isset($this->clientRootCertificateChainArn)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_ROOT_CERTIFICATE_CHAIN_ARN, $this->clientRootCertificateChainArn, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->clientRootCertificateChainArn,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->clientRootCertificateChainArn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
