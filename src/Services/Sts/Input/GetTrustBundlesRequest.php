<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Input;

use Aws\Services\Sts\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class GetTrustBundlesRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sts#GetTrustBundlesRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PROVIDER_ARN;

    /**
     * @param ?string $providerArn The Amazon Resource Name (ARN) of the workload identity provider. The ARN of a provider
     *        that an account owns contains the account ID, and the ARN of a provider that an organization owns contains the
     *        organization ID in place of the account ID. For example:
     *        arn:aws:iam::444455556666:workload-identity-provider/provider-id
     *        arn:aws:iam::o-a1b2c3d4e5:workload-identity-provider/provider-id If the value isn't a valid workload identity
     *        provider ARN, the request fails with a validation error.
     */
    public function __construct(
        public readonly ?string $providerArn = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getTrustBundlesRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PROVIDER_ARN = $m[0];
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
        if (isset($this->providerArn)) {
            $serializer->serializeString(self::$SCHEMA_PROVIDER_ARN, $this->providerArn, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->providerArn,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->providerArn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
