<?php

namespace SaiAshirwadInformatia\Core\Enums;

enum SupportType: string
{
    use EnumHelperTrait;
    case GeneralQuery = 'general-query';
    case NotWorking = 'not-working';
    case FeatureRequest = 'feature-request';
    case BugReport = 'bug-report';
    case SalesInquiry = 'sales-inquiry';
    case Other = 'other';
}
