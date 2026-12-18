<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Services\S3\Utils;

use Smithy\Core\Exception\ApiException;

/**
 * Service exception that has no `fromAwsError()` factory.
 */
final class PlainServiceException extends ApiException {}
