<?php
// This file was auto-generated from sdk-root/src/data/appconfigcloudextension/2024-10-09/endpoint-tests-1.json
return [ 'version' => '1.0', 'testCases' => [ [ 'documentation' => 'Defaults to the local runtime on its default port', 'params' => [], 'expect' => [ 'endpoint' => [ 'url' => 'http://localhost:5333/appconfig', ], ], ], [ 'documentation' => 'Uses the endpoint the caller set', 'params' => [ 'Endpoint' => 'http://localhost:6000/appconfig-dev', ], 'expect' => [ 'endpoint' => [ 'url' => 'http://localhost:6000/appconfig-dev', ], ], ], ],];
