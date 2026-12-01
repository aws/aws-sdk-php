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
                'url' => 'https://ec2.af-south-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'af-south-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '001 For region ap-east-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region ap-east-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2.ap-east-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'ap-east-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '002 For region ap-northeast-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region ap-northeast-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2.ap-northeast-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'ap-northeast-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '003 For region ap-northeast-2 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region ap-northeast-2 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2.ap-northeast-2.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'ap-northeast-2',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '004 For region ap-northeast-3 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region ap-northeast-3 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2.ap-northeast-3.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'ap-northeast-3',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '005 For region ap-south-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region ap-south-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2.ap-south-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'ap-south-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '006 For region ap-south-1 with FIPS disabled and DualStack enabled' => [
        'documentation' => 'For region ap-south-1 with FIPS disabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2.ap-south-1.api.aws'
            ]
        ],
        'params' => [
            'Region' => 'ap-south-1',
            'UseFIPS' => false,
            'UseDualStack' => true
        ]
    ];
    yield '007 For region ap-southeast-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region ap-southeast-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2.ap-southeast-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'ap-southeast-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '008 For region ap-southeast-2 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region ap-southeast-2 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2.ap-southeast-2.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'ap-southeast-2',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '009 For region ap-southeast-3 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region ap-southeast-3 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2.ap-southeast-3.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'ap-southeast-3',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '010 For region ca-central-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region ca-central-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2.ca-central-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'ca-central-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '011 For region ca-central-1 with FIPS enabled and DualStack disabled' => [
        'documentation' => 'For region ca-central-1 with FIPS enabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2-fips.ca-central-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'ca-central-1',
            'UseFIPS' => true,
            'UseDualStack' => false
        ]
    ];
    yield '012 For region eu-central-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region eu-central-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2.eu-central-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'eu-central-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '013 For region eu-north-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region eu-north-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2.eu-north-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'eu-north-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '014 For region eu-south-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region eu-south-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2.eu-south-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'eu-south-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '015 For region eu-west-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region eu-west-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2.eu-west-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'eu-west-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '016 For region eu-west-1 with FIPS disabled and DualStack enabled' => [
        'documentation' => 'For region eu-west-1 with FIPS disabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2.eu-west-1.api.aws'
            ]
        ],
        'params' => [
            'Region' => 'eu-west-1',
            'UseFIPS' => false,
            'UseDualStack' => true
        ]
    ];
    yield '017 For region eu-west-2 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region eu-west-2 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2.eu-west-2.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'eu-west-2',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '018 For region eu-west-3 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region eu-west-3 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2.eu-west-3.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'eu-west-3',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '019 For region me-south-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region me-south-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2.me-south-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'me-south-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '020 For region sa-east-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region sa-east-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2.sa-east-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'sa-east-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '021 For region sa-east-1 with FIPS disabled and DualStack enabled' => [
        'documentation' => 'For region sa-east-1 with FIPS disabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2.sa-east-1.api.aws'
            ]
        ],
        'params' => [
            'Region' => 'sa-east-1',
            'UseFIPS' => false,
            'UseDualStack' => true
        ]
    ];
    yield '022 For region us-east-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region us-east-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2.us-east-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'us-east-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '023 For region us-east-1 with FIPS enabled and DualStack disabled' => [
        'documentation' => 'For region us-east-1 with FIPS enabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2-fips.us-east-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'us-east-1',
            'UseFIPS' => true,
            'UseDualStack' => false
        ]
    ];
    yield '024 For region us-east-1 with FIPS disabled and DualStack enabled' => [
        'documentation' => 'For region us-east-1 with FIPS disabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2.us-east-1.api.aws'
            ]
        ],
        'params' => [
            'Region' => 'us-east-1',
            'UseFIPS' => false,
            'UseDualStack' => true
        ]
    ];
    yield '025 For region us-east-2 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region us-east-2 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2.us-east-2.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'us-east-2',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '026 For region us-east-2 with FIPS enabled and DualStack disabled' => [
        'documentation' => 'For region us-east-2 with FIPS enabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2-fips.us-east-2.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'us-east-2',
            'UseFIPS' => true,
            'UseDualStack' => false
        ]
    ];
    yield '027 For region us-east-2 with FIPS disabled and DualStack enabled' => [
        'documentation' => 'For region us-east-2 with FIPS disabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2.us-east-2.api.aws'
            ]
        ],
        'params' => [
            'Region' => 'us-east-2',
            'UseFIPS' => false,
            'UseDualStack' => true
        ]
    ];
    yield '028 For region us-west-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region us-west-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2.us-west-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'us-west-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '029 For region us-west-1 with FIPS enabled and DualStack disabled' => [
        'documentation' => 'For region us-west-1 with FIPS enabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2-fips.us-west-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'us-west-1',
            'UseFIPS' => true,
            'UseDualStack' => false
        ]
    ];
    yield '030 For region us-west-2 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region us-west-2 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2.us-west-2.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'us-west-2',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '031 For region us-west-2 with FIPS enabled and DualStack disabled' => [
        'documentation' => 'For region us-west-2 with FIPS enabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2-fips.us-west-2.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'us-west-2',
            'UseFIPS' => true,
            'UseDualStack' => false
        ]
    ];
    yield '032 For region us-west-2 with FIPS disabled and DualStack enabled' => [
        'documentation' => 'For region us-west-2 with FIPS disabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2.us-west-2.api.aws'
            ]
        ],
        'params' => [
            'Region' => 'us-west-2',
            'UseFIPS' => false,
            'UseDualStack' => true
        ]
    ];
    yield '033 For region us-east-1 with FIPS enabled and DualStack enabled' => [
        'documentation' => 'For region us-east-1 with FIPS enabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2-fips.us-east-1.api.aws'
            ]
        ],
        'params' => [
            'Region' => 'us-east-1',
            'UseFIPS' => true,
            'UseDualStack' => true
        ]
    ];
    yield '034 For region cn-north-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region cn-north-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2.cn-north-1.amazonaws.com.cn'
            ]
        ],
        'params' => [
            'Region' => 'cn-north-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '035 For region cn-northwest-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region cn-northwest-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2.cn-northwest-1.amazonaws.com.cn'
            ]
        ],
        'params' => [
            'Region' => 'cn-northwest-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '036 For region cn-north-1 with FIPS enabled and DualStack enabled' => [
        'documentation' => 'For region cn-north-1 with FIPS enabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2-fips.cn-north-1.api.amazonwebservices.com.cn'
            ]
        ],
        'params' => [
            'Region' => 'cn-north-1',
            'UseFIPS' => true,
            'UseDualStack' => true
        ]
    ];
    yield '037 For region cn-north-1 with FIPS enabled and DualStack disabled' => [
        'documentation' => 'For region cn-north-1 with FIPS enabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2-fips.cn-north-1.amazonaws.com.cn'
            ]
        ],
        'params' => [
            'Region' => 'cn-north-1',
            'UseFIPS' => true,
            'UseDualStack' => false
        ]
    ];
    yield '038 For region cn-north-1 with FIPS disabled and DualStack enabled' => [
        'documentation' => 'For region cn-north-1 with FIPS disabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2.cn-north-1.api.amazonwebservices.com.cn'
            ]
        ],
        'params' => [
            'Region' => 'cn-north-1',
            'UseFIPS' => false,
            'UseDualStack' => true
        ]
    ];
    yield '039 For region us-gov-east-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region us-gov-east-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2.us-gov-east-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'us-gov-east-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '040 For region us-gov-west-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region us-gov-west-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2.us-gov-west-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'us-gov-west-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '041 For region us-gov-east-1 with FIPS enabled and DualStack enabled' => [
        'documentation' => 'For region us-gov-east-1 with FIPS enabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2-fips.us-gov-east-1.api.aws'
            ]
        ],
        'params' => [
            'Region' => 'us-gov-east-1',
            'UseFIPS' => true,
            'UseDualStack' => true
        ]
    ];
    yield '042 For region us-gov-east-1 with FIPS enabled and DualStack disabled' => [
        'documentation' => 'For region us-gov-east-1 with FIPS enabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2.us-gov-east-1.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'us-gov-east-1',
            'UseFIPS' => true,
            'UseDualStack' => false
        ]
    ];
    yield '043 For region us-gov-east-1 with FIPS disabled and DualStack enabled' => [
        'documentation' => 'For region us-gov-east-1 with FIPS disabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2.us-gov-east-1.api.aws'
            ]
        ],
        'params' => [
            'Region' => 'us-gov-east-1',
            'UseFIPS' => false,
            'UseDualStack' => true
        ]
    ];
    yield '044 For region us-iso-east-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region us-iso-east-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2.us-iso-east-1.c2s.ic.gov'
            ]
        ],
        'params' => [
            'Region' => 'us-iso-east-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '045 For region us-iso-west-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region us-iso-west-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2.us-iso-west-1.c2s.ic.gov'
            ]
        ],
        'params' => [
            'Region' => 'us-iso-west-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '046 For region us-iso-east-1 with FIPS enabled and DualStack disabled' => [
        'documentation' => 'For region us-iso-east-1 with FIPS enabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2-fips.us-iso-east-1.c2s.ic.gov'
            ]
        ],
        'params' => [
            'Region' => 'us-iso-east-1',
            'UseFIPS' => true,
            'UseDualStack' => false
        ]
    ];
    yield '047 For region us-isob-east-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region us-isob-east-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2.us-isob-east-1.sc2s.sgov.gov'
            ]
        ],
        'params' => [
            'Region' => 'us-isob-east-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '048 For region us-isob-east-1 with FIPS enabled and DualStack disabled' => [
        'documentation' => 'For region us-isob-east-1 with FIPS enabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://ec2-fips.us-isob-east-1.sc2s.sgov.gov'
            ]
        ],
        'params' => [
            'Region' => 'us-isob-east-1',
            'UseFIPS' => true,
            'UseDualStack' => false
        ]
    ];
    yield '049 For custom endpoint with region set and fips disabled and dualstack disabled' => [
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
    yield '050 For custom endpoint with region not set and fips disabled and dualstack disabled' => [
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
    yield '051 For custom endpoint with fips enabled and dualstack disabled' => [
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
    yield '052 For custom endpoint with fips disabled and dualstack enabled' => [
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
    yield '053 Missing region' => [
        'documentation' => 'Missing region',
        'expect' => [
            'error' => 'Invalid Configuration: Missing Region'
        ]
    ];
})();
