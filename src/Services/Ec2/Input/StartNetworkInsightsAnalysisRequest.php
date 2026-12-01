<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class StartNetworkInsightsAnalysisRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#StartNetworkInsightsAnalysisRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NETWORK_INSIGHTS_PATH_ID;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_ADDITIONAL_ACCOUNTS;
    private static Schema $SCHEMA_FILTER_IN_ARNS;
    private static Schema $SCHEMA_FILTER_OUT_ARNS;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;

    /**
     * @param ?string $networkInsightsPathId The ID of the path.
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see How to ensure idempotency.
     * @param list<string>|null $additionalAccounts
     * @param list<string>|null $filterInArns
     * @param list<string>|null $filterOutArns
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     */
    public function __construct(
        public readonly ?string $networkInsightsPathId = null,
        public readonly ?string $clientToken = null,
        public readonly ?array $additionalAccounts = null,
        public readonly ?array $filterInArns = null,
        public readonly ?array $filterOutArns = null,
        public readonly ?bool $dryRun = null,
        public readonly ?array $tagSpecifications = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::startNetworkInsightsAnalysisRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NETWORK_INSIGHTS_PATH_ID = $m[0];
        self::$SCHEMA_CLIENT_TOKEN = $m[1];
        self::$SCHEMA_ADDITIONAL_ACCOUNTS = $m[2];
        self::$SCHEMA_FILTER_IN_ARNS = $m[3];
        self::$SCHEMA_FILTER_OUT_ARNS = $m[4];
        self::$SCHEMA_DRY_RUN = $m[5];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[6];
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
        if (isset($this->networkInsightsPathId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INSIGHTS_PATH_ID, $this->networkInsightsPathId, 0);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 1);
        }
        if (isset($this->additionalAccounts)) {
            $serializer->serializeList(self::$SCHEMA_ADDITIONAL_ACCOUNTS, $this->additionalAccounts, 2);
        }
        if (isset($this->filterInArns)) {
            $serializer->serializeList(self::$SCHEMA_FILTER_IN_ARNS, $this->filterInArns, 3);
        }
        if (isset($this->filterOutArns)) {
            $serializer->serializeList(self::$SCHEMA_FILTER_OUT_ARNS, $this->filterOutArns, 4);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 5);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->networkInsightsPathId,
            1 => $this->clientToken,
            2 => $this->additionalAccounts,
            3 => $this->filterInArns,
            4 => $this->filterOutArns,
            5 => $this->dryRun,
            6 => $this->tagSpecifications,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->networkInsightsPathId,
            $this->clientToken,
            $this->additionalAccounts,
            $this->filterInArns,
            $this->filterOutArns,
            $this->dryRun,
            $this->tagSpecifications
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
