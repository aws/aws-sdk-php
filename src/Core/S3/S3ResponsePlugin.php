<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Core\S3;

use Smithy\Client\AbstractClientConfig;
use Smithy\Client\Plugin\AbstractPlugin;

/**
 * Register S3 response shape customizations.
 *
 * Installs {@see S3LocationConstraintInterceptor} and
 * {@see S3ListEncodingInterceptor}. Add the plugin to an S3 client so both
 * interceptors apply to their operations.
 */
final class S3ResponsePlugin extends AbstractPlugin
{
    /** @inheritDoc */
    public function configure(AbstractClientConfig $config): AbstractClientConfig
    {
        if (!$config->interceptorChain->contains(
            S3LocationConstraintInterceptor::class
        )) {
            $config = $config->withInterceptor(
                new S3LocationConstraintInterceptor()
            );
        }
        if (!$config->interceptorChain->contains(
            S3ListEncodingInterceptor::class
        )) {
            $config = $config->withInterceptor(new S3ListEncodingInterceptor());
        }

        return $config;
    }
}
