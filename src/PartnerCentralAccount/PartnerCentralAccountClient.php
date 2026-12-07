<?php
namespace Aws\PartnerCentralAccount;

use Aws\AwsClient;

/**
 * This client is used to interact with the **Partner Central Account API** service.
 * @method \Aws\Result acceptConnectionInvitation(array $args = [])
 * @phpstan-method \Aws\Result acceptConnectionInvitation(array{Catalog?: string, Identifier?: string, ClientToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise acceptConnectionInvitationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise acceptConnectionInvitationAsync(array{Catalog?: string, Identifier?: string, ClientToken?: string, ...} $args = [])
 * @method \Aws\Result associateAwsTrainingCertificationEmailDomain(array $args = [])
 * @phpstan-method \Aws\Result associateAwsTrainingCertificationEmailDomain(array{
 *     Catalog?: string,
 *     Identifier?: string,
 *     ClientToken?: string,
 *     Email?: string,
 *     EmailVerificationCode?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise associateAwsTrainingCertificationEmailDomainAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise associateAwsTrainingCertificationEmailDomainAsync(array{
 *     Catalog?: string,
 *     Identifier?: string,
 *     ClientToken?: string,
 *     Email?: string,
 *     EmailVerificationCode?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result associateBusinessPlan(array $args = [])
 * @phpstan-method \Aws\Result associateBusinessPlan(array{
 *     Catalog?: string,
 *     PlanIdentifier?: string,
 *     PlanItemId?: string,
 *     AssociationResourceIdentifier?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise associateBusinessPlanAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise associateBusinessPlanAsync(array{
 *     Catalog?: string,
 *     PlanIdentifier?: string,
 *     PlanItemId?: string,
 *     AssociationResourceIdentifier?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result cancelBusinessPlan(array $args = [])
 * @phpstan-method \Aws\Result cancelBusinessPlan(array{Catalog?: string, Identifier?: string, ClientToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise cancelBusinessPlanAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise cancelBusinessPlanAsync(array{Catalog?: string, Identifier?: string, ClientToken?: string, ...} $args = [])
 * @method \Aws\Result cancelBusinessPlanSubmissionTask(array $args = [])
 * @phpstan-method \Aws\Result cancelBusinessPlanSubmissionTask(array{Catalog?: string, PlanIdentifier?: string, ClientToken?: string, TaskId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise cancelBusinessPlanSubmissionTaskAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise cancelBusinessPlanSubmissionTaskAsync(array{Catalog?: string, PlanIdentifier?: string, ClientToken?: string, TaskId?: string, ...} $args = [])
 * @method \Aws\Result cancelConnection(array $args = [])
 * @phpstan-method \Aws\Result cancelConnection(array{
 *     Catalog?: string,
 *     Identifier?: string,
 *     ConnectionType?: 'OPPORTUNITY_COLLABORATION'|'SUBSIDIARY',
 *     Reason?: string,
 *     ClientToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise cancelConnectionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise cancelConnectionAsync(array{
 *     Catalog?: string,
 *     Identifier?: string,
 *     ConnectionType?: 'OPPORTUNITY_COLLABORATION'|'SUBSIDIARY',
 *     Reason?: string,
 *     ClientToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result cancelConnectionInvitation(array $args = [])
 * @phpstan-method \Aws\Result cancelConnectionInvitation(array{Catalog?: string, Identifier?: string, ClientToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise cancelConnectionInvitationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise cancelConnectionInvitationAsync(array{Catalog?: string, Identifier?: string, ClientToken?: string, ...} $args = [])
 * @method \Aws\Result cancelProfileUpdateTask(array $args = [])
 * @phpstan-method \Aws\Result cancelProfileUpdateTask(array{Catalog?: string, Identifier?: string, ClientToken?: string, TaskId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise cancelProfileUpdateTaskAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise cancelProfileUpdateTaskAsync(array{Catalog?: string, Identifier?: string, ClientToken?: string, TaskId?: string, ...} $args = [])
 * @method \Aws\Result createBusinessPlan(array $args = [])
 * @phpstan-method \Aws\Result createBusinessPlan(array{
 *     Catalog?: string,
 *     ClientToken?: string,
 *     Name?: string,
 *     EndedAt?: int|string|\DateTimeInterface,
 *     Location?: 'AD'|'AE'|'AF'|'AG'|'AI'|'AL'|'AM'|'AO'|'AQ'|'AR'|'AS'|'ASIA_PACIFIC_AND_JAPAN'|'AT'|'AU'|'AUSTRALIA_AND_NEW_ZEALAND'|'AW'|'AX'|'AZ'|'BA'|'BB'|'BD'|'BE'|'BF'|'BG'|'BH'|'BI'|'BJ'|'BL'|'BM'|'BN'|'BO'|'BQ'|'BR'|'BRAZIL_SUB_REGION'|'BS'|'BT'|'BV'|'BW'|'BY'|'BZ'|'CA'|'CANADA_SUB_REGION'|'CD'|'CF'|'CG'|'CH'|'CHINA_MAINLAND_AND_HONG_KONG'|'CI'|'CL'|'CM'|'CN'|'CO'|'CR'|'CU'|'CV'|'CW'|'CY'|'CZ'|'DE'|'DJ'|'DK'|'DM'|'DO'|'DZ'|'EC'|'EE'|'EG'|'EH'|'ER'|'ES'|'ET'|'EUROPE_CENTRAL'|'EUROPE_MIDDLE_EAST_AND_AFRICA'|'EUROPE_NORTH'|'EUROPE_SOUTH'|'FI'|'FJ'|'FK'|'FM'|'FO'|'FR'|'FRANCE_SUB_REGION'|'GA'|'GB'|'GD'|'GE'|'GERMANY_SUB_REGION'|'GF'|'GG'|'GH'|'GI'|'GL'|'GLOBAL'|'GM'|'GN'|'GP'|'GQ'|'GR'|'GREATER_CHINA'|'GS'|'GT'|'GU'|'GW'|'GY'|'HK'|'HN'|'HR'|'HT'|'HU'|'ID'|'IE'|'IL'|'IM'|'IN'|'INDIA_SUB_REGION'|'IO'|'IQ'|'IR'|'IS'|'ISRAEL_SUB_REGION'|'IT'|'JAPAN_SUB_REGION'|'JE'|'JM'|'JO'|'JP'|'KE'|'KG'|'KH'|'KI'|'KM'|'KN'|'KOREA_SUB_REGION'|'KR'|'KW'|'KY'|'KZ'|'LA'|'LATIN_AMERICA'|'LB'|'LC'|'LI'|'LK'|'LR'|'LS'|'LT'|'LU'|'LV'|'LY'|'MA'|'MC'|'MD'|'ME'|'MEXICO_SUB_REGION'|'MF'|'MG'|'MH'|'MIDDLE_EAST_NORTH_AFRICA_AND_TURKEY'|'MK'|'ML'|'MM'|'MN'|'MO'|'MP'|'MQ'|'MR'|'MS'|'MT'|'MU'|'MV'|'MW'|'MX'|'MY'|'MZ'|'NA'|'NC'|'NE'|'NF'|'NG'|'NI'|'NL'|'NO'|'NORTHERN_LATIN_AMERICA'|'NORTH_AMERICA'|'NP'|'NR'|'NU'|'NZ'|'OM'|'PA'|'PE'|'PF'|'PG'|'PH'|'PK'|'PL'|'PM'|'PN'|'PR'|'PS'|'PT'|'PW'|'PY'|'QA'|'RE'|'RO'|'RS'|'RU'|'RW'|'SA'|'SB'|'SC'|'SD'|'SE'|'SG'|'SH'|'SI'|'SK'|'SL'|'SM'|'SN'|'SO'|'SOUTHEAST_ASIA'|'SOUTHERN_LATIN_AMERICA'|'SR'|'SS'|'ST'|'SUB_SAHARAN_AFRICA'|'SV'|'SX'|'SY'|'SZ'|'TAIWAN_SUB_REGION'|'TC'|'TD'|'TF'|'TG'|'TH'|'TJ'|'TK'|'TL'|'TM'|'TN'|'TO'|'TR'|'TT'|'TV'|'TW'|'TZ'|'UA'|'UG'|'UM'|'UNITED_KINGDOM_AND_IRELAND'|'UNITED_STATES_SUB_REGION'|'US'|'UY'|'UZ'|'VA'|'VC'|'VE'|'VG'|'VI'|'VN'|'VU'|'WF'|'XK'|'YE'|'YT'|'ZA'|'ZM'|'ZW',
 *     AnalysisDocument?: string,
 *     Tags?: list<array{Key?: string, Value?: string, ...}>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createBusinessPlanAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createBusinessPlanAsync(array{
 *     Catalog?: string,
 *     ClientToken?: string,
 *     Name?: string,
 *     EndedAt?: int|string|\DateTimeInterface,
 *     Location?: 'AD'|'AE'|'AF'|'AG'|'AI'|'AL'|'AM'|'AO'|'AQ'|'AR'|'AS'|'ASIA_PACIFIC_AND_JAPAN'|'AT'|'AU'|'AUSTRALIA_AND_NEW_ZEALAND'|'AW'|'AX'|'AZ'|'BA'|'BB'|'BD'|'BE'|'BF'|'BG'|'BH'|'BI'|'BJ'|'BL'|'BM'|'BN'|'BO'|'BQ'|'BR'|'BRAZIL_SUB_REGION'|'BS'|'BT'|'BV'|'BW'|'BY'|'BZ'|'CA'|'CANADA_SUB_REGION'|'CD'|'CF'|'CG'|'CH'|'CHINA_MAINLAND_AND_HONG_KONG'|'CI'|'CL'|'CM'|'CN'|'CO'|'CR'|'CU'|'CV'|'CW'|'CY'|'CZ'|'DE'|'DJ'|'DK'|'DM'|'DO'|'DZ'|'EC'|'EE'|'EG'|'EH'|'ER'|'ES'|'ET'|'EUROPE_CENTRAL'|'EUROPE_MIDDLE_EAST_AND_AFRICA'|'EUROPE_NORTH'|'EUROPE_SOUTH'|'FI'|'FJ'|'FK'|'FM'|'FO'|'FR'|'FRANCE_SUB_REGION'|'GA'|'GB'|'GD'|'GE'|'GERMANY_SUB_REGION'|'GF'|'GG'|'GH'|'GI'|'GL'|'GLOBAL'|'GM'|'GN'|'GP'|'GQ'|'GR'|'GREATER_CHINA'|'GS'|'GT'|'GU'|'GW'|'GY'|'HK'|'HN'|'HR'|'HT'|'HU'|'ID'|'IE'|'IL'|'IM'|'IN'|'INDIA_SUB_REGION'|'IO'|'IQ'|'IR'|'IS'|'ISRAEL_SUB_REGION'|'IT'|'JAPAN_SUB_REGION'|'JE'|'JM'|'JO'|'JP'|'KE'|'KG'|'KH'|'KI'|'KM'|'KN'|'KOREA_SUB_REGION'|'KR'|'KW'|'KY'|'KZ'|'LA'|'LATIN_AMERICA'|'LB'|'LC'|'LI'|'LK'|'LR'|'LS'|'LT'|'LU'|'LV'|'LY'|'MA'|'MC'|'MD'|'ME'|'MEXICO_SUB_REGION'|'MF'|'MG'|'MH'|'MIDDLE_EAST_NORTH_AFRICA_AND_TURKEY'|'MK'|'ML'|'MM'|'MN'|'MO'|'MP'|'MQ'|'MR'|'MS'|'MT'|'MU'|'MV'|'MW'|'MX'|'MY'|'MZ'|'NA'|'NC'|'NE'|'NF'|'NG'|'NI'|'NL'|'NO'|'NORTHERN_LATIN_AMERICA'|'NORTH_AMERICA'|'NP'|'NR'|'NU'|'NZ'|'OM'|'PA'|'PE'|'PF'|'PG'|'PH'|'PK'|'PL'|'PM'|'PN'|'PR'|'PS'|'PT'|'PW'|'PY'|'QA'|'RE'|'RO'|'RS'|'RU'|'RW'|'SA'|'SB'|'SC'|'SD'|'SE'|'SG'|'SH'|'SI'|'SK'|'SL'|'SM'|'SN'|'SO'|'SOUTHEAST_ASIA'|'SOUTHERN_LATIN_AMERICA'|'SR'|'SS'|'ST'|'SUB_SAHARAN_AFRICA'|'SV'|'SX'|'SY'|'SZ'|'TAIWAN_SUB_REGION'|'TC'|'TD'|'TF'|'TG'|'TH'|'TJ'|'TK'|'TL'|'TM'|'TN'|'TO'|'TR'|'TT'|'TV'|'TW'|'TZ'|'UA'|'UG'|'UM'|'UNITED_KINGDOM_AND_IRELAND'|'UNITED_STATES_SUB_REGION'|'US'|'UY'|'UZ'|'VA'|'VC'|'VE'|'VG'|'VI'|'VN'|'VU'|'WF'|'XK'|'YE'|'YT'|'ZA'|'ZM'|'ZW',
 *     AnalysisDocument?: string,
 *     Tags?: list<array{Key?: string, Value?: string, ...}>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result createBusinessPlanItem(array $args = [])
 * @phpstan-method \Aws\Result createBusinessPlanItem(array{
 *     Catalog?: string,
 *     PlanIdentifier?: string,
 *     Type?: 'ACTIVITY'|'GOAL'|'INITIATIVE'|'KPI'|'PARTNERSHIP_GOAL'|'STRATEGIC_GOAL',
 *     Name?: string,
 *     Status?: 'AT_RISK'|'COMPLETED'|'DROPPED'|'MISSED'|'NOT_COMPLETE'|'NOT_STARTED'|'ON_TRACK',
 *     Owner?: string,
 *     Location?: 'AD'|'AE'|'AF'|'AG'|'AI'|'AL'|'AM'|'AO'|'AQ'|'AR'|'AS'|'ASIA_PACIFIC_AND_JAPAN'|'AT'|'AU'|'AUSTRALIA_AND_NEW_ZEALAND'|'AW'|'AX'|'AZ'|'BA'|'BB'|'BD'|'BE'|'BF'|'BG'|'BH'|'BI'|'BJ'|'BL'|'BM'|'BN'|'BO'|'BQ'|'BR'|'BRAZIL_SUB_REGION'|'BS'|'BT'|'BV'|'BW'|'BY'|'BZ'|'CA'|'CANADA_SUB_REGION'|'CD'|'CF'|'CG'|'CH'|'CHINA_MAINLAND_AND_HONG_KONG'|'CI'|'CL'|'CM'|'CN'|'CO'|'CR'|'CU'|'CV'|'CW'|'CY'|'CZ'|'DE'|'DJ'|'DK'|'DM'|'DO'|'DZ'|'EC'|'EE'|'EG'|'EH'|'ER'|'ES'|'ET'|'EUROPE_CENTRAL'|'EUROPE_MIDDLE_EAST_AND_AFRICA'|'EUROPE_NORTH'|'EUROPE_SOUTH'|'FI'|'FJ'|'FK'|'FM'|'FO'|'FR'|'FRANCE_SUB_REGION'|'GA'|'GB'|'GD'|'GE'|'GERMANY_SUB_REGION'|'GF'|'GG'|'GH'|'GI'|'GL'|'GLOBAL'|'GM'|'GN'|'GP'|'GQ'|'GR'|'GREATER_CHINA'|'GS'|'GT'|'GU'|'GW'|'GY'|'HK'|'HN'|'HR'|'HT'|'HU'|'ID'|'IE'|'IL'|'IM'|'IN'|'INDIA_SUB_REGION'|'IO'|'IQ'|'IR'|'IS'|'ISRAEL_SUB_REGION'|'IT'|'JAPAN_SUB_REGION'|'JE'|'JM'|'JO'|'JP'|'KE'|'KG'|'KH'|'KI'|'KM'|'KN'|'KOREA_SUB_REGION'|'KR'|'KW'|'KY'|'KZ'|'LA'|'LATIN_AMERICA'|'LB'|'LC'|'LI'|'LK'|'LR'|'LS'|'LT'|'LU'|'LV'|'LY'|'MA'|'MC'|'MD'|'ME'|'MEXICO_SUB_REGION'|'MF'|'MG'|'MH'|'MIDDLE_EAST_NORTH_AFRICA_AND_TURKEY'|'MK'|'ML'|'MM'|'MN'|'MO'|'MP'|'MQ'|'MR'|'MS'|'MT'|'MU'|'MV'|'MW'|'MX'|'MY'|'MZ'|'NA'|'NC'|'NE'|'NF'|'NG'|'NI'|'NL'|'NO'|'NORTHERN_LATIN_AMERICA'|'NORTH_AMERICA'|'NP'|'NR'|'NU'|'NZ'|'OM'|'PA'|'PE'|'PF'|'PG'|'PH'|'PK'|'PL'|'PM'|'PN'|'PR'|'PS'|'PT'|'PW'|'PY'|'QA'|'RE'|'RO'|'RS'|'RU'|'RW'|'SA'|'SB'|'SC'|'SD'|'SE'|'SG'|'SH'|'SI'|'SK'|'SL'|'SM'|'SN'|'SO'|'SOUTHEAST_ASIA'|'SOUTHERN_LATIN_AMERICA'|'SR'|'SS'|'ST'|'SUB_SAHARAN_AFRICA'|'SV'|'SX'|'SY'|'SZ'|'TAIWAN_SUB_REGION'|'TC'|'TD'|'TF'|'TG'|'TH'|'TJ'|'TK'|'TL'|'TM'|'TN'|'TO'|'TR'|'TT'|'TV'|'TW'|'TZ'|'UA'|'UG'|'UM'|'UNITED_KINGDOM_AND_IRELAND'|'UNITED_STATES_SUB_REGION'|'US'|'UY'|'UZ'|'VA'|'VC'|'VE'|'VG'|'VI'|'VN'|'VU'|'WF'|'XK'|'YE'|'YT'|'ZA'|'ZM'|'ZW',
 *     Stage?: 'BUILD'|'MARKET'|'ONBOARD'|'SELL',
 *     DueAt?: int|string|\DateTimeInterface,
 *     ParentItemId?: string,
 *     ContributesToItemIds?: list<string>,
 *     Keywords?: list<string>,
 *     Detail?: array,
 *     ClientToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createBusinessPlanItemAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createBusinessPlanItemAsync(array{
 *     Catalog?: string,
 *     PlanIdentifier?: string,
 *     Type?: 'ACTIVITY'|'GOAL'|'INITIATIVE'|'KPI'|'PARTNERSHIP_GOAL'|'STRATEGIC_GOAL',
 *     Name?: string,
 *     Status?: 'AT_RISK'|'COMPLETED'|'DROPPED'|'MISSED'|'NOT_COMPLETE'|'NOT_STARTED'|'ON_TRACK',
 *     Owner?: string,
 *     Location?: 'AD'|'AE'|'AF'|'AG'|'AI'|'AL'|'AM'|'AO'|'AQ'|'AR'|'AS'|'ASIA_PACIFIC_AND_JAPAN'|'AT'|'AU'|'AUSTRALIA_AND_NEW_ZEALAND'|'AW'|'AX'|'AZ'|'BA'|'BB'|'BD'|'BE'|'BF'|'BG'|'BH'|'BI'|'BJ'|'BL'|'BM'|'BN'|'BO'|'BQ'|'BR'|'BRAZIL_SUB_REGION'|'BS'|'BT'|'BV'|'BW'|'BY'|'BZ'|'CA'|'CANADA_SUB_REGION'|'CD'|'CF'|'CG'|'CH'|'CHINA_MAINLAND_AND_HONG_KONG'|'CI'|'CL'|'CM'|'CN'|'CO'|'CR'|'CU'|'CV'|'CW'|'CY'|'CZ'|'DE'|'DJ'|'DK'|'DM'|'DO'|'DZ'|'EC'|'EE'|'EG'|'EH'|'ER'|'ES'|'ET'|'EUROPE_CENTRAL'|'EUROPE_MIDDLE_EAST_AND_AFRICA'|'EUROPE_NORTH'|'EUROPE_SOUTH'|'FI'|'FJ'|'FK'|'FM'|'FO'|'FR'|'FRANCE_SUB_REGION'|'GA'|'GB'|'GD'|'GE'|'GERMANY_SUB_REGION'|'GF'|'GG'|'GH'|'GI'|'GL'|'GLOBAL'|'GM'|'GN'|'GP'|'GQ'|'GR'|'GREATER_CHINA'|'GS'|'GT'|'GU'|'GW'|'GY'|'HK'|'HN'|'HR'|'HT'|'HU'|'ID'|'IE'|'IL'|'IM'|'IN'|'INDIA_SUB_REGION'|'IO'|'IQ'|'IR'|'IS'|'ISRAEL_SUB_REGION'|'IT'|'JAPAN_SUB_REGION'|'JE'|'JM'|'JO'|'JP'|'KE'|'KG'|'KH'|'KI'|'KM'|'KN'|'KOREA_SUB_REGION'|'KR'|'KW'|'KY'|'KZ'|'LA'|'LATIN_AMERICA'|'LB'|'LC'|'LI'|'LK'|'LR'|'LS'|'LT'|'LU'|'LV'|'LY'|'MA'|'MC'|'MD'|'ME'|'MEXICO_SUB_REGION'|'MF'|'MG'|'MH'|'MIDDLE_EAST_NORTH_AFRICA_AND_TURKEY'|'MK'|'ML'|'MM'|'MN'|'MO'|'MP'|'MQ'|'MR'|'MS'|'MT'|'MU'|'MV'|'MW'|'MX'|'MY'|'MZ'|'NA'|'NC'|'NE'|'NF'|'NG'|'NI'|'NL'|'NO'|'NORTHERN_LATIN_AMERICA'|'NORTH_AMERICA'|'NP'|'NR'|'NU'|'NZ'|'OM'|'PA'|'PE'|'PF'|'PG'|'PH'|'PK'|'PL'|'PM'|'PN'|'PR'|'PS'|'PT'|'PW'|'PY'|'QA'|'RE'|'RO'|'RS'|'RU'|'RW'|'SA'|'SB'|'SC'|'SD'|'SE'|'SG'|'SH'|'SI'|'SK'|'SL'|'SM'|'SN'|'SO'|'SOUTHEAST_ASIA'|'SOUTHERN_LATIN_AMERICA'|'SR'|'SS'|'ST'|'SUB_SAHARAN_AFRICA'|'SV'|'SX'|'SY'|'SZ'|'TAIWAN_SUB_REGION'|'TC'|'TD'|'TF'|'TG'|'TH'|'TJ'|'TK'|'TL'|'TM'|'TN'|'TO'|'TR'|'TT'|'TV'|'TW'|'TZ'|'UA'|'UG'|'UM'|'UNITED_KINGDOM_AND_IRELAND'|'UNITED_STATES_SUB_REGION'|'US'|'UY'|'UZ'|'VA'|'VC'|'VE'|'VG'|'VI'|'VN'|'VU'|'WF'|'XK'|'YE'|'YT'|'ZA'|'ZM'|'ZW',
 *     Stage?: 'BUILD'|'MARKET'|'ONBOARD'|'SELL',
 *     DueAt?: int|string|\DateTimeInterface,
 *     ParentItemId?: string,
 *     ContributesToItemIds?: list<string>,
 *     Keywords?: list<string>,
 *     Detail?: array,
 *     ClientToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result createConnectionInvitation(array $args = [])
 * @phpstan-method \Aws\Result createConnectionInvitation(array{
 *     Catalog?: string,
 *     ClientToken?: string,
 *     ConnectionType?: 'OPPORTUNITY_COLLABORATION'|'SUBSIDIARY',
 *     Email?: string,
 *     Message?: string,
 *     Name?: string,
 *     ReceiverIdentifier?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createConnectionInvitationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createConnectionInvitationAsync(array{
 *     Catalog?: string,
 *     ClientToken?: string,
 *     ConnectionType?: 'OPPORTUNITY_COLLABORATION'|'SUBSIDIARY',
 *     Email?: string,
 *     Message?: string,
 *     Name?: string,
 *     ReceiverIdentifier?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result createPartner(array $args = [])
 * @phpstan-method \Aws\Result createPartner(array{
 *     Catalog?: string,
 *     ClientToken?: string,
 *     LegalName?: string,
 *     PrimarySolutionType?: 'COMMUNICATION_SERVICES'|'CONSULTING_SERVICES'|'HARDWARE_PRODUCTS'|'MANAGED_SERVICES'|'PROFESSIONAL_SERVICES'|'SOFTWARE_PRODUCTS'|'TRAINING_SERVICES'|'VALUE_ADDED_RESALE_AWS_SERVICES',
 *     AllianceLeadContact?: array{FirstName?: string, LastName?: string, Email?: string, BusinessTitle?: string, ...},
 *     EmailVerificationCode?: string,
 *     Tags?: list<array{Key?: string, Value?: string, ...}>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createPartnerAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createPartnerAsync(array{
 *     Catalog?: string,
 *     ClientToken?: string,
 *     LegalName?: string,
 *     PrimarySolutionType?: 'COMMUNICATION_SERVICES'|'CONSULTING_SERVICES'|'HARDWARE_PRODUCTS'|'MANAGED_SERVICES'|'PROFESSIONAL_SERVICES'|'SOFTWARE_PRODUCTS'|'TRAINING_SERVICES'|'VALUE_ADDED_RESALE_AWS_SERVICES',
 *     AllianceLeadContact?: array{FirstName?: string, LastName?: string, Email?: string, BusinessTitle?: string, ...},
 *     EmailVerificationCode?: string,
 *     Tags?: list<array{Key?: string, Value?: string, ...}>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result deleteBusinessPlanAttachment(array $args = [])
 * @phpstan-method \Aws\Result deleteBusinessPlanAttachment(array{Catalog?: string, PlanIdentifier?: string, FileName?: string, ClientToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteBusinessPlanAttachmentAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteBusinessPlanAttachmentAsync(array{Catalog?: string, PlanIdentifier?: string, FileName?: string, ClientToken?: string, ...} $args = [])
 * @method \Aws\Result deleteBusinessPlanItem(array $args = [])
 * @phpstan-method \Aws\Result deleteBusinessPlanItem(array{Catalog?: string, PlanIdentifier?: string, PlanItemId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteBusinessPlanItemAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteBusinessPlanItemAsync(array{Catalog?: string, PlanIdentifier?: string, PlanItemId?: string, ...} $args = [])
 * @method \Aws\Result disassociateAwsTrainingCertificationEmailDomain(array $args = [])
 * @phpstan-method \Aws\Result disassociateAwsTrainingCertificationEmailDomain(array{Catalog?: string, Identifier?: string, ClientToken?: string, DomainName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise disassociateAwsTrainingCertificationEmailDomainAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise disassociateAwsTrainingCertificationEmailDomainAsync(array{Catalog?: string, Identifier?: string, ClientToken?: string, DomainName?: string, ...} $args = [])
 * @method \Aws\Result disassociateBusinessPlan(array $args = [])
 * @phpstan-method \Aws\Result disassociateBusinessPlan(array{
 *     Catalog?: string,
 *     PlanIdentifier?: string,
 *     PlanItemId?: string,
 *     AssociationResourceIdentifier?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise disassociateBusinessPlanAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise disassociateBusinessPlanAsync(array{
 *     Catalog?: string,
 *     PlanIdentifier?: string,
 *     PlanItemId?: string,
 *     AssociationResourceIdentifier?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result getAllianceLeadContact(array $args = [])
 * @phpstan-method \Aws\Result getAllianceLeadContact(array{Catalog?: string, Identifier?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getAllianceLeadContactAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getAllianceLeadContactAsync(array{Catalog?: string, Identifier?: string, ...} $args = [])
 * @method \Aws\Result getBusinessPlan(array $args = [])
 * @phpstan-method \Aws\Result getBusinessPlan(array{Catalog?: string, Identifier?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getBusinessPlanAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getBusinessPlanAsync(array{Catalog?: string, Identifier?: string, ...} $args = [])
 * @method \Aws\Result getBusinessPlanAttachment(array $args = [])
 * @phpstan-method \Aws\Result getBusinessPlanAttachment(array{Catalog?: string, PlanIdentifier?: string, FileName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getBusinessPlanAttachmentAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getBusinessPlanAttachmentAsync(array{Catalog?: string, PlanIdentifier?: string, FileName?: string, ...} $args = [])
 * @method \Aws\Result getBusinessPlanAttachmentImportTask(array $args = [])
 * @phpstan-method \Aws\Result getBusinessPlanAttachmentImportTask(array{Catalog?: string, PlanIdentifier?: string, TaskId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getBusinessPlanAttachmentImportTaskAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getBusinessPlanAttachmentImportTaskAsync(array{Catalog?: string, PlanIdentifier?: string, TaskId?: string, ...} $args = [])
 * @method \Aws\Result getBusinessPlanItem(array $args = [])
 * @phpstan-method \Aws\Result getBusinessPlanItem(array{Catalog?: string, PlanIdentifier?: string, PlanItemId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getBusinessPlanItemAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getBusinessPlanItemAsync(array{Catalog?: string, PlanIdentifier?: string, PlanItemId?: string, ...} $args = [])
 * @method \Aws\Result getBusinessPlanItemSchema(array $args = [])
 * @phpstan-method \Aws\Result getBusinessPlanItemSchema(array{Catalog?: string, PlanIdentifier?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getBusinessPlanItemSchemaAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getBusinessPlanItemSchemaAsync(array{Catalog?: string, PlanIdentifier?: string, ...} $args = [])
 * @method \Aws\Result getBusinessPlanSettings(array $args = [])
 * @phpstan-method \Aws\Result getBusinessPlanSettings(array{Catalog?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getBusinessPlanSettingsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getBusinessPlanSettingsAsync(array{Catalog?: string, ...} $args = [])
 * @method \Aws\Result getBusinessPlanSubmissionTask(array $args = [])
 * @phpstan-method \Aws\Result getBusinessPlanSubmissionTask(array{Catalog?: string, PlanIdentifier?: string, TaskId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getBusinessPlanSubmissionTaskAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getBusinessPlanSubmissionTaskAsync(array{Catalog?: string, PlanIdentifier?: string, TaskId?: string, ...} $args = [])
 * @method \Aws\Result getConnection(array $args = [])
 * @phpstan-method \Aws\Result getConnection(array{Catalog?: string, Identifier?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getConnectionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getConnectionAsync(array{Catalog?: string, Identifier?: string, ...} $args = [])
 * @method \Aws\Result getConnectionInvitation(array $args = [])
 * @phpstan-method \Aws\Result getConnectionInvitation(array{Catalog?: string, Identifier?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getConnectionInvitationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getConnectionInvitationAsync(array{Catalog?: string, Identifier?: string, ...} $args = [])
 * @method \Aws\Result getConnectionPreferences(array $args = [])
 * @phpstan-method \Aws\Result getConnectionPreferences(array{Catalog?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getConnectionPreferencesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getConnectionPreferencesAsync(array{Catalog?: string, ...} $args = [])
 * @method \Aws\Result getPartner(array $args = [])
 * @phpstan-method \Aws\Result getPartner(array{Catalog?: string, Identifier?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getPartnerAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getPartnerAsync(array{Catalog?: string, Identifier?: string, ...} $args = [])
 * @method \Aws\Result getProfileUpdateTask(array $args = [])
 * @phpstan-method \Aws\Result getProfileUpdateTask(array{Catalog?: string, Identifier?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getProfileUpdateTaskAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getProfileUpdateTaskAsync(array{Catalog?: string, Identifier?: string, ...} $args = [])
 * @method \Aws\Result getProfileVisibility(array $args = [])
 * @phpstan-method \Aws\Result getProfileVisibility(array{Catalog?: string, Identifier?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getProfileVisibilityAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getProfileVisibilityAsync(array{Catalog?: string, Identifier?: string, ...} $args = [])
 * @method \Aws\Result getQualificationsAssociationDetails(array $args = [])
 * @phpstan-method \Aws\Result getQualificationsAssociationDetails(array{Catalog?: string, Identifier?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getQualificationsAssociationDetailsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getQualificationsAssociationDetailsAsync(array{Catalog?: string, Identifier?: string, ...} $args = [])
 * @method \Aws\Result getQualificationsAssociationTask(array $args = [])
 * @phpstan-method \Aws\Result getQualificationsAssociationTask(array{Catalog?: string, Identifier?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getQualificationsAssociationTaskAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getQualificationsAssociationTaskAsync(array{Catalog?: string, Identifier?: string, ...} $args = [])
 * @method \Aws\Result getQualificationsDisassociationTask(array $args = [])
 * @phpstan-method \Aws\Result getQualificationsDisassociationTask(array{Catalog?: string, Identifier?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getQualificationsDisassociationTaskAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getQualificationsDisassociationTaskAsync(array{Catalog?: string, Identifier?: string, ...} $args = [])
 * @method \Aws\Result getVerification(array $args = [])
 * @phpstan-method \Aws\Result getVerification(array{VerificationType?: 'BUSINESS_VERIFICATION'|'REGISTRANT_VERIFICATION', ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getVerificationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getVerificationAsync(array{VerificationType?: 'BUSINESS_VERIFICATION'|'REGISTRANT_VERIFICATION', ...} $args = [])
 * @method \Aws\Result listBusinessPlanAssociations(array $args = [])
 * @phpstan-method \Aws\Result listBusinessPlanAssociations(array{
 *     Catalog?: string,
 *     MaxResults?: int,
 *     NextToken?: string,
 *     PlanIdentifier?: string,
 *     AssociationResourceIdentifier?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listBusinessPlanAssociationsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listBusinessPlanAssociationsAsync(array{
 *     Catalog?: string,
 *     MaxResults?: int,
 *     NextToken?: string,
 *     PlanIdentifier?: string,
 *     AssociationResourceIdentifier?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listBusinessPlanAttachmentImportTasks(array $args = [])
 * @phpstan-method \Aws\Result listBusinessPlanAttachmentImportTasks(array{Catalog?: string, PlanIdentifier?: string, MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listBusinessPlanAttachmentImportTasksAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listBusinessPlanAttachmentImportTasksAsync(array{Catalog?: string, PlanIdentifier?: string, MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \Aws\Result listBusinessPlanAttachments(array $args = [])
 * @phpstan-method \Aws\Result listBusinessPlanAttachments(array{
 *     Catalog?: string,
 *     PlanIdentifier?: string,
 *     PlanItemId?: string,
 *     MaxResults?: int,
 *     NextToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listBusinessPlanAttachmentsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listBusinessPlanAttachmentsAsync(array{
 *     Catalog?: string,
 *     PlanIdentifier?: string,
 *     PlanItemId?: string,
 *     MaxResults?: int,
 *     NextToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listBusinessPlanHistory(array $args = [])
 * @phpstan-method \Aws\Result listBusinessPlanHistory(array{
 *     Catalog?: string,
 *     PlanIdentifier?: string,
 *     MaxResults?: int,
 *     NextToken?: string,
 *     Scope?: 'ITEM'|'PLAN',
 *     PlanItemId?: string,
 *     Type?: 'ACTIVITY'|'GOAL'|'INITIATIVE'|'KPI'|'PARTNERSHIP_GOAL'|'STRATEGIC_GOAL',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listBusinessPlanHistoryAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listBusinessPlanHistoryAsync(array{
 *     Catalog?: string,
 *     PlanIdentifier?: string,
 *     MaxResults?: int,
 *     NextToken?: string,
 *     Scope?: 'ITEM'|'PLAN',
 *     PlanItemId?: string,
 *     Type?: 'ACTIVITY'|'GOAL'|'INITIATIVE'|'KPI'|'PARTNERSHIP_GOAL'|'STRATEGIC_GOAL',
 *     ...,
 * } $args = [])
 * @method \Aws\Result listBusinessPlanItems(array $args = [])
 * @phpstan-method \Aws\Result listBusinessPlanItems(array{
 *     Catalog?: string,
 *     MaxResults?: int,
 *     NextToken?: string,
 *     PlanIdentifier?: string,
 *     Type?: 'ACTIVITY'|'GOAL'|'INITIATIVE'|'KPI'|'PARTNERSHIP_GOAL'|'STRATEGIC_GOAL',
 *     Status?: 'AT_RISK'|'COMPLETED'|'DROPPED'|'MISSED'|'NOT_COMPLETE'|'NOT_STARTED'|'ON_TRACK',
 *     Location?: 'AD'|'AE'|'AF'|'AG'|'AI'|'AL'|'AM'|'AO'|'AQ'|'AR'|'AS'|'ASIA_PACIFIC_AND_JAPAN'|'AT'|'AU'|'AUSTRALIA_AND_NEW_ZEALAND'|'AW'|'AX'|'AZ'|'BA'|'BB'|'BD'|'BE'|'BF'|'BG'|'BH'|'BI'|'BJ'|'BL'|'BM'|'BN'|'BO'|'BQ'|'BR'|'BRAZIL_SUB_REGION'|'BS'|'BT'|'BV'|'BW'|'BY'|'BZ'|'CA'|'CANADA_SUB_REGION'|'CD'|'CF'|'CG'|'CH'|'CHINA_MAINLAND_AND_HONG_KONG'|'CI'|'CL'|'CM'|'CN'|'CO'|'CR'|'CU'|'CV'|'CW'|'CY'|'CZ'|'DE'|'DJ'|'DK'|'DM'|'DO'|'DZ'|'EC'|'EE'|'EG'|'EH'|'ER'|'ES'|'ET'|'EUROPE_CENTRAL'|'EUROPE_MIDDLE_EAST_AND_AFRICA'|'EUROPE_NORTH'|'EUROPE_SOUTH'|'FI'|'FJ'|'FK'|'FM'|'FO'|'FR'|'FRANCE_SUB_REGION'|'GA'|'GB'|'GD'|'GE'|'GERMANY_SUB_REGION'|'GF'|'GG'|'GH'|'GI'|'GL'|'GLOBAL'|'GM'|'GN'|'GP'|'GQ'|'GR'|'GREATER_CHINA'|'GS'|'GT'|'GU'|'GW'|'GY'|'HK'|'HN'|'HR'|'HT'|'HU'|'ID'|'IE'|'IL'|'IM'|'IN'|'INDIA_SUB_REGION'|'IO'|'IQ'|'IR'|'IS'|'ISRAEL_SUB_REGION'|'IT'|'JAPAN_SUB_REGION'|'JE'|'JM'|'JO'|'JP'|'KE'|'KG'|'KH'|'KI'|'KM'|'KN'|'KOREA_SUB_REGION'|'KR'|'KW'|'KY'|'KZ'|'LA'|'LATIN_AMERICA'|'LB'|'LC'|'LI'|'LK'|'LR'|'LS'|'LT'|'LU'|'LV'|'LY'|'MA'|'MC'|'MD'|'ME'|'MEXICO_SUB_REGION'|'MF'|'MG'|'MH'|'MIDDLE_EAST_NORTH_AFRICA_AND_TURKEY'|'MK'|'ML'|'MM'|'MN'|'MO'|'MP'|'MQ'|'MR'|'MS'|'MT'|'MU'|'MV'|'MW'|'MX'|'MY'|'MZ'|'NA'|'NC'|'NE'|'NF'|'NG'|'NI'|'NL'|'NO'|'NORTHERN_LATIN_AMERICA'|'NORTH_AMERICA'|'NP'|'NR'|'NU'|'NZ'|'OM'|'PA'|'PE'|'PF'|'PG'|'PH'|'PK'|'PL'|'PM'|'PN'|'PR'|'PS'|'PT'|'PW'|'PY'|'QA'|'RE'|'RO'|'RS'|'RU'|'RW'|'SA'|'SB'|'SC'|'SD'|'SE'|'SG'|'SH'|'SI'|'SK'|'SL'|'SM'|'SN'|'SO'|'SOUTHEAST_ASIA'|'SOUTHERN_LATIN_AMERICA'|'SR'|'SS'|'ST'|'SUB_SAHARAN_AFRICA'|'SV'|'SX'|'SY'|'SZ'|'TAIWAN_SUB_REGION'|'TC'|'TD'|'TF'|'TG'|'TH'|'TJ'|'TK'|'TL'|'TM'|'TN'|'TO'|'TR'|'TT'|'TV'|'TW'|'TZ'|'UA'|'UG'|'UM'|'UNITED_KINGDOM_AND_IRELAND'|'UNITED_STATES_SUB_REGION'|'US'|'UY'|'UZ'|'VA'|'VC'|'VE'|'VG'|'VI'|'VN'|'VU'|'WF'|'XK'|'YE'|'YT'|'ZA'|'ZM'|'ZW',
 *     ParentItemId?: string,
 *     ContributionByItemId?: string,
 *     ContributionToItemId?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listBusinessPlanItemsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listBusinessPlanItemsAsync(array{
 *     Catalog?: string,
 *     MaxResults?: int,
 *     NextToken?: string,
 *     PlanIdentifier?: string,
 *     Type?: 'ACTIVITY'|'GOAL'|'INITIATIVE'|'KPI'|'PARTNERSHIP_GOAL'|'STRATEGIC_GOAL',
 *     Status?: 'AT_RISK'|'COMPLETED'|'DROPPED'|'MISSED'|'NOT_COMPLETE'|'NOT_STARTED'|'ON_TRACK',
 *     Location?: 'AD'|'AE'|'AF'|'AG'|'AI'|'AL'|'AM'|'AO'|'AQ'|'AR'|'AS'|'ASIA_PACIFIC_AND_JAPAN'|'AT'|'AU'|'AUSTRALIA_AND_NEW_ZEALAND'|'AW'|'AX'|'AZ'|'BA'|'BB'|'BD'|'BE'|'BF'|'BG'|'BH'|'BI'|'BJ'|'BL'|'BM'|'BN'|'BO'|'BQ'|'BR'|'BRAZIL_SUB_REGION'|'BS'|'BT'|'BV'|'BW'|'BY'|'BZ'|'CA'|'CANADA_SUB_REGION'|'CD'|'CF'|'CG'|'CH'|'CHINA_MAINLAND_AND_HONG_KONG'|'CI'|'CL'|'CM'|'CN'|'CO'|'CR'|'CU'|'CV'|'CW'|'CY'|'CZ'|'DE'|'DJ'|'DK'|'DM'|'DO'|'DZ'|'EC'|'EE'|'EG'|'EH'|'ER'|'ES'|'ET'|'EUROPE_CENTRAL'|'EUROPE_MIDDLE_EAST_AND_AFRICA'|'EUROPE_NORTH'|'EUROPE_SOUTH'|'FI'|'FJ'|'FK'|'FM'|'FO'|'FR'|'FRANCE_SUB_REGION'|'GA'|'GB'|'GD'|'GE'|'GERMANY_SUB_REGION'|'GF'|'GG'|'GH'|'GI'|'GL'|'GLOBAL'|'GM'|'GN'|'GP'|'GQ'|'GR'|'GREATER_CHINA'|'GS'|'GT'|'GU'|'GW'|'GY'|'HK'|'HN'|'HR'|'HT'|'HU'|'ID'|'IE'|'IL'|'IM'|'IN'|'INDIA_SUB_REGION'|'IO'|'IQ'|'IR'|'IS'|'ISRAEL_SUB_REGION'|'IT'|'JAPAN_SUB_REGION'|'JE'|'JM'|'JO'|'JP'|'KE'|'KG'|'KH'|'KI'|'KM'|'KN'|'KOREA_SUB_REGION'|'KR'|'KW'|'KY'|'KZ'|'LA'|'LATIN_AMERICA'|'LB'|'LC'|'LI'|'LK'|'LR'|'LS'|'LT'|'LU'|'LV'|'LY'|'MA'|'MC'|'MD'|'ME'|'MEXICO_SUB_REGION'|'MF'|'MG'|'MH'|'MIDDLE_EAST_NORTH_AFRICA_AND_TURKEY'|'MK'|'ML'|'MM'|'MN'|'MO'|'MP'|'MQ'|'MR'|'MS'|'MT'|'MU'|'MV'|'MW'|'MX'|'MY'|'MZ'|'NA'|'NC'|'NE'|'NF'|'NG'|'NI'|'NL'|'NO'|'NORTHERN_LATIN_AMERICA'|'NORTH_AMERICA'|'NP'|'NR'|'NU'|'NZ'|'OM'|'PA'|'PE'|'PF'|'PG'|'PH'|'PK'|'PL'|'PM'|'PN'|'PR'|'PS'|'PT'|'PW'|'PY'|'QA'|'RE'|'RO'|'RS'|'RU'|'RW'|'SA'|'SB'|'SC'|'SD'|'SE'|'SG'|'SH'|'SI'|'SK'|'SL'|'SM'|'SN'|'SO'|'SOUTHEAST_ASIA'|'SOUTHERN_LATIN_AMERICA'|'SR'|'SS'|'ST'|'SUB_SAHARAN_AFRICA'|'SV'|'SX'|'SY'|'SZ'|'TAIWAN_SUB_REGION'|'TC'|'TD'|'TF'|'TG'|'TH'|'TJ'|'TK'|'TL'|'TM'|'TN'|'TO'|'TR'|'TT'|'TV'|'TW'|'TZ'|'UA'|'UG'|'UM'|'UNITED_KINGDOM_AND_IRELAND'|'UNITED_STATES_SUB_REGION'|'US'|'UY'|'UZ'|'VA'|'VC'|'VE'|'VG'|'VI'|'VN'|'VU'|'WF'|'XK'|'YE'|'YT'|'ZA'|'ZM'|'ZW',
 *     ParentItemId?: string,
 *     ContributionByItemId?: string,
 *     ContributionToItemId?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listBusinessPlanSubmissionTasks(array $args = [])
 * @phpstan-method \Aws\Result listBusinessPlanSubmissionTasks(array{Catalog?: string, PlanIdentifier?: string, MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listBusinessPlanSubmissionTasksAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listBusinessPlanSubmissionTasksAsync(array{Catalog?: string, PlanIdentifier?: string, MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \Aws\Result listBusinessPlans(array $args = [])
 * @phpstan-method \Aws\Result listBusinessPlans(array{
 *     Catalog?: string,
 *     MaxResults?: int,
 *     NextToken?: string,
 *     Status?: 'ACTIVE'|'CANCELED'|'COMPLETED'|'DRAFT'|'IN_REVIEW',
 *     Name?: string,
 *     Location?: 'AD'|'AE'|'AF'|'AG'|'AI'|'AL'|'AM'|'AO'|'AQ'|'AR'|'AS'|'ASIA_PACIFIC_AND_JAPAN'|'AT'|'AU'|'AUSTRALIA_AND_NEW_ZEALAND'|'AW'|'AX'|'AZ'|'BA'|'BB'|'BD'|'BE'|'BF'|'BG'|'BH'|'BI'|'BJ'|'BL'|'BM'|'BN'|'BO'|'BQ'|'BR'|'BRAZIL_SUB_REGION'|'BS'|'BT'|'BV'|'BW'|'BY'|'BZ'|'CA'|'CANADA_SUB_REGION'|'CD'|'CF'|'CG'|'CH'|'CHINA_MAINLAND_AND_HONG_KONG'|'CI'|'CL'|'CM'|'CN'|'CO'|'CR'|'CU'|'CV'|'CW'|'CY'|'CZ'|'DE'|'DJ'|'DK'|'DM'|'DO'|'DZ'|'EC'|'EE'|'EG'|'EH'|'ER'|'ES'|'ET'|'EUROPE_CENTRAL'|'EUROPE_MIDDLE_EAST_AND_AFRICA'|'EUROPE_NORTH'|'EUROPE_SOUTH'|'FI'|'FJ'|'FK'|'FM'|'FO'|'FR'|'FRANCE_SUB_REGION'|'GA'|'GB'|'GD'|'GE'|'GERMANY_SUB_REGION'|'GF'|'GG'|'GH'|'GI'|'GL'|'GLOBAL'|'GM'|'GN'|'GP'|'GQ'|'GR'|'GREATER_CHINA'|'GS'|'GT'|'GU'|'GW'|'GY'|'HK'|'HN'|'HR'|'HT'|'HU'|'ID'|'IE'|'IL'|'IM'|'IN'|'INDIA_SUB_REGION'|'IO'|'IQ'|'IR'|'IS'|'ISRAEL_SUB_REGION'|'IT'|'JAPAN_SUB_REGION'|'JE'|'JM'|'JO'|'JP'|'KE'|'KG'|'KH'|'KI'|'KM'|'KN'|'KOREA_SUB_REGION'|'KR'|'KW'|'KY'|'KZ'|'LA'|'LATIN_AMERICA'|'LB'|'LC'|'LI'|'LK'|'LR'|'LS'|'LT'|'LU'|'LV'|'LY'|'MA'|'MC'|'MD'|'ME'|'MEXICO_SUB_REGION'|'MF'|'MG'|'MH'|'MIDDLE_EAST_NORTH_AFRICA_AND_TURKEY'|'MK'|'ML'|'MM'|'MN'|'MO'|'MP'|'MQ'|'MR'|'MS'|'MT'|'MU'|'MV'|'MW'|'MX'|'MY'|'MZ'|'NA'|'NC'|'NE'|'NF'|'NG'|'NI'|'NL'|'NO'|'NORTHERN_LATIN_AMERICA'|'NORTH_AMERICA'|'NP'|'NR'|'NU'|'NZ'|'OM'|'PA'|'PE'|'PF'|'PG'|'PH'|'PK'|'PL'|'PM'|'PN'|'PR'|'PS'|'PT'|'PW'|'PY'|'QA'|'RE'|'RO'|'RS'|'RU'|'RW'|'SA'|'SB'|'SC'|'SD'|'SE'|'SG'|'SH'|'SI'|'SK'|'SL'|'SM'|'SN'|'SO'|'SOUTHEAST_ASIA'|'SOUTHERN_LATIN_AMERICA'|'SR'|'SS'|'ST'|'SUB_SAHARAN_AFRICA'|'SV'|'SX'|'SY'|'SZ'|'TAIWAN_SUB_REGION'|'TC'|'TD'|'TF'|'TG'|'TH'|'TJ'|'TK'|'TL'|'TM'|'TN'|'TO'|'TR'|'TT'|'TV'|'TW'|'TZ'|'UA'|'UG'|'UM'|'UNITED_KINGDOM_AND_IRELAND'|'UNITED_STATES_SUB_REGION'|'US'|'UY'|'UZ'|'VA'|'VC'|'VE'|'VG'|'VI'|'VN'|'VU'|'WF'|'XK'|'YE'|'YT'|'ZA'|'ZM'|'ZW',
 *     EndedAfter?: int|string|\DateTimeInterface,
 *     EndedBefore?: int|string|\DateTimeInterface,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listBusinessPlansAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listBusinessPlansAsync(array{
 *     Catalog?: string,
 *     MaxResults?: int,
 *     NextToken?: string,
 *     Status?: 'ACTIVE'|'CANCELED'|'COMPLETED'|'DRAFT'|'IN_REVIEW',
 *     Name?: string,
 *     Location?: 'AD'|'AE'|'AF'|'AG'|'AI'|'AL'|'AM'|'AO'|'AQ'|'AR'|'AS'|'ASIA_PACIFIC_AND_JAPAN'|'AT'|'AU'|'AUSTRALIA_AND_NEW_ZEALAND'|'AW'|'AX'|'AZ'|'BA'|'BB'|'BD'|'BE'|'BF'|'BG'|'BH'|'BI'|'BJ'|'BL'|'BM'|'BN'|'BO'|'BQ'|'BR'|'BRAZIL_SUB_REGION'|'BS'|'BT'|'BV'|'BW'|'BY'|'BZ'|'CA'|'CANADA_SUB_REGION'|'CD'|'CF'|'CG'|'CH'|'CHINA_MAINLAND_AND_HONG_KONG'|'CI'|'CL'|'CM'|'CN'|'CO'|'CR'|'CU'|'CV'|'CW'|'CY'|'CZ'|'DE'|'DJ'|'DK'|'DM'|'DO'|'DZ'|'EC'|'EE'|'EG'|'EH'|'ER'|'ES'|'ET'|'EUROPE_CENTRAL'|'EUROPE_MIDDLE_EAST_AND_AFRICA'|'EUROPE_NORTH'|'EUROPE_SOUTH'|'FI'|'FJ'|'FK'|'FM'|'FO'|'FR'|'FRANCE_SUB_REGION'|'GA'|'GB'|'GD'|'GE'|'GERMANY_SUB_REGION'|'GF'|'GG'|'GH'|'GI'|'GL'|'GLOBAL'|'GM'|'GN'|'GP'|'GQ'|'GR'|'GREATER_CHINA'|'GS'|'GT'|'GU'|'GW'|'GY'|'HK'|'HN'|'HR'|'HT'|'HU'|'ID'|'IE'|'IL'|'IM'|'IN'|'INDIA_SUB_REGION'|'IO'|'IQ'|'IR'|'IS'|'ISRAEL_SUB_REGION'|'IT'|'JAPAN_SUB_REGION'|'JE'|'JM'|'JO'|'JP'|'KE'|'KG'|'KH'|'KI'|'KM'|'KN'|'KOREA_SUB_REGION'|'KR'|'KW'|'KY'|'KZ'|'LA'|'LATIN_AMERICA'|'LB'|'LC'|'LI'|'LK'|'LR'|'LS'|'LT'|'LU'|'LV'|'LY'|'MA'|'MC'|'MD'|'ME'|'MEXICO_SUB_REGION'|'MF'|'MG'|'MH'|'MIDDLE_EAST_NORTH_AFRICA_AND_TURKEY'|'MK'|'ML'|'MM'|'MN'|'MO'|'MP'|'MQ'|'MR'|'MS'|'MT'|'MU'|'MV'|'MW'|'MX'|'MY'|'MZ'|'NA'|'NC'|'NE'|'NF'|'NG'|'NI'|'NL'|'NO'|'NORTHERN_LATIN_AMERICA'|'NORTH_AMERICA'|'NP'|'NR'|'NU'|'NZ'|'OM'|'PA'|'PE'|'PF'|'PG'|'PH'|'PK'|'PL'|'PM'|'PN'|'PR'|'PS'|'PT'|'PW'|'PY'|'QA'|'RE'|'RO'|'RS'|'RU'|'RW'|'SA'|'SB'|'SC'|'SD'|'SE'|'SG'|'SH'|'SI'|'SK'|'SL'|'SM'|'SN'|'SO'|'SOUTHEAST_ASIA'|'SOUTHERN_LATIN_AMERICA'|'SR'|'SS'|'ST'|'SUB_SAHARAN_AFRICA'|'SV'|'SX'|'SY'|'SZ'|'TAIWAN_SUB_REGION'|'TC'|'TD'|'TF'|'TG'|'TH'|'TJ'|'TK'|'TL'|'TM'|'TN'|'TO'|'TR'|'TT'|'TV'|'TW'|'TZ'|'UA'|'UG'|'UM'|'UNITED_KINGDOM_AND_IRELAND'|'UNITED_STATES_SUB_REGION'|'US'|'UY'|'UZ'|'VA'|'VC'|'VE'|'VG'|'VI'|'VN'|'VU'|'WF'|'XK'|'YE'|'YT'|'ZA'|'ZM'|'ZW',
 *     EndedAfter?: int|string|\DateTimeInterface,
 *     EndedBefore?: int|string|\DateTimeInterface,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listConnectionInvitations(array $args = [])
 * @phpstan-method \Aws\Result listConnectionInvitations(array{
 *     Catalog?: string,
 *     NextToken?: string,
 *     ConnectionType?: 'OPPORTUNITY_COLLABORATION'|'SUBSIDIARY',
 *     MaxResults?: int,
 *     OtherParticipantIdentifiers?: list<string>,
 *     ParticipantType?: 'RECEIVER'|'SENDER',
 *     Status?: 'ACCEPTED'|'CANCELED'|'EXPIRED'|'PENDING'|'REJECTED',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listConnectionInvitationsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listConnectionInvitationsAsync(array{
 *     Catalog?: string,
 *     NextToken?: string,
 *     ConnectionType?: 'OPPORTUNITY_COLLABORATION'|'SUBSIDIARY',
 *     MaxResults?: int,
 *     OtherParticipantIdentifiers?: list<string>,
 *     ParticipantType?: 'RECEIVER'|'SENDER',
 *     Status?: 'ACCEPTED'|'CANCELED'|'EXPIRED'|'PENDING'|'REJECTED',
 *     ...,
 * } $args = [])
 * @method \Aws\Result listConnections(array $args = [])
 * @phpstan-method \Aws\Result listConnections(array{
 *     Catalog?: string,
 *     NextToken?: string,
 *     ConnectionType?: string,
 *     MaxResults?: int,
 *     OtherParticipantIdentifiers?: list<string>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listConnectionsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listConnectionsAsync(array{
 *     Catalog?: string,
 *     NextToken?: string,
 *     ConnectionType?: string,
 *     MaxResults?: int,
 *     OtherParticipantIdentifiers?: list<string>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listPartners(array $args = [])
 * @phpstan-method \Aws\Result listPartners(array{Catalog?: string, NextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listPartnersAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listPartnersAsync(array{Catalog?: string, NextToken?: string, ...} $args = [])
 * @method \Aws\Result listTagsForResource(array $args = [])
 * @phpstan-method \Aws\Result listTagsForResource(array{ResourceArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listTagsForResourceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listTagsForResourceAsync(array{ResourceArn?: string, ...} $args = [])
 * @method \Aws\Result putAllianceLeadContact(array $args = [])
 * @phpstan-method \Aws\Result putAllianceLeadContact(array{
 *     Catalog?: string,
 *     Identifier?: string,
 *     AllianceLeadContact?: array{FirstName?: string, LastName?: string, Email?: string, BusinessTitle?: string, ...},
 *     EmailVerificationCode?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise putAllianceLeadContactAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise putAllianceLeadContactAsync(array{
 *     Catalog?: string,
 *     Identifier?: string,
 *     AllianceLeadContact?: array{FirstName?: string, LastName?: string, Email?: string, BusinessTitle?: string, ...},
 *     EmailVerificationCode?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result putBusinessPlanSettings(array $args = [])
 * @phpstan-method \Aws\Result putBusinessPlanSettings(array{Catalog?: string, AllowAwsEngagement?: 'DISABLED'|'ENABLED', ClientToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise putBusinessPlanSettingsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise putBusinessPlanSettingsAsync(array{Catalog?: string, AllowAwsEngagement?: 'DISABLED'|'ENABLED', ClientToken?: string, ...} $args = [])
 * @method \Aws\Result putProfileVisibility(array $args = [])
 * @phpstan-method \Aws\Result putProfileVisibility(array{Catalog?: string, Identifier?: string, Visibility?: 'PRIVATE'|'PUBLIC', ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise putProfileVisibilityAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise putProfileVisibilityAsync(array{Catalog?: string, Identifier?: string, Visibility?: 'PRIVATE'|'PUBLIC', ...} $args = [])
 * @method \Aws\Result rejectConnectionInvitation(array $args = [])
 * @phpstan-method \Aws\Result rejectConnectionInvitation(array{Catalog?: string, Identifier?: string, ClientToken?: string, Reason?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise rejectConnectionInvitationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise rejectConnectionInvitationAsync(array{Catalog?: string, Identifier?: string, ClientToken?: string, Reason?: string, ...} $args = [])
 * @method \Aws\Result sendEmailVerificationCode(array $args = [])
 * @phpstan-method \Aws\Result sendEmailVerificationCode(array{Catalog?: string, Email?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise sendEmailVerificationCodeAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise sendEmailVerificationCodeAsync(array{Catalog?: string, Email?: string, ...} $args = [])
 * @method \Aws\Result startBusinessPlanAttachmentImportTask(array $args = [])
 * @phpstan-method \Aws\Result startBusinessPlanAttachmentImportTask(array{
 *     Catalog?: string,
 *     PlanIdentifier?: string,
 *     FileUrl?: string,
 *     PlanItemId?: string,
 *     ClientToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise startBusinessPlanAttachmentImportTaskAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise startBusinessPlanAttachmentImportTaskAsync(array{
 *     Catalog?: string,
 *     PlanIdentifier?: string,
 *     FileUrl?: string,
 *     PlanItemId?: string,
 *     ClientToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result startBusinessPlanSubmissionTask(array $args = [])
 * @phpstan-method \Aws\Result startBusinessPlanSubmissionTask(array{Catalog?: string, PlanIdentifier?: string, ClientToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise startBusinessPlanSubmissionTaskAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise startBusinessPlanSubmissionTaskAsync(array{Catalog?: string, PlanIdentifier?: string, ClientToken?: string, ...} $args = [])
 * @method \Aws\Result startProfileUpdateTask(array $args = [])
 * @phpstan-method \Aws\Result startProfileUpdateTask(array{
 *     Catalog?: string,
 *     Identifier?: string,
 *     ClientToken?: string,
 *     TaskDetails?: array{
 *         DisplayName?: string,
 *         Description?: string,
 *         WebsiteUrl?: string,
 *         LogoUrl?: string,
 *         PrimarySolutionType?: 'COMMUNICATION_SERVICES'|'CONSULTING_SERVICES'|'HARDWARE_PRODUCTS'|'MANAGED_SERVICES'|'PROFESSIONAL_SERVICES'|'SOFTWARE_PRODUCTS'|'TRAINING_SERVICES'|'VALUE_ADDED_RESALE_AWS_SERVICES',
 *         IndustrySegments?: list<'AGRICULTURE_MINING'|'BIOTECHNOLOGY'|'BUSINESS_CONSUMER_SERVICES'|'BUSINESS_SERV'|'COMMUNICATIONS'|'COMPUTERS_ELECTRONICS'|'COMPUTER_HARDWARE'|'COMPUTER_SOFTWARE'|'CONSUMER_GOODS'|'CONSUMER_RELATED'|'EDUCATION'|'ENERGY_UTILITIES'|'FINANCIAL_SERVICES'|'GAMING'|'GOVERNMENT'|'GOVERNMENT_EDUCATION_PUBLIC_SERVICES'|'HEALTHCARE'|'HEALTHCARE_PHARMACEUTICALS_BIOTECH'|'INDUSTRIAL_ENERGY'|'INTERNET_SPECIFIC'|'LIFE_SCIENCES'|'MANUFACTURING'|'MEDIA_ENTERTAINMENT'|'MEDIA_ENTERTAINMENT_LEISURE'|'MEDICAL_HEALTH'|'NON_PROFIT_ORGANIZATION'|'OTHER'|'PROFESSIONAL_SERVICES'|'REAL_ESTATE_CONSTRUCTION'|'RETAIL'|'RETAIL_WHOLESALE_DISTRIBUTION'|'SEMICONDUCTOR_ELECTR'|'SOFTWARE_INTERNET'|'TELECOMMUNICATIONS'|'TRANSPORTATION_LOGISTICS'|'TRAVEL_HOSPITALITY'|'WHOLESALE_DISTRIBUTION'>,
 *         TranslationSourceLocale?: string,
 *         LocalizedContents?: list<array>,
 *         Headquarters?: array{CountryCode?: string, SubdivisionCode?: string, ...},
 *         ...,
 *     },
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise startProfileUpdateTaskAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise startProfileUpdateTaskAsync(array{
 *     Catalog?: string,
 *     Identifier?: string,
 *     ClientToken?: string,
 *     TaskDetails?: array{
 *         DisplayName?: string,
 *         Description?: string,
 *         WebsiteUrl?: string,
 *         LogoUrl?: string,
 *         PrimarySolutionType?: 'COMMUNICATION_SERVICES'|'CONSULTING_SERVICES'|'HARDWARE_PRODUCTS'|'MANAGED_SERVICES'|'PROFESSIONAL_SERVICES'|'SOFTWARE_PRODUCTS'|'TRAINING_SERVICES'|'VALUE_ADDED_RESALE_AWS_SERVICES',
 *         IndustrySegments?: list<'AGRICULTURE_MINING'|'BIOTECHNOLOGY'|'BUSINESS_CONSUMER_SERVICES'|'BUSINESS_SERV'|'COMMUNICATIONS'|'COMPUTERS_ELECTRONICS'|'COMPUTER_HARDWARE'|'COMPUTER_SOFTWARE'|'CONSUMER_GOODS'|'CONSUMER_RELATED'|'EDUCATION'|'ENERGY_UTILITIES'|'FINANCIAL_SERVICES'|'GAMING'|'GOVERNMENT'|'GOVERNMENT_EDUCATION_PUBLIC_SERVICES'|'HEALTHCARE'|'HEALTHCARE_PHARMACEUTICALS_BIOTECH'|'INDUSTRIAL_ENERGY'|'INTERNET_SPECIFIC'|'LIFE_SCIENCES'|'MANUFACTURING'|'MEDIA_ENTERTAINMENT'|'MEDIA_ENTERTAINMENT_LEISURE'|'MEDICAL_HEALTH'|'NON_PROFIT_ORGANIZATION'|'OTHER'|'PROFESSIONAL_SERVICES'|'REAL_ESTATE_CONSTRUCTION'|'RETAIL'|'RETAIL_WHOLESALE_DISTRIBUTION'|'SEMICONDUCTOR_ELECTR'|'SOFTWARE_INTERNET'|'TELECOMMUNICATIONS'|'TRANSPORTATION_LOGISTICS'|'TRAVEL_HOSPITALITY'|'WHOLESALE_DISTRIBUTION'>,
 *         TranslationSourceLocale?: string,
 *         LocalizedContents?: list<array>,
 *         Headquarters?: array{CountryCode?: string, SubdivisionCode?: string, ...},
 *         ...,
 *     },
 *     ...,
 * } $args = [])
 * @method \Aws\Result startQualificationsAssociationTask(array $args = [])
 * @phpstan-method \Aws\Result startQualificationsAssociationTask(array{
 *     Catalog?: string,
 *     Identifier?: string,
 *     ClientToken?: string,
 *     PrimaryPartner?: array{ProfileId?: string, AccountId?: string, ...},
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise startQualificationsAssociationTaskAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise startQualificationsAssociationTaskAsync(array{
 *     Catalog?: string,
 *     Identifier?: string,
 *     ClientToken?: string,
 *     PrimaryPartner?: array{ProfileId?: string, AccountId?: string, ...},
 *     ...,
 * } $args = [])
 * @method \Aws\Result startQualificationsDisassociationTask(array $args = [])
 * @phpstan-method \Aws\Result startQualificationsDisassociationTask(array{
 *     Catalog?: string,
 *     Identifier?: string,
 *     ClientToken?: string,
 *     AssociatedPartner?: array{ProfileId?: string, AccountId?: string, ...},
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise startQualificationsDisassociationTaskAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise startQualificationsDisassociationTaskAsync(array{
 *     Catalog?: string,
 *     Identifier?: string,
 *     ClientToken?: string,
 *     AssociatedPartner?: array{ProfileId?: string, AccountId?: string, ...},
 *     ...,
 * } $args = [])
 * @method \Aws\Result startVerification(array $args = [])
 * @phpstan-method \Aws\Result startVerification(array{
 *     ClientToken?: string,
 *     VerificationDetails?: array{
 *         BusinessVerificationDetails?: array{
 *             LegalName?: string,
 *             RegistrationId?: string,
 *             CountryCode?: string,
 *             JurisdictionOfIncorporation?: string,
 *             ...,
 *         },
 *         RegistrantVerificationDetails?: array,
 *         ...,
 *     },
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise startVerificationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise startVerificationAsync(array{
 *     ClientToken?: string,
 *     VerificationDetails?: array{
 *         BusinessVerificationDetails?: array{
 *             LegalName?: string,
 *             RegistrationId?: string,
 *             CountryCode?: string,
 *             JurisdictionOfIncorporation?: string,
 *             ...,
 *         },
 *         RegistrantVerificationDetails?: array,
 *         ...,
 *     },
 *     ...,
 * } $args = [])
 * @method \Aws\Result tagResource(array $args = [])
 * @phpstan-method \Aws\Result tagResource(array{ResourceArn?: string, Tags?: list<array{Key?: string, Value?: string, ...}>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise tagResourceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise tagResourceAsync(array{ResourceArn?: string, Tags?: list<array{Key?: string, Value?: string, ...}>, ...} $args = [])
 * @method \Aws\Result untagResource(array $args = [])
 * @phpstan-method \Aws\Result untagResource(array{ResourceArn?: string, TagKeys?: list<string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise untagResourceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise untagResourceAsync(array{ResourceArn?: string, TagKeys?: list<string>, ...} $args = [])
 * @method \Aws\Result updateBusinessPlan(array $args = [])
 * @phpstan-method \Aws\Result updateBusinessPlan(array{
 *     Catalog?: string,
 *     Identifier?: string,
 *     Name?: string,
 *     EndedAt?: int|string|\DateTimeInterface,
 *     Location?: 'AD'|'AE'|'AF'|'AG'|'AI'|'AL'|'AM'|'AO'|'AQ'|'AR'|'AS'|'ASIA_PACIFIC_AND_JAPAN'|'AT'|'AU'|'AUSTRALIA_AND_NEW_ZEALAND'|'AW'|'AX'|'AZ'|'BA'|'BB'|'BD'|'BE'|'BF'|'BG'|'BH'|'BI'|'BJ'|'BL'|'BM'|'BN'|'BO'|'BQ'|'BR'|'BRAZIL_SUB_REGION'|'BS'|'BT'|'BV'|'BW'|'BY'|'BZ'|'CA'|'CANADA_SUB_REGION'|'CD'|'CF'|'CG'|'CH'|'CHINA_MAINLAND_AND_HONG_KONG'|'CI'|'CL'|'CM'|'CN'|'CO'|'CR'|'CU'|'CV'|'CW'|'CY'|'CZ'|'DE'|'DJ'|'DK'|'DM'|'DO'|'DZ'|'EC'|'EE'|'EG'|'EH'|'ER'|'ES'|'ET'|'EUROPE_CENTRAL'|'EUROPE_MIDDLE_EAST_AND_AFRICA'|'EUROPE_NORTH'|'EUROPE_SOUTH'|'FI'|'FJ'|'FK'|'FM'|'FO'|'FR'|'FRANCE_SUB_REGION'|'GA'|'GB'|'GD'|'GE'|'GERMANY_SUB_REGION'|'GF'|'GG'|'GH'|'GI'|'GL'|'GLOBAL'|'GM'|'GN'|'GP'|'GQ'|'GR'|'GREATER_CHINA'|'GS'|'GT'|'GU'|'GW'|'GY'|'HK'|'HN'|'HR'|'HT'|'HU'|'ID'|'IE'|'IL'|'IM'|'IN'|'INDIA_SUB_REGION'|'IO'|'IQ'|'IR'|'IS'|'ISRAEL_SUB_REGION'|'IT'|'JAPAN_SUB_REGION'|'JE'|'JM'|'JO'|'JP'|'KE'|'KG'|'KH'|'KI'|'KM'|'KN'|'KOREA_SUB_REGION'|'KR'|'KW'|'KY'|'KZ'|'LA'|'LATIN_AMERICA'|'LB'|'LC'|'LI'|'LK'|'LR'|'LS'|'LT'|'LU'|'LV'|'LY'|'MA'|'MC'|'MD'|'ME'|'MEXICO_SUB_REGION'|'MF'|'MG'|'MH'|'MIDDLE_EAST_NORTH_AFRICA_AND_TURKEY'|'MK'|'ML'|'MM'|'MN'|'MO'|'MP'|'MQ'|'MR'|'MS'|'MT'|'MU'|'MV'|'MW'|'MX'|'MY'|'MZ'|'NA'|'NC'|'NE'|'NF'|'NG'|'NI'|'NL'|'NO'|'NORTHERN_LATIN_AMERICA'|'NORTH_AMERICA'|'NP'|'NR'|'NU'|'NZ'|'OM'|'PA'|'PE'|'PF'|'PG'|'PH'|'PK'|'PL'|'PM'|'PN'|'PR'|'PS'|'PT'|'PW'|'PY'|'QA'|'RE'|'RO'|'RS'|'RU'|'RW'|'SA'|'SB'|'SC'|'SD'|'SE'|'SG'|'SH'|'SI'|'SK'|'SL'|'SM'|'SN'|'SO'|'SOUTHEAST_ASIA'|'SOUTHERN_LATIN_AMERICA'|'SR'|'SS'|'ST'|'SUB_SAHARAN_AFRICA'|'SV'|'SX'|'SY'|'SZ'|'TAIWAN_SUB_REGION'|'TC'|'TD'|'TF'|'TG'|'TH'|'TJ'|'TK'|'TL'|'TM'|'TN'|'TO'|'TR'|'TT'|'TV'|'TW'|'TZ'|'UA'|'UG'|'UM'|'UNITED_KINGDOM_AND_IRELAND'|'UNITED_STATES_SUB_REGION'|'US'|'UY'|'UZ'|'VA'|'VC'|'VE'|'VG'|'VI'|'VN'|'VU'|'WF'|'XK'|'YE'|'YT'|'ZA'|'ZM'|'ZW',
 *     AnalysisDocument?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateBusinessPlanAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateBusinessPlanAsync(array{
 *     Catalog?: string,
 *     Identifier?: string,
 *     Name?: string,
 *     EndedAt?: int|string|\DateTimeInterface,
 *     Location?: 'AD'|'AE'|'AF'|'AG'|'AI'|'AL'|'AM'|'AO'|'AQ'|'AR'|'AS'|'ASIA_PACIFIC_AND_JAPAN'|'AT'|'AU'|'AUSTRALIA_AND_NEW_ZEALAND'|'AW'|'AX'|'AZ'|'BA'|'BB'|'BD'|'BE'|'BF'|'BG'|'BH'|'BI'|'BJ'|'BL'|'BM'|'BN'|'BO'|'BQ'|'BR'|'BRAZIL_SUB_REGION'|'BS'|'BT'|'BV'|'BW'|'BY'|'BZ'|'CA'|'CANADA_SUB_REGION'|'CD'|'CF'|'CG'|'CH'|'CHINA_MAINLAND_AND_HONG_KONG'|'CI'|'CL'|'CM'|'CN'|'CO'|'CR'|'CU'|'CV'|'CW'|'CY'|'CZ'|'DE'|'DJ'|'DK'|'DM'|'DO'|'DZ'|'EC'|'EE'|'EG'|'EH'|'ER'|'ES'|'ET'|'EUROPE_CENTRAL'|'EUROPE_MIDDLE_EAST_AND_AFRICA'|'EUROPE_NORTH'|'EUROPE_SOUTH'|'FI'|'FJ'|'FK'|'FM'|'FO'|'FR'|'FRANCE_SUB_REGION'|'GA'|'GB'|'GD'|'GE'|'GERMANY_SUB_REGION'|'GF'|'GG'|'GH'|'GI'|'GL'|'GLOBAL'|'GM'|'GN'|'GP'|'GQ'|'GR'|'GREATER_CHINA'|'GS'|'GT'|'GU'|'GW'|'GY'|'HK'|'HN'|'HR'|'HT'|'HU'|'ID'|'IE'|'IL'|'IM'|'IN'|'INDIA_SUB_REGION'|'IO'|'IQ'|'IR'|'IS'|'ISRAEL_SUB_REGION'|'IT'|'JAPAN_SUB_REGION'|'JE'|'JM'|'JO'|'JP'|'KE'|'KG'|'KH'|'KI'|'KM'|'KN'|'KOREA_SUB_REGION'|'KR'|'KW'|'KY'|'KZ'|'LA'|'LATIN_AMERICA'|'LB'|'LC'|'LI'|'LK'|'LR'|'LS'|'LT'|'LU'|'LV'|'LY'|'MA'|'MC'|'MD'|'ME'|'MEXICO_SUB_REGION'|'MF'|'MG'|'MH'|'MIDDLE_EAST_NORTH_AFRICA_AND_TURKEY'|'MK'|'ML'|'MM'|'MN'|'MO'|'MP'|'MQ'|'MR'|'MS'|'MT'|'MU'|'MV'|'MW'|'MX'|'MY'|'MZ'|'NA'|'NC'|'NE'|'NF'|'NG'|'NI'|'NL'|'NO'|'NORTHERN_LATIN_AMERICA'|'NORTH_AMERICA'|'NP'|'NR'|'NU'|'NZ'|'OM'|'PA'|'PE'|'PF'|'PG'|'PH'|'PK'|'PL'|'PM'|'PN'|'PR'|'PS'|'PT'|'PW'|'PY'|'QA'|'RE'|'RO'|'RS'|'RU'|'RW'|'SA'|'SB'|'SC'|'SD'|'SE'|'SG'|'SH'|'SI'|'SK'|'SL'|'SM'|'SN'|'SO'|'SOUTHEAST_ASIA'|'SOUTHERN_LATIN_AMERICA'|'SR'|'SS'|'ST'|'SUB_SAHARAN_AFRICA'|'SV'|'SX'|'SY'|'SZ'|'TAIWAN_SUB_REGION'|'TC'|'TD'|'TF'|'TG'|'TH'|'TJ'|'TK'|'TL'|'TM'|'TN'|'TO'|'TR'|'TT'|'TV'|'TW'|'TZ'|'UA'|'UG'|'UM'|'UNITED_KINGDOM_AND_IRELAND'|'UNITED_STATES_SUB_REGION'|'US'|'UY'|'UZ'|'VA'|'VC'|'VE'|'VG'|'VI'|'VN'|'VU'|'WF'|'XK'|'YE'|'YT'|'ZA'|'ZM'|'ZW',
 *     AnalysisDocument?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result updateBusinessPlanItem(array $args = [])
 * @phpstan-method \Aws\Result updateBusinessPlanItem(array{
 *     Catalog?: string,
 *     PlanIdentifier?: string,
 *     Type?: 'ACTIVITY'|'GOAL'|'INITIATIVE'|'KPI'|'PARTNERSHIP_GOAL'|'STRATEGIC_GOAL',
 *     Name?: string,
 *     Status?: 'AT_RISK'|'COMPLETED'|'DROPPED'|'MISSED'|'NOT_COMPLETE'|'NOT_STARTED'|'ON_TRACK',
 *     Owner?: string,
 *     Location?: 'AD'|'AE'|'AF'|'AG'|'AI'|'AL'|'AM'|'AO'|'AQ'|'AR'|'AS'|'ASIA_PACIFIC_AND_JAPAN'|'AT'|'AU'|'AUSTRALIA_AND_NEW_ZEALAND'|'AW'|'AX'|'AZ'|'BA'|'BB'|'BD'|'BE'|'BF'|'BG'|'BH'|'BI'|'BJ'|'BL'|'BM'|'BN'|'BO'|'BQ'|'BR'|'BRAZIL_SUB_REGION'|'BS'|'BT'|'BV'|'BW'|'BY'|'BZ'|'CA'|'CANADA_SUB_REGION'|'CD'|'CF'|'CG'|'CH'|'CHINA_MAINLAND_AND_HONG_KONG'|'CI'|'CL'|'CM'|'CN'|'CO'|'CR'|'CU'|'CV'|'CW'|'CY'|'CZ'|'DE'|'DJ'|'DK'|'DM'|'DO'|'DZ'|'EC'|'EE'|'EG'|'EH'|'ER'|'ES'|'ET'|'EUROPE_CENTRAL'|'EUROPE_MIDDLE_EAST_AND_AFRICA'|'EUROPE_NORTH'|'EUROPE_SOUTH'|'FI'|'FJ'|'FK'|'FM'|'FO'|'FR'|'FRANCE_SUB_REGION'|'GA'|'GB'|'GD'|'GE'|'GERMANY_SUB_REGION'|'GF'|'GG'|'GH'|'GI'|'GL'|'GLOBAL'|'GM'|'GN'|'GP'|'GQ'|'GR'|'GREATER_CHINA'|'GS'|'GT'|'GU'|'GW'|'GY'|'HK'|'HN'|'HR'|'HT'|'HU'|'ID'|'IE'|'IL'|'IM'|'IN'|'INDIA_SUB_REGION'|'IO'|'IQ'|'IR'|'IS'|'ISRAEL_SUB_REGION'|'IT'|'JAPAN_SUB_REGION'|'JE'|'JM'|'JO'|'JP'|'KE'|'KG'|'KH'|'KI'|'KM'|'KN'|'KOREA_SUB_REGION'|'KR'|'KW'|'KY'|'KZ'|'LA'|'LATIN_AMERICA'|'LB'|'LC'|'LI'|'LK'|'LR'|'LS'|'LT'|'LU'|'LV'|'LY'|'MA'|'MC'|'MD'|'ME'|'MEXICO_SUB_REGION'|'MF'|'MG'|'MH'|'MIDDLE_EAST_NORTH_AFRICA_AND_TURKEY'|'MK'|'ML'|'MM'|'MN'|'MO'|'MP'|'MQ'|'MR'|'MS'|'MT'|'MU'|'MV'|'MW'|'MX'|'MY'|'MZ'|'NA'|'NC'|'NE'|'NF'|'NG'|'NI'|'NL'|'NO'|'NORTHERN_LATIN_AMERICA'|'NORTH_AMERICA'|'NP'|'NR'|'NU'|'NZ'|'OM'|'PA'|'PE'|'PF'|'PG'|'PH'|'PK'|'PL'|'PM'|'PN'|'PR'|'PS'|'PT'|'PW'|'PY'|'QA'|'RE'|'RO'|'RS'|'RU'|'RW'|'SA'|'SB'|'SC'|'SD'|'SE'|'SG'|'SH'|'SI'|'SK'|'SL'|'SM'|'SN'|'SO'|'SOUTHEAST_ASIA'|'SOUTHERN_LATIN_AMERICA'|'SR'|'SS'|'ST'|'SUB_SAHARAN_AFRICA'|'SV'|'SX'|'SY'|'SZ'|'TAIWAN_SUB_REGION'|'TC'|'TD'|'TF'|'TG'|'TH'|'TJ'|'TK'|'TL'|'TM'|'TN'|'TO'|'TR'|'TT'|'TV'|'TW'|'TZ'|'UA'|'UG'|'UM'|'UNITED_KINGDOM_AND_IRELAND'|'UNITED_STATES_SUB_REGION'|'US'|'UY'|'UZ'|'VA'|'VC'|'VE'|'VG'|'VI'|'VN'|'VU'|'WF'|'XK'|'YE'|'YT'|'ZA'|'ZM'|'ZW',
 *     Stage?: 'BUILD'|'MARKET'|'ONBOARD'|'SELL',
 *     DueAt?: int|string|\DateTimeInterface,
 *     ParentItemId?: string,
 *     ContributesToItemIds?: list<string>,
 *     Keywords?: list<string>,
 *     Detail?: array,
 *     PlanItemId?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateBusinessPlanItemAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateBusinessPlanItemAsync(array{
 *     Catalog?: string,
 *     PlanIdentifier?: string,
 *     Type?: 'ACTIVITY'|'GOAL'|'INITIATIVE'|'KPI'|'PARTNERSHIP_GOAL'|'STRATEGIC_GOAL',
 *     Name?: string,
 *     Status?: 'AT_RISK'|'COMPLETED'|'DROPPED'|'MISSED'|'NOT_COMPLETE'|'NOT_STARTED'|'ON_TRACK',
 *     Owner?: string,
 *     Location?: 'AD'|'AE'|'AF'|'AG'|'AI'|'AL'|'AM'|'AO'|'AQ'|'AR'|'AS'|'ASIA_PACIFIC_AND_JAPAN'|'AT'|'AU'|'AUSTRALIA_AND_NEW_ZEALAND'|'AW'|'AX'|'AZ'|'BA'|'BB'|'BD'|'BE'|'BF'|'BG'|'BH'|'BI'|'BJ'|'BL'|'BM'|'BN'|'BO'|'BQ'|'BR'|'BRAZIL_SUB_REGION'|'BS'|'BT'|'BV'|'BW'|'BY'|'BZ'|'CA'|'CANADA_SUB_REGION'|'CD'|'CF'|'CG'|'CH'|'CHINA_MAINLAND_AND_HONG_KONG'|'CI'|'CL'|'CM'|'CN'|'CO'|'CR'|'CU'|'CV'|'CW'|'CY'|'CZ'|'DE'|'DJ'|'DK'|'DM'|'DO'|'DZ'|'EC'|'EE'|'EG'|'EH'|'ER'|'ES'|'ET'|'EUROPE_CENTRAL'|'EUROPE_MIDDLE_EAST_AND_AFRICA'|'EUROPE_NORTH'|'EUROPE_SOUTH'|'FI'|'FJ'|'FK'|'FM'|'FO'|'FR'|'FRANCE_SUB_REGION'|'GA'|'GB'|'GD'|'GE'|'GERMANY_SUB_REGION'|'GF'|'GG'|'GH'|'GI'|'GL'|'GLOBAL'|'GM'|'GN'|'GP'|'GQ'|'GR'|'GREATER_CHINA'|'GS'|'GT'|'GU'|'GW'|'GY'|'HK'|'HN'|'HR'|'HT'|'HU'|'ID'|'IE'|'IL'|'IM'|'IN'|'INDIA_SUB_REGION'|'IO'|'IQ'|'IR'|'IS'|'ISRAEL_SUB_REGION'|'IT'|'JAPAN_SUB_REGION'|'JE'|'JM'|'JO'|'JP'|'KE'|'KG'|'KH'|'KI'|'KM'|'KN'|'KOREA_SUB_REGION'|'KR'|'KW'|'KY'|'KZ'|'LA'|'LATIN_AMERICA'|'LB'|'LC'|'LI'|'LK'|'LR'|'LS'|'LT'|'LU'|'LV'|'LY'|'MA'|'MC'|'MD'|'ME'|'MEXICO_SUB_REGION'|'MF'|'MG'|'MH'|'MIDDLE_EAST_NORTH_AFRICA_AND_TURKEY'|'MK'|'ML'|'MM'|'MN'|'MO'|'MP'|'MQ'|'MR'|'MS'|'MT'|'MU'|'MV'|'MW'|'MX'|'MY'|'MZ'|'NA'|'NC'|'NE'|'NF'|'NG'|'NI'|'NL'|'NO'|'NORTHERN_LATIN_AMERICA'|'NORTH_AMERICA'|'NP'|'NR'|'NU'|'NZ'|'OM'|'PA'|'PE'|'PF'|'PG'|'PH'|'PK'|'PL'|'PM'|'PN'|'PR'|'PS'|'PT'|'PW'|'PY'|'QA'|'RE'|'RO'|'RS'|'RU'|'RW'|'SA'|'SB'|'SC'|'SD'|'SE'|'SG'|'SH'|'SI'|'SK'|'SL'|'SM'|'SN'|'SO'|'SOUTHEAST_ASIA'|'SOUTHERN_LATIN_AMERICA'|'SR'|'SS'|'ST'|'SUB_SAHARAN_AFRICA'|'SV'|'SX'|'SY'|'SZ'|'TAIWAN_SUB_REGION'|'TC'|'TD'|'TF'|'TG'|'TH'|'TJ'|'TK'|'TL'|'TM'|'TN'|'TO'|'TR'|'TT'|'TV'|'TW'|'TZ'|'UA'|'UG'|'UM'|'UNITED_KINGDOM_AND_IRELAND'|'UNITED_STATES_SUB_REGION'|'US'|'UY'|'UZ'|'VA'|'VC'|'VE'|'VG'|'VI'|'VN'|'VU'|'WF'|'XK'|'YE'|'YT'|'ZA'|'ZM'|'ZW',
 *     Stage?: 'BUILD'|'MARKET'|'ONBOARD'|'SELL',
 *     DueAt?: int|string|\DateTimeInterface,
 *     ParentItemId?: string,
 *     ContributesToItemIds?: list<string>,
 *     Keywords?: list<string>,
 *     Detail?: array,
 *     PlanItemId?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result updateConnectionPreferences(array $args = [])
 * @phpstan-method \Aws\Result updateConnectionPreferences(array{
 *     Catalog?: string,
 *     Revision?: int,
 *     AccessType?: 'ALLOW_ALL'|'ALLOW_BY_DEFAULT_DENY_SOME'|'DENY_ALL',
 *     ExcludedParticipantIdentifiers?: list<string>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateConnectionPreferencesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateConnectionPreferencesAsync(array{
 *     Catalog?: string,
 *     Revision?: int,
 *     AccessType?: 'ALLOW_ALL'|'ALLOW_BY_DEFAULT_DENY_SOME'|'DENY_ALL',
 *     ExcludedParticipantIdentifiers?: list<string>,
 *     ...,
 * } $args = [])
 */
class PartnerCentralAccountClient extends AwsClient {}
