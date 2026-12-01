<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\ClientCertificateRevocationListStatus;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class ExportClientVpnClientCertificateRevocationListResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ExportClientVpnClientCertificateRevocationListResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CERTIFICATE_REVOCATION_LIST;
    private static Schema $SCHEMA_STATUS;

    /**
     * @param ?string $certificateRevocationList Information about the client certificate revocation list.
     * @param ?ClientCertificateRevocationListStatus $status The current state of the client certificate revocation list.
     */
    public function __construct(
        public readonly ?string $certificateRevocationList = null,
        public readonly ?ClientCertificateRevocationListStatus $status = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::exportClientVpnClientCertificateRevocationListResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CERTIFICATE_REVOCATION_LIST = $m[0];
        self::$SCHEMA_STATUS = $m[1];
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
        if (isset($this->certificateRevocationList)) {
            $serializer->serializeString(self::$SCHEMA_CERTIFICATE_REVOCATION_LIST, $this->certificateRevocationList, 0);
        }
        if (isset($this->status)) {
            $serializer->serializeStruct(self::$SCHEMA_STATUS, $this->status, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->certificateRevocationList,
            1 => $this->status,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->certificateRevocationList,
            $this->status
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
