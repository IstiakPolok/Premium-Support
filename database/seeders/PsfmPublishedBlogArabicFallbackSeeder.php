<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PsfmPublishedBlogArabicFallbackSeeder extends Seeder
{
    public function run(): void
    {
        if (!Schema::hasTable('blogs')) {
            return;
        }

        Blog::where('status', 1)
            ->orderBy('id')
            ->chunkById(100, function ($blogs): void {
                foreach ($blogs as $blog) {
                    $payload = $this->arabicPayloadFor($blog);
                    $updates = [];

                    foreach ($payload as $column => $value) {
                        if (Schema::hasColumn('blogs', $column) && blank($blog->{$column})) {
                            $updates[$column] = $value;
                        }
                    }

                    if ($updates !== []) {
                        $blog->forceFill($updates)->save();
                    }
                }
            });
    }

    private function arabicPayloadFor(Blog $blog): array
    {
        $englishTitle = trim((string) $blog->title);
        $topic = $this->topicLabel($englishTitle, (string) $blog->slug);
        $service = $this->serviceLabel($englishTitle, (string) $blog->slug);
        $city = $this->cityLabel($englishTitle, (string) $blog->slug);
        $facility = $this->facilityLabel($englishTitle, (string) $blog->slug);

        $title = $this->titleFor($topic, $service, $city, $facility);
        $summary = $this->summaryFor($service, $city, $facility);
        $description = $this->body($title, $service, $city, $facility);

        return [
            'title_ar' => $title,
            'sort_description_ar' => $summary,
            'description_ar' => $description,
            'meta_title_ar' => Str::limit($title . ' | PSFM', 68, ''),
            'meta_description_ar' => Str::limit($summary, 158, ''),
            'meta_keywords_ar' => implode(', ', array_filter([
                $service . ' في السعودية',
                $city ? $service . ' في ' . $city : null,
                'إدارة مرافق السعودية',
                'توريد قوى عاملة السعودية',
                'PSFM',
            ])),
            'image_alt_ar' => $service . ($city ? ' في ' . $city : ' في السعودية') . ' من PSFM',
            'h1_ar' => $title,
        ];
    }

    private function titleFor(string $topic, string $service, ?string $city, string $facility): string
    {
        if ($topic !== '') {
            return $topic;
        }

        if ($city) {
            return "{$service} في {$city} للمنشآت {$facility}";
        }

        return "{$service} في السعودية للمنشآت {$facility}";
    }

    private function summaryFor(string $service, ?string $city, string $facility): string
    {
        $location = $city ?: 'المملكة العربية السعودية';

        return "دليل عملي من PSFM حول {$service} في {$location} للمنشآت {$facility}، مع تركيز على وضوح النطاق، جودة الإشراف، السلامة، واستمرارية التشغيل.";
    }

    private function body(string $title, string $service, ?string $city, string $facility): string
    {
        $location = $city ?: 'المملكة العربية السعودية';

        return <<<HTML
<h2>{$title}</h2>
<p>تقدم هذه المقالة إرشادات عملية للشركات التي تراجع احتياجات {$service} في {$location}. يركز المحتوى على كيفية تحديد نطاق العمل، تجهيز المعلومات المطلوبة، ومراجعة جودة التنفيذ قبل طلب عرض السعر.</p>
<h2>ما الذي يجب مراجعته قبل طلب الخدمة؟</h2>
<ul>
<li>تحديد نوع الموقع، المدينة، ساعات التشغيل، وحجم نطاق العمل.</li>
<li>توضيح عدد العمالة أو الفنيين المطلوبين ومستوى الإشراف المتوقع.</li>
<li>مراجعة متطلبات السلامة، الوصول للموقع، المواد، المعدات، وجدول التنفيذ.</li>
<li>الاتفاق على آلية التقارير، المتابعة، ومعالجة الملاحظات التشغيلية.</li>
</ul>
<h2>لماذا تهتم المنشآت السعودية بهذا الموضوع؟</h2>
<p>المنشآت {$facility} في السعودية تحتاج إلى خدمات منظمة تساعد على تقليل التعطيل، تحسين جاهزية الموقع، ورفع مستوى الثقة لدى العملاء والموظفين. التخطيط المبكر يجعل المقارنة بين العروض أكثر دقة ويقلل مخاطر سوء الفهم أثناء التنفيذ.</p>
<h2>كيف يمكن أن تدعم PSFM هذا الاحتياج؟</h2>
<p>تساعد PSFM العملاء على مراجعة متطلبات إدارة المرافق، توريد القوى العاملة، التنظيف، الصيانة، HVAC، MEP، والأعمال المدنية حسب المدينة ونوع الموقع وحجم الخدمة. يمكن مشاركة تفاصيل الاحتياج مع الفريق للحصول على مراجعة نطاق مناسبة قبل إعداد عرض السعر.</p>
HTML;
    }

    private function topicLabel(string $title, string $slug): string
    {
        $text = Str::lower($title . ' ' . $slug);

        $topics = [
            'industrial facility management' => 'إدارة المرافق الصناعية في السعودية: السلامة والاعتمادية',
            'building maintenance company' => 'خدمات صيانة المباني في السعودية: أهم الخدمات المطلوبة',
            'civil works contractor' => 'مقاول أعمال مدنية في السعودية: ما الذي يجب أن يعرفه ملاك المشاريع',
            'plumbing services' => 'خدمات السباكة في السعودية: المشكلات الشائعة والحلول الوقائية',
            'electrical maintenance' => 'خدمات الصيانة الكهربائية في السعودية للمباني التجارية',
            'ac maintenance' => 'صيانة التكييف في جدة: لماذا تهم الصيانة الوقائية',
            'hvac maintenance' => 'صيانة HVAC في السعودية: دليل للمنشآت التجارية',
            'commercial cleaning' => 'خدمات التنظيف التجاري في السعودية للمكاتب والمنشآت',
            'manpower supply' => 'توريد القوى العاملة في السعودية: كيف تختار الشريك المناسب',
            'facility management company' => 'شركة إدارة مرافق في السعودية: ما الذي تبحث عنه الشركات',
            'housekeeping' => 'خدمات الهاوس كيبنج في السعودية للفنادق والمنشآت التجارية',
            'preventive maintenance' => 'كيف تقلل الصيانة الوقائية تكاليف تشغيل المنشآت',
            'outsourcing cleaning' => 'فوائد الاستعانة بخدمات التنظيف الخارجية للمنشآت في السعودية',
            'recruitment' => 'دعم التوظيف والقوى العاملة لمشاريع المرافق في السعودية',
            'warehouse' => 'دعم المستودعات واللوجستيات في السعودية',
            'retail' => 'دعم مرافق التجزئة والمراكز التجارية في السعودية',
            'hotel' => 'دعم الفنادق والضيافة في السعودية',
        ];

        foreach ($topics as $needle => $arabic) {
            if (Str::contains($text, $needle)) {
                return $arabic;
            }
        }

        return '';
    }

    private function serviceLabel(string $title, string $slug): string
    {
        $text = Str::lower($title . ' ' . $slug);

        $services = [
            'manpower' => 'توريد القوى العاملة',
            'recruitment' => 'دعم التوظيف والقوى العاملة',
            'cleaning' => 'خدمات التنظيف',
            'housekeeping' => 'خدمات الهاوس كيبنج',
            'hvac' => 'صيانة HVAC والتكييف',
            'ac-maintenance' => 'صيانة التكييف',
            'electrical' => 'الصيانة الكهربائية',
            'plumbing' => 'خدمات السباكة',
            'civil' => 'الأعمال المدنية',
            'construction' => 'دعم المشاريع والإنشاءات',
            'maintenance' => 'صيانة المباني',
            'mep' => 'خدمات MEP والصيانة الفنية',
            'facility' => 'إدارة المرافق',
            'warehouse' => 'دعم المستودعات واللوجستيات',
            'event' => 'دعم الفعاليات والقوى العاملة',
            'uniform' => 'توريد الزي وملابس العمل',
            'workwear' => 'توريد الزي وملابس العمل',
            'carpet' => 'تنظيف السجاد والمفروشات',
            'painting' => 'خدمات الدهانات والصيانة',
            'welding' => 'خدمات اللحام والدعم الفني',
        ];

        foreach ($services as $needle => $arabic) {
            if (Str::contains($text, $needle)) {
                return $arabic;
            }
        }

        return 'إدارة المرافق والدعم التشغيلي';
    }

    private function cityLabel(string $title, string $slug): ?string
    {
        $text = Str::lower($title . ' ' . $slug);

        $cities = [
            'jeddah' => 'جدة',
            'riyadh' => 'الرياض',
            'makkah' => 'مكة',
            'madinah' => 'المدينة',
            'dammam' => 'الدمام',
            'khobar' => 'الخبر',
            'jubail' => 'الجبيل',
            'yanbu' => 'ينبع',
            'tabuk' => 'تبوك',
            'neom' => 'منطقة نيوم',
        ];

        foreach ($cities as $needle => $arabic) {
            if (Str::contains($text, $needle)) {
                return $arabic;
            }
        }

        return null;
    }

    private function facilityLabel(string $title, string $slug): string
    {
        $text = Str::lower($title . ' ' . $slug);

        if (Str::contains($text, ['industrial', 'factory', 'plant', 'warehouse', 'logistics'])) {
            return 'الصناعية واللوجستية';
        }

        if (Str::contains($text, ['hotel', 'hospitality', 'compound', 'residential'])) {
            return 'الفندقية والسكنية';
        }

        if (Str::contains($text, ['retail', 'mall', 'showroom', 'store'])) {
            return 'التجارية والتجزئة';
        }

        if (Str::contains($text, ['project', 'construction', 'site'])) {
            return 'والمشاريع';
        }

        return 'التجارية والتشغيلية';
    }
}
