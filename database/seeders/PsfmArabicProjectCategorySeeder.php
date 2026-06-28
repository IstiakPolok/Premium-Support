<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PsfmArabicProjectCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'hospital-cleaning-services-in-ksa' => 'تنظيف المستشفيات والمنشآت الصحية',
            'cleaning-services-in-saudi-arabia' => 'خدمات التنظيف التجاري',
            'hvac-maintenance-support-jeddah' => 'صيانة التكييف وHVAC',
            'cleaning-housekeeping-team-makkah' => 'النظافة والتدبير',
            'manpower-supply-deployment-riyadh' => 'توريد القوى العاملة',
            'electrical-maintenance-support-dammam' => 'الصيانة الكهربائية',
            'plumbing-building-maintenance-khobar' => 'السباكة وصيانة المباني',
            'civil-works-contracting-support-jeddah' => 'الأعمال المدنية والمقاولات',
        ];

        foreach ($categories as $slug => $category) {
            DB::table('projects')->where('slug', $slug)->update([
                'categories_ar' => $category,
            ]);
        }
    }
}
