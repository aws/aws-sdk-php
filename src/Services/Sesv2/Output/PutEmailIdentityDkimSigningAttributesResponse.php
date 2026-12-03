<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Output;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\DkimStatus;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * If the action is successful, the service sends back an HTTP 200 response. The following data is returned in JSON
 * format by the service.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class PutEmailIdentityDkimSigningAttributesResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#PutEmailIdentityDkimSigningAttributesResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DKIM_STATUS;
    private static Schema $SCHEMA_DKIM_TOKENS;
    private static Schema $SCHEMA_SIGNING_HOSTED_ZONE;

    public readonly ?DkimStatus $dkimStatus;

    /**
     * @param ?DkimStatus $dkimStatus The DKIM authentication status of the identity. Amazon SES determines the
     *        authentication status by searching for specific records in the DNS configuration for your domain. If you used
     * Easy
     *        DKIM to set up DKIM authentication, Amazon SES tries to find three unique CNAME records in the DNS
     * configuration for
     *        your domain. If you provided a public key to perform DKIM authentication, Amazon SES tries to find a TXT
     * record that
     *        uses the selector that you specified. The value of the TXT record must be a public key that's paired with the
     * private
     *        key that you specified in the process of creating the identity. The status can be one of the following:
     * PENDING –
     *        The verification process was initiated, but Amazon SES hasn't yet detected the DKIM records in the DNS
     * configuration
     *        for the domain. SUCCESS – The verification process completed successfully. FAILED – The verification
     * process
     *        failed. This typically occurs when Amazon SES fails to find the DKIM records in the DNS configuration of the
     * domain.
     *        TEMPORARY_FAILURE – A temporary issue is preventing Amazon SES from determining the DKIM authentication
     * status of
     *        the domain. NOT_STARTED – The DKIM verification process hasn't been initiated for the domain.
     * @param list<string>|null $dkimTokens
     * @param ?string $signingHostedZone The hosted zone where Amazon SES publishes the DKIM public key TXT records for this
     *        email identity. This value indicates the DNS zone that customers must reference when configuring their CNAME
     * records
     *        for DKIM authentication. When configuring DKIM for your domain, create CNAME records in your DNS that point to
     * the
     *        selectors in this hosted zone. For example: selector1._domainkey.yourdomain.com CNAME selector1.
     *        selector2._domainkey.yourdomain.com CNAME selector2. selector3._domainkey.yourdomain.com CNAME selector3.
     */
    public function __construct(
        DkimStatus|string|null $dkimStatus = null,
        public readonly ?array $dkimTokens = null,
        public readonly ?string $signingHostedZone = null
    ) {
        $this->dkimStatus = $dkimStatus === null || $dkimStatus instanceof DkimStatus ? $dkimStatus : DkimStatus::fromValue($dkimStatus);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::putEmailIdentityDkimSigningAttributesResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DKIM_STATUS = $m[0];
        self::$SCHEMA_DKIM_TOKENS = $m[1];
        self::$SCHEMA_SIGNING_HOSTED_ZONE = $m[2];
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
        if (isset($this->dkimStatus)) {
            $serializer->serializeString(self::$SCHEMA_DKIM_STATUS, $this->dkimStatus->value, 0);
        }
        if (isset($this->dkimTokens)) {
            $serializer->serializeList(self::$SCHEMA_DKIM_TOKENS, $this->dkimTokens, 1);
        }
        if (isset($this->signingHostedZone)) {
            $serializer->serializeString(self::$SCHEMA_SIGNING_HOSTED_ZONE, $this->signingHostedZone, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->dkimStatus,
            1 => $this->dkimTokens,
            2 => $this->signingHostedZone,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->dkimStatus,
            $this->dkimTokens,
            $this->signingHostedZone
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
