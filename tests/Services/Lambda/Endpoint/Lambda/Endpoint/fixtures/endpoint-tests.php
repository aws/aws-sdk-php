<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

/**
 * @generated Do not edit.
 */

return (static function (): \Generator {
    yield '000 For region af-south-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region af-south-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.af-south-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'af-south-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '001 For region af-south-1 with FIPS disabled and DualStack enabled' => [
        'documentation' => 'For region af-south-1 with FIPS disabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.af-south-1.api.aws'
            ]
        ],
        'params' => [
            'Region' => 'af-south-1',
            'UseFIPS' => false,
            'UseDualStack' => true
        ]
    ];
    yield '002 For region ap-east-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region ap-east-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.ap-east-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'ap-east-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '003 For region ap-east-1 with FIPS disabled and DualStack enabled' => [
        'documentation' => 'For region ap-east-1 with FIPS disabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.ap-east-1.api.aws'
            ]
        ],
        'params' => [
            'Region' => 'ap-east-1',
            'UseFIPS' => false,
            'UseDualStack' => true
        ]
    ];
    yield '004 For region ap-northeast-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region ap-northeast-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.ap-northeast-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'ap-northeast-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '005 For region ap-northeast-1 with FIPS disabled and DualStack enabled' => [
        'documentation' => 'For region ap-northeast-1 with FIPS disabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.ap-northeast-1.api.aws'
            ]
        ],
        'params' => [
            'Region' => 'ap-northeast-1',
            'UseFIPS' => false,
            'UseDualStack' => true
        ]
    ];
    yield '006 For region ap-northeast-2 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region ap-northeast-2 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.ap-northeast-2.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'ap-northeast-2',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '007 For region ap-northeast-2 with FIPS disabled and DualStack enabled' => [
        'documentation' => 'For region ap-northeast-2 with FIPS disabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.ap-northeast-2.api.aws'
            ]
        ],
        'params' => [
            'Region' => 'ap-northeast-2',
            'UseFIPS' => false,
            'UseDualStack' => true
        ]
    ];
    yield '008 For region ap-northeast-3 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region ap-northeast-3 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.ap-northeast-3.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'ap-northeast-3',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '009 For region ap-northeast-3 with FIPS disabled and DualStack enabled' => [
        'documentation' => 'For region ap-northeast-3 with FIPS disabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.ap-northeast-3.api.aws'
            ]
        ],
        'params' => [
            'Region' => 'ap-northeast-3',
            'UseFIPS' => false,
            'UseDualStack' => true
        ]
    ];
    yield '010 For region ap-south-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region ap-south-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.ap-south-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'ap-south-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '011 For region ap-south-1 with FIPS disabled and DualStack enabled' => [
        'documentation' => 'For region ap-south-1 with FIPS disabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.ap-south-1.api.aws'
            ]
        ],
        'params' => [
            'Region' => 'ap-south-1',
            'UseFIPS' => false,
            'UseDualStack' => true
        ]
    ];
    yield '012 For region ap-southeast-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region ap-southeast-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.ap-southeast-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'ap-southeast-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '013 For region ap-southeast-1 with FIPS disabled and DualStack enabled' => [
        'documentation' => 'For region ap-southeast-1 with FIPS disabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.ap-southeast-1.api.aws'
            ]
        ],
        'params' => [
            'Region' => 'ap-southeast-1',
            'UseFIPS' => false,
            'UseDualStack' => true
        ]
    ];
    yield '014 For region ap-southeast-2 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region ap-southeast-2 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.ap-southeast-2.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'ap-southeast-2',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '015 For region ap-southeast-2 with FIPS disabled and DualStack enabled' => [
        'documentation' => 'For region ap-southeast-2 with FIPS disabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.ap-southeast-2.api.aws'
            ]
        ],
        'params' => [
            'Region' => 'ap-southeast-2',
            'UseFIPS' => false,
            'UseDualStack' => true
        ]
    ];
    yield '016 For region ap-southeast-3 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region ap-southeast-3 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.ap-southeast-3.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'ap-southeast-3',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '017 For region ap-southeast-3 with FIPS disabled and DualStack enabled' => [
        'documentation' => 'For region ap-southeast-3 with FIPS disabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.ap-southeast-3.api.aws'
            ]
        ],
        'params' => [
            'Region' => 'ap-southeast-3',
            'UseFIPS' => false,
            'UseDualStack' => true
        ]
    ];
    yield '018 For region ca-central-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region ca-central-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.ca-central-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'ca-central-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '019 For region ca-central-1 with FIPS disabled and DualStack enabled' => [
        'documentation' => 'For region ca-central-1 with FIPS disabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.ca-central-1.api.aws'
            ]
        ],
        'params' => [
            'Region' => 'ca-central-1',
            'UseFIPS' => false,
            'UseDualStack' => true
        ]
    ];
    yield '020 For region eu-central-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region eu-central-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.eu-central-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'eu-central-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '021 For region eu-central-1 with FIPS disabled and DualStack enabled' => [
        'documentation' => 'For region eu-central-1 with FIPS disabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.eu-central-1.api.aws'
            ]
        ],
        'params' => [
            'Region' => 'eu-central-1',
            'UseFIPS' => false,
            'UseDualStack' => true
        ]
    ];
    yield '022 For region eu-north-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region eu-north-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.eu-north-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'eu-north-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '023 For region eu-north-1 with FIPS disabled and DualStack enabled' => [
        'documentation' => 'For region eu-north-1 with FIPS disabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.eu-north-1.api.aws'
            ]
        ],
        'params' => [
            'Region' => 'eu-north-1',
            'UseFIPS' => false,
            'UseDualStack' => true
        ]
    ];
    yield '024 For region eu-south-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region eu-south-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.eu-south-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'eu-south-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '025 For region eu-south-1 with FIPS disabled and DualStack enabled' => [
        'documentation' => 'For region eu-south-1 with FIPS disabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.eu-south-1.api.aws'
            ]
        ],
        'params' => [
            'Region' => 'eu-south-1',
            'UseFIPS' => false,
            'UseDualStack' => true
        ]
    ];
    yield '026 For region eu-west-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region eu-west-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.eu-west-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'eu-west-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '027 For region eu-west-1 with FIPS disabled and DualStack enabled' => [
        'documentation' => 'For region eu-west-1 with FIPS disabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.eu-west-1.api.aws'
            ]
        ],
        'params' => [
            'Region' => 'eu-west-1',
            'UseFIPS' => false,
            'UseDualStack' => true
        ]
    ];
    yield '028 For region eu-west-2 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region eu-west-2 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.eu-west-2.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'eu-west-2',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '029 For region eu-west-2 with FIPS disabled and DualStack enabled' => [
        'documentation' => 'For region eu-west-2 with FIPS disabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.eu-west-2.api.aws'
            ]
        ],
        'params' => [
            'Region' => 'eu-west-2',
            'UseFIPS' => false,
            'UseDualStack' => true
        ]
    ];
    yield '030 For region eu-west-3 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region eu-west-3 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.eu-west-3.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'eu-west-3',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '031 For region eu-west-3 with FIPS disabled and DualStack enabled' => [
        'documentation' => 'For region eu-west-3 with FIPS disabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.eu-west-3.api.aws'
            ]
        ],
        'params' => [
            'Region' => 'eu-west-3',
            'UseFIPS' => false,
            'UseDualStack' => true
        ]
    ];
    yield '032 For region me-south-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region me-south-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.me-south-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'me-south-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '033 For region me-south-1 with FIPS disabled and DualStack enabled' => [
        'documentation' => 'For region me-south-1 with FIPS disabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.me-south-1.api.aws'
            ]
        ],
        'params' => [
            'Region' => 'me-south-1',
            'UseFIPS' => false,
            'UseDualStack' => true
        ]
    ];
    yield '034 For region sa-east-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region sa-east-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.sa-east-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'sa-east-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '035 For region sa-east-1 with FIPS disabled and DualStack enabled' => [
        'documentation' => 'For region sa-east-1 with FIPS disabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.sa-east-1.api.aws'
            ]
        ],
        'params' => [
            'Region' => 'sa-east-1',
            'UseFIPS' => false,
            'UseDualStack' => true
        ]
    ];
    yield '036 For region us-east-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region us-east-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.us-east-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'us-east-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '037 For region us-east-1 with FIPS enabled and DualStack disabled' => [
        'documentation' => 'For region us-east-1 with FIPS enabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda-fips.us-east-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'us-east-1',
            'UseFIPS' => true,
            'UseDualStack' => false
        ]
    ];
    yield '038 For region us-east-1 with FIPS disabled and DualStack enabled' => [
        'documentation' => 'For region us-east-1 with FIPS disabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.us-east-1.api.aws'
            ]
        ],
        'params' => [
            'Region' => 'us-east-1',
            'UseFIPS' => false,
            'UseDualStack' => true
        ]
    ];
    yield '039 For region us-east-2 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region us-east-2 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.us-east-2.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'us-east-2',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '040 For region us-east-2 with FIPS enabled and DualStack disabled' => [
        'documentation' => 'For region us-east-2 with FIPS enabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda-fips.us-east-2.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'us-east-2',
            'UseFIPS' => true,
            'UseDualStack' => false
        ]
    ];
    yield '041 For region us-east-2 with FIPS disabled and DualStack enabled' => [
        'documentation' => 'For region us-east-2 with FIPS disabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.us-east-2.api.aws'
            ]
        ],
        'params' => [
            'Region' => 'us-east-2',
            'UseFIPS' => false,
            'UseDualStack' => true
        ]
    ];
    yield '042 For region us-west-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region us-west-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.us-west-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'us-west-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '043 For region us-west-1 with FIPS enabled and DualStack disabled' => [
        'documentation' => 'For region us-west-1 with FIPS enabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda-fips.us-west-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'us-west-1',
            'UseFIPS' => true,
            'UseDualStack' => false
        ]
    ];
    yield '044 For region us-west-1 with FIPS disabled and DualStack enabled' => [
        'documentation' => 'For region us-west-1 with FIPS disabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.us-west-1.api.aws'
            ]
        ],
        'params' => [
            'Region' => 'us-west-1',
            'UseFIPS' => false,
            'UseDualStack' => true
        ]
    ];
    yield '045 For region us-west-2 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region us-west-2 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.us-west-2.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'us-west-2',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '046 For region us-west-2 with FIPS enabled and DualStack disabled' => [
        'documentation' => 'For region us-west-2 with FIPS enabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda-fips.us-west-2.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'us-west-2',
            'UseFIPS' => true,
            'UseDualStack' => false
        ]
    ];
    yield '047 For region us-west-2 with FIPS disabled and DualStack enabled' => [
        'documentation' => 'For region us-west-2 with FIPS disabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.us-west-2.api.aws'
            ]
        ],
        'params' => [
            'Region' => 'us-west-2',
            'UseFIPS' => false,
            'UseDualStack' => true
        ]
    ];
    yield '048 For region us-east-1 with FIPS enabled and DualStack enabled' => [
        'documentation' => 'For region us-east-1 with FIPS enabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda-fips.us-east-1.api.aws'
            ]
        ],
        'params' => [
            'Region' => 'us-east-1',
            'UseFIPS' => true,
            'UseDualStack' => true
        ]
    ];
    yield '049 For region cn-north-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region cn-north-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.cn-north-1.amazonaws.com.cn'
            ]
        ],
        'params' => [
            'Region' => 'cn-north-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '050 For region cn-north-1 with FIPS disabled and DualStack enabled' => [
        'documentation' => 'For region cn-north-1 with FIPS disabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.cn-north-1.api.amazonwebservices.com.cn'
            ]
        ],
        'params' => [
            'Region' => 'cn-north-1',
            'UseFIPS' => false,
            'UseDualStack' => true
        ]
    ];
    yield '051 For region cn-northwest-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region cn-northwest-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.cn-northwest-1.amazonaws.com.cn'
            ]
        ],
        'params' => [
            'Region' => 'cn-northwest-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '052 For region cn-northwest-1 with FIPS disabled and DualStack enabled' => [
        'documentation' => 'For region cn-northwest-1 with FIPS disabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.cn-northwest-1.api.amazonwebservices.com.cn'
            ]
        ],
        'params' => [
            'Region' => 'cn-northwest-1',
            'UseFIPS' => false,
            'UseDualStack' => true
        ]
    ];
    yield '053 For region cn-north-1 with FIPS enabled and DualStack enabled' => [
        'documentation' => 'For region cn-north-1 with FIPS enabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda-fips.cn-north-1.api.amazonwebservices.com.cn'
            ]
        ],
        'params' => [
            'Region' => 'cn-north-1',
            'UseFIPS' => true,
            'UseDualStack' => true
        ]
    ];
    yield '054 For region cn-north-1 with FIPS enabled and DualStack disabled' => [
        'documentation' => 'For region cn-north-1 with FIPS enabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda-fips.cn-north-1.amazonaws.com.cn'
            ]
        ],
        'params' => [
            'Region' => 'cn-north-1',
            'UseFIPS' => true,
            'UseDualStack' => false
        ]
    ];
    yield '055 For region us-gov-east-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region us-gov-east-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.us-gov-east-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'us-gov-east-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '056 For region us-gov-east-1 with FIPS enabled and DualStack disabled' => [
        'documentation' => 'For region us-gov-east-1 with FIPS enabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda-fips.us-gov-east-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'us-gov-east-1',
            'UseFIPS' => true,
            'UseDualStack' => false
        ]
    ];
    yield '057 For region us-gov-west-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region us-gov-west-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.us-gov-west-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'us-gov-west-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '058 For region us-gov-west-1 with FIPS enabled and DualStack disabled' => [
        'documentation' => 'For region us-gov-west-1 with FIPS enabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda-fips.us-gov-west-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'us-gov-west-1',
            'UseFIPS' => true,
            'UseDualStack' => false
        ]
    ];
    yield '059 For region us-gov-east-1 with FIPS enabled and DualStack enabled' => [
        'documentation' => 'For region us-gov-east-1 with FIPS enabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda-fips.us-gov-east-1.api.aws'
            ]
        ],
        'params' => [
            'Region' => 'us-gov-east-1',
            'UseFIPS' => true,
            'UseDualStack' => true
        ]
    ];
    yield '060 For region us-gov-east-1 with FIPS disabled and DualStack enabled' => [
        'documentation' => 'For region us-gov-east-1 with FIPS disabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.us-gov-east-1.api.aws'
            ]
        ],
        'params' => [
            'Region' => 'us-gov-east-1',
            'UseFIPS' => false,
            'UseDualStack' => true
        ]
    ];
    yield '061 For region us-iso-east-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region us-iso-east-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.us-iso-east-1.c2s.ic.gov'
            ]
        ],
        'params' => [
            'Region' => 'us-iso-east-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '062 For region us-iso-west-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region us-iso-west-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.us-iso-west-1.c2s.ic.gov'
            ]
        ],
        'params' => [
            'Region' => 'us-iso-west-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '063 For region us-iso-east-1 with FIPS enabled and DualStack disabled' => [
        'documentation' => 'For region us-iso-east-1 with FIPS enabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda-fips.us-iso-east-1.c2s.ic.gov'
            ]
        ],
        'params' => [
            'Region' => 'us-iso-east-1',
            'UseFIPS' => true,
            'UseDualStack' => false
        ]
    ];
    yield '064 For region us-isob-east-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region us-isob-east-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda.us-isob-east-1.sc2s.sgov.gov'
            ]
        ],
        'params' => [
            'Region' => 'us-isob-east-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '065 For region us-isob-east-1 with FIPS enabled and DualStack disabled' => [
        'documentation' => 'For region us-isob-east-1 with FIPS enabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://lambda-fips.us-isob-east-1.sc2s.sgov.gov'
            ]
        ],
        'params' => [
            'Region' => 'us-isob-east-1',
            'UseFIPS' => true,
            'UseDualStack' => false
        ]
    ];
    yield '066 For custom endpoint with region set and fips disabled and dualstack disabled' => [
        'documentation' => 'For custom endpoint with region set and fips disabled and dualstack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://example.com'
            ]
        ],
        'params' => [
            'Region' => 'us-east-1',
            'UseFIPS' => false,
            'UseDualStack' => false,
            'Endpoint' => 'https://example.com'
        ]
    ];
    yield '067 For custom endpoint with region not set and fips disabled and dualstack disabled' => [
        'documentation' => 'For custom endpoint with region not set and fips disabled and dualstack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://example.com'
            ]
        ],
        'params' => [
            'UseFIPS' => false,
            'UseDualStack' => false,
            'Endpoint' => 'https://example.com'
        ]
    ];
    yield '068 For custom endpoint with fips enabled and dualstack disabled' => [
        'documentation' => 'For custom endpoint with fips enabled and dualstack disabled',
        'expect' => [
            'error' => 'Invalid Configuration: FIPS and custom endpoint are not supported'
        ],
        'params' => [
            'Region' => 'us-east-1',
            'UseFIPS' => true,
            'UseDualStack' => false,
            'Endpoint' => 'https://example.com'
        ]
    ];
    yield '069 For custom endpoint with fips disabled and dualstack enabled' => [
        'documentation' => 'For custom endpoint with fips disabled and dualstack enabled',
        'expect' => [
            'error' => 'Invalid Configuration: Dualstack and custom endpoint are not supported'
        ],
        'params' => [
            'Region' => 'us-east-1',
            'UseFIPS' => false,
            'UseDualStack' => true,
            'Endpoint' => 'https://example.com'
        ]
    ];
    yield '070 Missing region' => [
        'documentation' => 'Missing region',
        'expect' => [
            'error' => 'Invalid Configuration: Missing Region'
        ]
    ];
})();
