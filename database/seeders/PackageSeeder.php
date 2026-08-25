<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Package;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $paidServices = [
            'accounting_software',
            'projects_sales',
            'contracts_audit',
        ];

        $subscriptionServices = [
            'accounting_services',
            'human_resources',
            'smart',
            'start',
            'audited_balances',
            'projects_study',
        ];

        $packages = [
            ['id'=>1,'key'=>'audited_balances','name'=>['ar'=>'الميزانيات المدققة','en'=>'Audited Balances'],'description'=>['ar'=>'إعداد ميزانيات مالية معتمدة','en'=>'Preparation of certified financial statements'],'discount'=>20,'img'=>'1.svg'],
            ['id'=>2,'key'=>'accounting_services','name'=>['ar'=>'خدمات محاسبية','en'=>'Accounting Services'],'description'=>['ar'=>'خدمات محاسبية متكاملة','en'=>'Comprehensive accounting services'],'discount'=>22,'img'=>'2.svg'],
            ['id'=>3,'key'=>'projects_sales','name'=>['ar'=>'بيع المشاريع','en'=>'Projects Sales'],'description'=>['ar'=>'منصة لعرض وبيع المشاريع','en'=>'Platform for showcasing and selling ready projects'],'discount'=>25,'img'=>'3.svg'],
            ['id'=>4,'key'=>'projects_study','name'=>['ar'=>'دراسة المشاريع','en'=>'Projects Study'],'description'=>['ar'=>'دراسة جدوى مالية وفنية','en'=>'Financial and technical feasibility studies'],'discount'=>0,'img'=>'4.svg'],
            ['id'=>5,'key'=>'accounting_software','name'=>['ar'=>'برامج المحاسبة','en'=>'Accounting Software'],'description'=>['ar'=>'توفير وربط أفضل برامج المحاسبة','en'=>'Providing and integrating the best accounting software'],'discount'=>10,'img'=>'5.svg'],
            ['id'=>6,'key'=>'human_resources','name'=>['ar'=>'الموارد البشرية','en'=>'Human Resources'],'description'=>['ar'=>'إدارة شؤون الموظفين','en'=>'Managing employee affairs'],'discount'=>12,'img'=>'6.svg'],
            ['id'=>7,'key'=>'contracts_audit','name'=>['ar'=>'تدقيق محاسبي للعقود','en'=>'Accounting Audit for Contracts'],'description'=>['ar'=>'مراجعة وتدقيق العقود التجارية','en'=>'Review and audit of commercial agreements'],'discount'=>10,'img'=>'7.svg'],
            ['id'=>8,'key'=>'smart','name'=>['ar'=>'سمارت','en'=>'Smart'],'description'=>['ar'=>'خدمة محاسبية شاملة','en'=>'Comprehensive accounting service'],'discount'=>0,'img'=>'8.svg'],
            ['id'=>9,'key'=>'start','name'=>['ar'=>'إبدأ','en'=>'Start'],'description'=>['ar'=>'باقة لرواد الأعمال','en'=>'A package for entrepreneurs'],'discount'=>5,'img'=>'9.svg'],
        ];

        foreach ($packages as &$p) {
            if (in_array($p['key'], $paidServices)) {
                $p['type'] = 'paid';
            } elseif (in_array($p['key'], $subscriptionServices)) {
                $p['type'] = 'subscription';
            } else {
                $p['type'] = 'other';
            }

            Package::updateOrCreate(['id' => $p['id']], $p);
        }
    }
}
