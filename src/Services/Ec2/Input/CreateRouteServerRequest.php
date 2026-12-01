<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\RouteServerPersistRoutesAction;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateRouteServerRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateRouteServerRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_AMAZON_SIDE_ASN;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_PERSIST_ROUTES;
    private static Schema $SCHEMA_PERSIST_ROUTES_DURATION;
    private static Schema $SCHEMA_SNS_NOTIFICATIONS_ENABLED;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;

    public readonly ?RouteServerPersistRoutesAction $persistRoutes;

    /**
     * @param ?int $amazonSideAsn The private Autonomous System Number (ASN) for the Amazon side of the BGP session. Valid
     *        values are from 1 to 4294967295. We recommend using a private ASN in the 64512–65534 (16-bit ASN) or
     *        4200000000–4294967294 (32-bit ASN) range.
     * @param ?string $clientToken Unique, case-sensitive identifier to ensure idempotency of the request.
     * @param ?bool $dryRun A check for whether you have the required permissions for the action without actually making the
     *        request and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?RouteServerPersistRoutesAction $persistRoutes Indicates whether routes should be persisted after all BGP
     *        sessions are terminated.
     * @param ?int $persistRoutesDuration The number of minutes a route server will wait after BGP is re-established to
     *        unpersist the routes in the FIB and RIB. Value must be in the range of 1-5. Required if PersistRoutes is
     * enabled. If
     *        you set the duration to 1 minute, then when your network appliance re-establishes BGP with route server, it
     * has 1
     *        minute to relearn it's adjacent network and advertise those routes to route server before route server resumes
     * normal
     *        functionality. In most cases, 1 minute is probably sufficient. If, however, you have concerns that your BGP
     * network
     *        may not be capable of fully re-establishing and re-learning everything in 1 minute, you can increase the
     * duration up
     *        to 5 minutes.
     * @param ?bool $snsNotificationsEnabled Indicates whether SNS notifications should be enabled for route server events.
     *        Enabling SNS notifications persists BGP status changes to an SNS topic provisioned by Amazon Web Services.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     */
    public function __construct(
        public readonly ?int $amazonSideAsn = null,
        public readonly ?string $clientToken = null,
        public readonly ?bool $dryRun = null,
        RouteServerPersistRoutesAction|string|null $persistRoutes = null,
        public readonly ?int $persistRoutesDuration = null,
        public readonly ?bool $snsNotificationsEnabled = null,
        public readonly ?array $tagSpecifications = null
    ) {
        $this->persistRoutes = $persistRoutes === null || $persistRoutes instanceof RouteServerPersistRoutesAction ? $persistRoutes : RouteServerPersistRoutesAction::fromValue($persistRoutes);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createRouteServerRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_AMAZON_SIDE_ASN = $m[0];
        self::$SCHEMA_CLIENT_TOKEN = $m[1];
        self::$SCHEMA_DRY_RUN = $m[2];
        self::$SCHEMA_PERSIST_ROUTES = $m[3];
        self::$SCHEMA_PERSIST_ROUTES_DURATION = $m[4];
        self::$SCHEMA_SNS_NOTIFICATIONS_ENABLED = $m[5];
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
        if (isset($this->amazonSideAsn)) {
            $serializer->serializeInteger(self::$SCHEMA_AMAZON_SIDE_ASN, $this->amazonSideAsn, 0);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 1);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 2);
        }
        if (isset($this->persistRoutes)) {
            $serializer->serializeString(self::$SCHEMA_PERSIST_ROUTES, $this->persistRoutes->value, 3);
        }
        if (isset($this->persistRoutesDuration)) {
            $serializer->serializeInteger(self::$SCHEMA_PERSIST_ROUTES_DURATION, $this->persistRoutesDuration, 4);
        }
        if (isset($this->snsNotificationsEnabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_SNS_NOTIFICATIONS_ENABLED, $this->snsNotificationsEnabled, 5);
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
            0 => $this->amazonSideAsn,
            1 => $this->clientToken,
            2 => $this->dryRun,
            3 => $this->persistRoutes,
            4 => $this->persistRoutesDuration,
            5 => $this->snsNotificationsEnabled,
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
            $this->amazonSideAsn,
            $this->clientToken,
            $this->dryRun,
            $this->persistRoutes,
            $this->persistRoutesDuration,
            $this->snsNotificationsEnabled,
            $this->tagSpecifications
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
