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

final class ModifyRouteServerRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyRouteServerRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ROUTE_SERVER_ID;
    private static Schema $SCHEMA_PERSIST_ROUTES;
    private static Schema $SCHEMA_PERSIST_ROUTES_DURATION;
    private static Schema $SCHEMA_SNS_NOTIFICATIONS_ENABLED;
    private static Schema $SCHEMA_DRY_RUN;

    public readonly ?RouteServerPersistRoutesAction $persistRoutes;

    /**
     * @param ?string $routeServerId The ID of the route server to modify.
     * @param ?RouteServerPersistRoutesAction $persistRoutes Specifies whether to persist routes after all BGP sessions are
     *        terminated. enable: Routes will be persisted in FIB and RIB after all BGP sessions are terminated. disable:
     * Routes
     *        will not be persisted in FIB and RIB after all BGP sessions are terminated. reset: If a route server has
     * persisted
     *        routes due to all BGP sessions having ended, reset will withdraw all routes and reset route server to an empty
     * FIB
     *        and RIB.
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
     * @param ?bool $snsNotificationsEnabled Specifies whether to enable SNS notifications for route server events. Enabling
     *        SNS notifications persists BGP status changes to an SNS topic provisioned by Amazon Web Services.
     * @param ?bool $dryRun A check for whether you have the required permissions for the action without actually making the
     *        request and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $routeServerId = null,
        RouteServerPersistRoutesAction|string|null $persistRoutes = null,
        public readonly ?int $persistRoutesDuration = null,
        public readonly ?bool $snsNotificationsEnabled = null,
        public readonly ?bool $dryRun = null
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
        $s = Schemas::modifyRouteServerRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ROUTE_SERVER_ID = $m[0];
        self::$SCHEMA_PERSIST_ROUTES = $m[1];
        self::$SCHEMA_PERSIST_ROUTES_DURATION = $m[2];
        self::$SCHEMA_SNS_NOTIFICATIONS_ENABLED = $m[3];
        self::$SCHEMA_DRY_RUN = $m[4];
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
        if (isset($this->routeServerId)) {
            $serializer->serializeString(self::$SCHEMA_ROUTE_SERVER_ID, $this->routeServerId, 0);
        }
        if (isset($this->persistRoutes)) {
            $serializer->serializeString(self::$SCHEMA_PERSIST_ROUTES, $this->persistRoutes->value, 1);
        }
        if (isset($this->persistRoutesDuration)) {
            $serializer->serializeInteger(self::$SCHEMA_PERSIST_ROUTES_DURATION, $this->persistRoutesDuration, 2);
        }
        if (isset($this->snsNotificationsEnabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_SNS_NOTIFICATIONS_ENABLED, $this->snsNotificationsEnabled, 3);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->routeServerId,
            1 => $this->persistRoutes,
            2 => $this->persistRoutesDuration,
            3 => $this->snsNotificationsEnabled,
            4 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->routeServerId,
            $this->persistRoutes,
            $this->persistRoutesDuration,
            $this->snsNotificationsEnabled,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
