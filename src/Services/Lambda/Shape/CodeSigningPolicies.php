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
 * Code signing configuration policies specify the validation failure action for signature mismatch or expiry.
 */
final class CodeSigningPolicies implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#CodeSigningPolicies';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_UNTRUSTED_ARTIFACT_ON_DEPLOYMENT;

    public readonly ?CodeSigningPolicy $untrustedArtifactOnDeployment;

    /**
     * @param ?CodeSigningPolicy $untrustedArtifactOnDeployment Code signing configuration policy for deployment validation
     *        failure. If you set the policy to Enforce, Lambda blocks the deployment request if signature validation checks
     * fail.
     *        If you set the policy to Warn, Lambda allows the deployment and issues a new Amazon CloudWatch metric
     *        (SignatureValidationErrors) and also stores the warning in the CloudTrail log. Default value: Warn
     */
    public function __construct(
        CodeSigningPolicy|string|null $untrustedArtifactOnDeployment = null
    ) {
        $this->untrustedArtifactOnDeployment = $untrustedArtifactOnDeployment === null || $untrustedArtifactOnDeployment instanceof CodeSigningPolicy ? $untrustedArtifactOnDeployment : CodeSigningPolicy::fromValue($untrustedArtifactOnDeployment);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::codeSigningPolicies();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_UNTRUSTED_ARTIFACT_ON_DEPLOYMENT = $m[0];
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
        if (isset($this->untrustedArtifactOnDeployment)) {
            $serializer->serializeString(self::$SCHEMA_UNTRUSTED_ARTIFACT_ON_DEPLOYMENT, $this->untrustedArtifactOnDeployment->value, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->untrustedArtifactOnDeployment,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->untrustedArtifactOnDeployment
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
