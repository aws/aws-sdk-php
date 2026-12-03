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
    yield '000 For custom endpoint with region not set and fips disabled' => [
        'documentation' => 'For custom endpoint with region not set and fips disabled',
        'expect' => [
            'endpoint' => [
                'url' => 'https://example.com'
            ]
        ],
        'params' => [
            'Endpoint' => 'https://example.com',
            'UseFIPS' => false
        ]
    ];
    yield '001 For custom endpoint with fips enabled' => [
        'documentation' => 'For custom endpoint with fips enabled',
        'expect' => [
            'error' => 'Invalid Configuration: FIPS and custom endpoint are not supported'
        ],
        'params' => [
            'Endpoint' => 'https://example.com',
            'UseFIPS' => true
        ]
    ];
    yield '002 For custom endpoint with fips disabled and dualstack enabled' => [
        'documentation' => 'For custom endpoint with fips disabled and dualstack enabled',
        'expect' => [
            'error' => 'Invalid Configuration: Dualstack and custom endpoint are not supported'
        ],
        'params' => [
            'Endpoint' => 'https://example.com',
            'UseFIPS' => false,
            'UseDualStack' => true
        ]
    ];
    yield '003 For region us-east-1 with FIPS enabled and DualStack enabled' => [
        'documentation' => 'For region us-east-1 with FIPS enabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'properties' => [
                    'authSchemes' => [
                        [
                            'name' => 'sigv4',
                            'signingRegion' => 'us-east-1'
                        ]
                    ]
                ],
                'url' => 'https://iam-fips.global.api.aws'
            ]
        ],
        'params' => [
            'Region' => 'us-east-1',
            'UseFIPS' => true,
            'UseDualStack' => true
        ]
    ];
    yield '004 For region us-east-1 with FIPS enabled and DualStack disabled' => [
        'documentation' => 'For region us-east-1 with FIPS enabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'properties' => [
                    'authSchemes' => [
                        [
                            'name' => 'sigv4',
                            'signingRegion' => 'us-east-1'
                        ]
                    ]
                ],
                'url' => 'https://iam-fips.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'us-east-1',
            'UseFIPS' => true,
            'UseDualStack' => false
        ]
    ];
    yield '005 For region us-east-1 with FIPS disabled and DualStack enabled' => [
        'documentation' => 'For region us-east-1 with FIPS disabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'properties' => [
                    'authSchemes' => [
                        [
                            'name' => 'sigv4',
                            'signingRegion' => 'us-east-1'
                        ]
                    ]
                ],
                'url' => 'https://iam.global.api.aws'
            ]
        ],
        'params' => [
            'Region' => 'us-east-1',
            'UseFIPS' => false,
            'UseDualStack' => true
        ]
    ];
    yield '006 For region us-east-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region us-east-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'properties' => [
                    'authSchemes' => [
                        [
                            'name' => 'sigv4',
                            'signingRegion' => 'us-east-1'
                        ]
                    ]
                ],
                'url' => 'https://iam.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'us-east-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '007 For region cn-northwest-1 with FIPS enabled and DualStack enabled' => [
        'documentation' => 'For region cn-northwest-1 with FIPS enabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'properties' => [
                    'authSchemes' => [
                        [
                            'name' => 'sigv4',
                            'signingRegion' => 'cn-north-1'
                        ]
                    ]
                ],
                'url' => 'https://iam-fips.api.amazonwebservices.com.cn'
            ]
        ],
        'params' => [
            'Region' => 'cn-northwest-1',
            'UseFIPS' => true,
            'UseDualStack' => true
        ]
    ];
    yield '008 For region cn-northwest-1 with FIPS enabled and DualStack disabled' => [
        'documentation' => 'For region cn-northwest-1 with FIPS enabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'properties' => [
                    'authSchemes' => [
                        [
                            'name' => 'sigv4',
                            'signingRegion' => 'cn-north-1'
                        ]
                    ]
                ],
                'url' => 'https://iam-fips.amazonaws.com.cn'
            ]
        ],
        'params' => [
            'Region' => 'cn-northwest-1',
            'UseFIPS' => true,
            'UseDualStack' => false
        ]
    ];
    yield '009 For region cn-northwest-1 with FIPS disabled and DualStack enabled' => [
        'documentation' => 'For region cn-northwest-1 with FIPS disabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'properties' => [
                    'authSchemes' => [
                        [
                            'name' => 'sigv4',
                            'signingRegion' => 'cn-north-1'
                        ]
                    ]
                ],
                'url' => 'https://iam.global.api.amazonwebservices.com.cn'
            ]
        ],
        'params' => [
            'Region' => 'cn-northwest-1',
            'UseFIPS' => false,
            'UseDualStack' => true
        ]
    ];
    yield '010 For region cn-northwest-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region cn-northwest-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'properties' => [
                    'authSchemes' => [
                        [
                            'name' => 'sigv4',
                            'signingRegion' => 'cn-north-1'
                        ]
                    ]
                ],
                'url' => 'https://iam.cn-north-1.amazonaws.com.cn'
            ]
        ],
        'params' => [
            'Region' => 'cn-northwest-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '011 For region eusc-de-east-1 with FIPS enabled and DualStack disabled' => [
        'documentation' => 'For region eusc-de-east-1 with FIPS enabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'properties' => [
                    'authSchemes' => [
                        [
                            'name' => 'sigv4',
                            'signingRegion' => 'eusc-de-east-1'
                        ]
                    ]
                ],
                'url' => 'https://iam-fips.amazonaws.eu'
            ]
        ],
        'params' => [
            'Region' => 'eusc-de-east-1',
            'UseFIPS' => true,
            'UseDualStack' => false
        ]
    ];
    yield '012 For region eusc-de-east-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region eusc-de-east-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'properties' => [
                    'authSchemes' => [
                        [
                            'name' => 'sigv4',
                            'signingRegion' => 'eusc-de-east-1'
                        ]
                    ]
                ],
                'url' => 'https://iam.eusc-de-east-1.amazonaws.eu'
            ]
        ],
        'params' => [
            'Region' => 'eusc-de-east-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '013 For region us-iso-east-1 with FIPS enabled and DualStack disabled' => [
        'documentation' => 'For region us-iso-east-1 with FIPS enabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'properties' => [
                    'authSchemes' => [
                        [
                            'name' => 'sigv4',
                            'signingRegion' => 'us-iso-east-1'
                        ]
                    ]
                ],
                'url' => 'https://iam-fips.us-iso-east-1.c2s.ic.gov'
            ]
        ],
        'params' => [
            'Region' => 'us-iso-east-1',
            'UseFIPS' => true,
            'UseDualStack' => false
        ]
    ];
    yield '014 For region us-iso-east-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region us-iso-east-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'properties' => [
                    'authSchemes' => [
                        [
                            'name' => 'sigv4',
                            'signingRegion' => 'us-iso-east-1'
                        ]
                    ]
                ],
                'url' => 'https://iam.us-iso-east-1.c2s.ic.gov'
            ]
        ],
        'params' => [
            'Region' => 'us-iso-east-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '015 For region us-isob-east-1 with FIPS enabled and DualStack disabled' => [
        'documentation' => 'For region us-isob-east-1 with FIPS enabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'properties' => [
                    'authSchemes' => [
                        [
                            'name' => 'sigv4',
                            'signingRegion' => 'us-isob-east-1'
                        ]
                    ]
                ],
                'url' => 'https://iam-fips.us-isob-east-1.sc2s.sgov.gov'
            ]
        ],
        'params' => [
            'Region' => 'us-isob-east-1',
            'UseFIPS' => true,
            'UseDualStack' => false
        ]
    ];
    yield '016 For region us-isob-east-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region us-isob-east-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'properties' => [
                    'authSchemes' => [
                        [
                            'name' => 'sigv4',
                            'signingRegion' => 'us-isob-east-1'
                        ]
                    ]
                ],
                'url' => 'https://iam.us-isob-east-1.sc2s.sgov.gov'
            ]
        ],
        'params' => [
            'Region' => 'us-isob-east-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '017 For region eu-isoe-west-1 with FIPS enabled and DualStack disabled' => [
        'documentation' => 'For region eu-isoe-west-1 with FIPS enabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'properties' => [
                    'authSchemes' => [
                        [
                            'name' => 'sigv4',
                            'signingRegion' => 'eu-isoe-west-1'
                        ]
                    ]
                ],
                'url' => 'https://iam-fips.cloud.adc-e.uk'
            ]
        ],
        'params' => [
            'Region' => 'eu-isoe-west-1',
            'UseFIPS' => true,
            'UseDualStack' => false
        ]
    ];
    yield '018 For region eu-isoe-west-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region eu-isoe-west-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'properties' => [
                    'authSchemes' => [
                        [
                            'name' => 'sigv4',
                            'signingRegion' => 'eu-isoe-west-1'
                        ]
                    ]
                ],
                'url' => 'https://iam.eu-isoe-west-1.cloud.adc-e.uk'
            ]
        ],
        'params' => [
            'Region' => 'eu-isoe-west-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '019 For region us-isof-south-1 with FIPS enabled and DualStack disabled' => [
        'documentation' => 'For region us-isof-south-1 with FIPS enabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'properties' => [
                    'authSchemes' => [
                        [
                            'name' => 'sigv4',
                            'signingRegion' => 'us-isof-south-1'
                        ]
                    ]
                ],
                'url' => 'https://iam-fips.csp.hci.ic.gov'
            ]
        ],
        'params' => [
            'Region' => 'us-isof-south-1',
            'UseFIPS' => true,
            'UseDualStack' => false
        ]
    ];
    yield '020 For region us-isof-south-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region us-isof-south-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'properties' => [
                    'authSchemes' => [
                        [
                            'name' => 'sigv4',
                            'signingRegion' => 'us-isof-south-1'
                        ]
                    ]
                ],
                'url' => 'https://iam.us-isof-south-1.csp.hci.ic.gov'
            ]
        ],
        'params' => [
            'Region' => 'us-isof-south-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '021 For region us-gov-west-1 with FIPS enabled and DualStack enabled' => [
        'documentation' => 'For region us-gov-west-1 with FIPS enabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'properties' => [
                    'authSchemes' => [
                        [
                            'name' => 'sigv4',
                            'signingRegion' => 'us-gov-west-1'
                        ]
                    ]
                ],
                'url' => 'https://iam.us-gov.api.aws'
            ]
        ],
        'params' => [
            'Region' => 'us-gov-west-1',
            'UseFIPS' => true,
            'UseDualStack' => true
        ]
    ];
    yield '022 For region us-gov-west-1 with FIPS enabled and DualStack disabled' => [
        'documentation' => 'For region us-gov-west-1 with FIPS enabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'properties' => [
                    'authSchemes' => [
                        [
                            'name' => 'sigv4',
                            'signingRegion' => 'us-gov-west-1'
                        ]
                    ]
                ],
                'url' => 'https://iam.us-gov.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'us-gov-west-1',
            'UseFIPS' => true,
            'UseDualStack' => false
        ]
    ];
    yield '023 For region us-gov-west-1 with FIPS disabled and DualStack enabled' => [
        'documentation' => 'For region us-gov-west-1 with FIPS disabled and DualStack enabled',
        'expect' => [
            'endpoint' => [
                'properties' => [
                    'authSchemes' => [
                        [
                            'name' => 'sigv4',
                            'signingRegion' => 'us-gov-west-1'
                        ]
                    ]
                ],
                'url' => 'https://iam.us-gov.api.aws'
            ]
        ],
        'params' => [
            'Region' => 'us-gov-west-1',
            'UseFIPS' => false,
            'UseDualStack' => true
        ]
    ];
    yield '024 For region us-gov-west-1 with FIPS disabled and DualStack disabled' => [
        'documentation' => 'For region us-gov-west-1 with FIPS disabled and DualStack disabled',
        'expect' => [
            'endpoint' => [
                'properties' => [
                    'authSchemes' => [
                        [
                            'name' => 'sigv4',
                            'signingRegion' => 'us-gov-west-1'
                        ]
                    ]
                ],
                'url' => 'https://iam.us-gov.amazonaws.com'
            ]
        ],
        'params' => [
            'Region' => 'us-gov-west-1',
            'UseFIPS' => false,
            'UseDualStack' => false
        ]
    ];
    yield '025 Missing region' => [
        'documentation' => 'Missing region',
        'expect' => [
            'error' => 'Invalid Configuration: Missing Region'
        ]
    ];
})();
