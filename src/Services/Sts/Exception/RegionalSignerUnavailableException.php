<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Exception;

use Aws\Services\Sts\Schemas;
use Smithy\Core\Exception\ErrorFault;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * The workload identity provider has a signer of the requested type, but no signer in the Amazon Web Services Region
 * that you sent the request to can sign it right now. This can happen for the following reasons: The signer isn't
 * active yet. A newly added signer doesn't start signing until its scheduled start time. Retry the request after that
 * time. The certificate authority (CA) that the signer uses for GetCertificate can't issue certificates in this Region,
 * for example because you disabled the CA, it expired, or it doesn't exist in this Region. Make sure that the signing
 * CA is active and properly configured, or ask your administrator to check its status. The account that owns the
 * workload identity provider for GetCertificate isn't active. For example, the account is suspended or closed.
 */
final class RegionalSignerUnavailableException extends StsException implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sts#RegionalSignerUnavailableException';
    public const AWS_QUERY_ERROR_CODE = 'RegionalSignerUnavailableException';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_MESSAGE;

    private readonly ?string $modeledMessage;

    public function __construct(
        ?string $message = null
    ) {
        parent::__construct($message ?? '', ErrorFault::Client);
        $this->modeledMessage = $message;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::regionalSignerUnavailableException();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_MESSAGE = $m[0];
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
        if (isset($this->modeledMessage)) {
            $serializer->serializeString(self::$SCHEMA_MESSAGE, $this->modeledMessage, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->modeledMessage,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->modeledMessage
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
