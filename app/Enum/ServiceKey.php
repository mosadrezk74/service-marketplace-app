<?php

namespace App\Enum;

enum ServiceKey: string
{
    case AUDITED_BALANCES = 'audited_balances';
    case ACCOUNTING_SERVICES = 'accounting_services';
    case PROJECTS_SALES = 'projects_sales';
    case PROJECTS_STUDY = 'projects_study';
    case ACCOUNTING_SOFTWARE = 'accounting_software';
    case HUMAN_RESOURCES = 'human_resources';
    case CONTRACTS_AUDIT = 'contracts_audit';
    case SMART = 'smart';
    case START = 'start';

    public function label(): string
    {
        return match($this) {
            self::AUDITED_BALANCES => 'الميزانيات المدققة',
            self::ACCOUNTING_SERVICES => 'خدمات محاسبية',
            self::PROJECTS_SALES => 'بيع المشاريع',
            self::PROJECTS_STUDY => 'دراسة المشاريع',
            self::ACCOUNTING_SOFTWARE => 'برامج المحاسبة',
            self::HUMAN_RESOURCES => 'الموارد البشرية',
            self::CONTRACTS_AUDIT => 'تدقيق العقود',
            self::SMART => 'سمارت',
            self::START => 'ابدأ',
        };
    }
}
