<?php

namespace Database\Seeders;

use App\Models\Frontend;
use App\Models\Page;
use Illuminate\Database\Seeder;

class HomePageSeeder extends Seeder
{
    public function run(): void
    {
        $sections = [
            'home_hero', 'home_help_choice', 'home_conditions', 'home_need_help',
            'home_consultations', 'home_appointment', 'home_recovery_programs',
            'home_how_it_works', 'home_why_choose', 'home_recovery_cta',
        ];

        $page = Page::firstOrCreate(['slug' => '/'], ['name' => 'Home']);
        $selectedSections = json_decode($page->secs ?: '[]', true);
        if (!array_intersect($sections, $selectedSections) || array_diff($sections, $selectedSections)) {
            $page->secs = json_encode($sections);
            $page->save();
        }

        $this->content('home_hero', [
            'title' => "Takhlas | Addiction Recovery\n& Mental Health Platform",
            'sub_title' => 'Your Recovery Starts Today',
            'description' => 'Whatever challenge you are facing, Takhlas helps you find the right specialist, treatment program, and support system to begin your journey toward recovery and a healthier life.',
            'search_placeholder' => 'Search Addiction, Anxiety, Depression',
            'button_text' => 'Search', 'search_url' => '/', 'popular_label' => 'Popular Searches:',
        ]);
        $this->elements('home_hero', [
            ['title' => 'Anxiety', 'url' => '#conditions'], ['title' => 'Depression', 'url' => '#conditions'],
            ['title' => 'Cannabis Addiction', 'url' => '#conditions'], ['title' => 'OCD', 'url' => '#conditions'],
            ['title' => 'Trauma', 'url' => '#conditions'], ['title' => 'Relationship', 'url' => '#conditions'],
        ]);

        $this->content('home_help_choice', ['label' => 'Services', 'title' => "What Would You Like\nHelp With?", 'button_text' => 'Explore']);
        $this->elements('home_help_choice', [
            ['icon' => 'fa-solid fa-pills', 'tone' => 'purple', 'title' => 'Addiction Treatment', 'description' => '20+ Types of Addiction Specialized', 'url' => '/'],
            ['icon' => 'fa-regular fa-lightbulb', 'tone' => 'blue', 'title' => 'Mental Health', 'description' => '20+ Types of Addiction Specialized', 'url' => '/'],
            ['icon' => 'fa-solid fa-user-doctor', 'tone' => 'yellow', 'title' => 'Consultation', 'description' => '20+ Types of Addiction Specialized', 'url' => '/any-request'],
            ['icon' => 'fa-regular fa-file-lines', 'tone' => 'green', 'title' => 'Recovery Program', 'description' => '20+ Types of Addiction Specialized', 'url' => '/'],
            ['icon' => 'fa-solid fa-person-falling-burst', 'tone' => 'red', 'title' => 'Sleep Disorder', 'description' => '20+ Types of Addiction Specialized', 'url' => '/'],
        ]);

        $this->content('home_conditions', ['title' => 'Popular Condition', 'button_text' => 'See All', 'button_url' => '#conditions']);
        $this->elements('home_conditions', array_map(fn ($title) => ['title' => $title, 'url' => '#conditions'], [
            'Anxiety', 'Depression', 'Addiction', 'OCD', 'Trauma', 'Relationship Issues',
        ]));

        $this->content('home_need_help', ['title' => 'I need help with', 'button_text' => 'See All', 'button_url' => '#']);
        $helpTopics = ['Addiction', 'Mental Health', 'Substance', 'Digital Addiction', 'Behavioral Addiction', 'Emotional Addiction', 'Anxiety Disorders', 'Mood Disorders', 'Obsessive Compulsive', 'Trauma Disorders', 'Personality Disorder', 'Thought Disorders', 'Relationships', 'Children', 'Sleep Disorders', 'Eating Disorders', 'Women Health Care', 'Self Management'];
        $this->elements('home_need_help', array_map(fn ($title) => [
            'icon' => 'fa-solid fa-file-medical', 'title' => $title,
            'items' => "Signs\nCauses\nRecovery\nPrograms", 'url' => '#',
        ], $helpTopics));

        $this->content('home_consultations', ['title' => "Professional\nConsultation", 'button_text' => 'Book Now']);
        $this->elements('home_consultations', [
            ['icon' => 'fa-solid fa-people-roof', 'title' => 'Family', 'description' => 'Healing family dynamics through structured group support sessions.', 'url' => '/any-request'],
            ['icon' => 'fa-regular fa-heart', 'title' => 'Marriage', 'description' => 'Resolve conflicts and rebuild trust in your marital journey.', 'url' => '/any-request'],
            ['icon' => 'fa-solid fa-briefcase', 'title' => 'Career', 'description' => 'Managing professional burnout and career stress effectively.', 'url' => '/any-request'],
            ['icon' => 'fa-solid fa-gavel', 'title' => 'Legal', 'description' => 'Recovery-focused legal guidance and documentation support.', 'url' => '/any-request'],
            ['icon' => 'fa-regular fa-id-badge', 'title' => 'Rehabilitation', 'description' => 'Post-recovery rehabilitation and social reintegration plans.', 'url' => '/any-request'],
        ]);

        $this->content('home_appointment', ['label' => 'Appointment', 'title' => "I Need a\nConsultation", 'image_alt' => 'Consultation appointment', 'button_text' => 'Get Appointment', 'button_url' => '/any-request']);
        $this->elements('home_appointment', array_map(fn ($title) => ['title' => $title], [
            'Family Consultation', 'Marriage Consultation', 'Parenting Consultation',
            'Career & Professional Consultation', 'Addiction-Related Legal Consultation', 'Rehabilitation Consultation',
        ]));

        $this->content('home_recovery_programs', ['title' => 'Recovery Programs']);
        $this->elements('home_recovery_programs', [
            ['number' => '30D', 'title' => '30 Days', 'description' => 'Detox & Intensive Care'],
            ['number' => '90D', 'title' => '90 Days', 'description' => 'Stability & Relapse Building'],
            ['number' => '1Y', 'title' => 'One Year', 'description' => 'Life-Long Integration'],
            ['number' => 'RP', 'title' => 'Relapse Prevention', 'description' => 'Coping & Relapse Skills'],
            ['number' => 'LTS', 'title' => 'Long-term Support', 'description' => 'Community & Home Connection'],
        ]);

        $this->content('home_how_it_works', ['title' => 'How Takhlas Works', 'sub_title' => 'Our streamlined process ensures you get the support you need, when you need it.']);
        $this->elements('home_how_it_works', [
            ['icon' => 'fa-regular fa-circle-check', 'title' => 'Select Challenge', 'description' => 'Choose the addiction, mental challenge, consultation, or help category you need.'],
            ['icon' => 'fa-solid fa-user-doctor', 'title' => 'Get Matched', 'description' => 'Our platform connects you with the most suitable specialists and treatment programs.'],
            ['icon' => 'fa-regular fa-calendar', 'title' => 'Book Your Session', 'description' => 'Schedule your consultation, therapy program, or recovery program.'],
            ['icon' => 'fa-regular fa-circle-play', 'title' => 'Begin Recovery', 'description' => 'Start with qualified professionals through secure and confidential treatment.'],
            ['icon' => 'fa-solid fa-person-shelter', 'title' => 'Long-Term Recovery', 'description' => 'Receive ongoing support, monitoring, and relapse prevention guidance.'],
        ]);

        $this->content('home_why_choose', ['title' => "Why Choose\nTakhlas?", 'image_alt' => 'Takhlas healthcare specialist']);
        $this->elements('home_why_choose', array_map(fn ($title) => ['title' => $title], [
            'Qualified Addiction & Mental Health Specialists', 'Complete Privacy & Confidentiality',
            'Online and In-Person Sessions', 'Comprehensive Treatment & Rehabilitation Programs',
            'Long-Term Follow-Up & Relapse Prevention', 'Family & Community Support Services',
            'Personalized Recovery Plans',
        ]));

        $this->content('home_recovery_cta', [
            'title' => 'Start Your Recovery Today',
            'description' => 'Recovery begins with one decision. Choose the challenge you are facing and connect with the right specialist and treatment program today.',
            'button_text' => 'Start Now', 'button_url' => '/any-request',
        ]);

        $this->seedArabicTranslations();
    }

    private function seedArabicTranslations(): void
    {
        $contentTranslations = [
            'home_hero' => [
                'title_ar' => "تخلّص | منصة التعافي من الإدمان\nوالصحة النفسية",
                'sub_title_ar' => 'رحلة تعافيك تبدأ اليوم',
                'description_ar' => 'مهما كان التحدي الذي تواجهه، تساعدك تخلّص في العثور على المختص المناسب وبرنامج العلاج ونظام الدعم لبدء رحلتك نحو التعافي وحياة أكثر صحة.',
                'search_placeholder_ar' => 'ابحث عن الإدمان، القلق، الاكتئاب',
                'button_text_ar' => 'بحث', 'popular_label_ar' => 'عمليات البحث الشائعة:',
            ],
            'home_help_choice' => ['label_ar' => 'الخدمات', 'title_ar' => "بماذا ترغب\nأن نساعدك؟", 'button_text_ar' => 'استكشف'],
            'home_conditions' => ['title_ar' => 'الحالات الأكثر شيوعاً', 'button_text_ar' => 'عرض الكل'],
            'home_need_help' => ['title_ar' => 'أحتاج إلى المساعدة في', 'button_text_ar' => 'عرض الكل'],
            'home_consultations' => ['title_ar' => "استشارات\nمتخصصة", 'button_text_ar' => 'احجز الآن'],
            'home_appointment' => ['label_ar' => 'موعد', 'title_ar' => "أحتاج إلى\nاستشارة", 'image_alt_ar' => 'موعد استشارة', 'button_text_ar' => 'احجز موعداً'],
            'home_recovery_programs' => ['title_ar' => 'برامج التعافي'],
            'home_how_it_works' => ['title_ar' => 'كيف تعمل منصة تخلّص؟', 'sub_title_ar' => 'خطوات واضحة تساعدك في الحصول على الدعم المناسب في الوقت المناسب.'],
            'home_why_choose' => ['title_ar' => "لماذا تختار\nتخلّص؟", 'image_alt_ar' => 'مختصو الرعاية الصحية في تخلّص'],
            'home_recovery_cta' => ['title_ar' => 'ابدأ رحلة تعافيك اليوم', 'description_ar' => 'يبدأ التعافي بقرار واحد. اختر التحدي الذي تواجهه وتواصل اليوم مع المختص وبرنامج العلاج المناسبين.', 'button_text_ar' => 'ابدأ الآن'],
        ];

        foreach ($contentTranslations as $key => $translations) {
            $this->mergeTranslation($key . '.content', $translations);
        }

        $elementTranslations = [
            'home_hero' => ['Anxiety' => 'القلق', 'Depression' => 'الاكتئاب', 'Cannabis Addiction' => 'إدمان القنب', 'OCD' => 'الوسواس القهري', 'Trauma' => 'الصدمات النفسية', 'Relationship' => 'العلاقات'],
            'home_help_choice' => ['Addiction Treatment' => 'علاج الإدمان', 'Mental Health' => 'الصحة النفسية', 'Consultation' => 'الاستشارات', 'Recovery Program' => 'برامج التعافي', 'Sleep Disorder' => 'اضطرابات النوم'],
            'home_conditions' => ['Anxiety' => 'القلق', 'Depression' => 'الاكتئاب', 'Addiction' => 'الإدمان', 'OCD' => 'الوسواس القهري', 'Trauma' => 'الصدمات النفسية', 'Relationship Issues' => 'مشكلات العلاقات'],
            'home_need_help' => [
                'Addiction' => 'الإدمان', 'Mental Health' => 'الصحة النفسية', 'Substance' => 'تعاطي المواد', 'Digital Addiction' => 'الإدمان الرقمي',
                'Behavioral Addiction' => 'الإدمان السلوكي', 'Emotional Addiction' => 'الإدمان العاطفي', 'Anxiety Disorders' => 'اضطرابات القلق',
                'Mood Disorders' => 'اضطرابات المزاج', 'Obsessive Compulsive' => 'الوسواس القهري', 'Trauma Disorders' => 'اضطرابات الصدمة',
                'Personality Disorder' => 'اضطرابات الشخصية', 'Thought Disorders' => 'اضطرابات التفكير', 'Relationships' => 'العلاقات',
                'Children' => 'الأطفال', 'Sleep Disorders' => 'اضطرابات النوم', 'Eating Disorders' => 'اضطرابات الأكل',
                'Women Health Care' => 'صحة المرأة', 'Self Management' => 'إدارة الذات',
            ],
            'home_consultations' => ['Family' => 'الأسرة', 'Marriage' => 'الزواج', 'Career' => 'المسار المهني', 'Legal' => 'القانونية', 'Rehabilitation' => 'إعادة التأهيل'],
            'home_appointment' => ['Family Consultation' => 'استشارة أسرية', 'Marriage Consultation' => 'استشارة زوجية', 'Parenting Consultation' => 'استشارة تربوية', 'Career & Professional Consultation' => 'استشارة مهنية', 'Addiction-Related Legal Consultation' => 'استشارة قانونية متعلقة بالإدمان', 'Rehabilitation Consultation' => 'استشارة إعادة التأهيل'],
            'home_recovery_programs' => ['30 Days' => '30 يوماً', '90 Days' => '90 يوماً', 'One Year' => 'سنة واحدة', 'Relapse Prevention' => 'الوقاية من الانتكاس', 'Long-term Support' => 'الدعم طويل الأمد'],
            'home_how_it_works' => ['Select Challenge' => 'حدد التحدي', 'Get Matched' => 'اعثر على المختص', 'Book Your Session' => 'احجز جلستك', 'Begin Recovery' => 'ابدأ التعافي', 'Long-Term Recovery' => 'تعافٍ طويل الأمد'],
            'home_why_choose' => [
                'Qualified Addiction & Mental Health Specialists' => 'مختصون مؤهلون في الإدمان والصحة النفسية',
                'Complete Privacy & Confidentiality' => 'خصوصية وسرية تامة', 'Online and In-Person Sessions' => 'جلسات حضورية وعن بُعد',
                'Comprehensive Treatment & Rehabilitation Programs' => 'برامج علاج وإعادة تأهيل شاملة',
                'Long-Term Follow-Up & Relapse Prevention' => 'متابعة طويلة الأمد والوقاية من الانتكاس',
                'Family & Community Support Services' => 'خدمات دعم الأسرة والمجتمع', 'Personalized Recovery Plans' => 'خطط تعافٍ مخصصة',
            ],
        ];

        foreach ($elementTranslations as $key => $titles) {
            $records = Frontend::where('data_keys', $key . '.element')->get();
            foreach ($records as $record) {
                $values = (array) $record->data_values;
                $englishTitle = $values['title'] ?? null;
                if (!isset($titles[$englishTitle])) {
                    continue;
                }
                $values['title_ar'] = $titles[$englishTitle];
                if (isset($values['description'])) {
                    $values['description_ar'] = 'دعم متخصص وسري يساعدك في الوصول إلى التعافي وتحسين جودة حياتك.';
                }
                if (isset($values['items'])) {
                    $values['items_ar'] = "العلامات\nالأسباب\nالتعافي\nالبرامج";
                }
                $record->data_values = $values;
                $record->save();
            }
        }
    }

    private function mergeTranslation(string $dataKey, array $translations): void
    {
        $record = Frontend::where('data_keys', $dataKey)->first();
        if (!$record) {
            return;
        }
        $record->data_values = array_merge((array) $record->data_values, $translations);
        $record->save();
    }

    private function content(string $key, array $values): void
    {
        Frontend::firstOrCreate(['data_keys' => $key . '.content'], ['data_values' => $values]);
    }

    private function elements(string $key, array $items): void
    {
        $existingTitles = Frontend::where('data_keys', $key . '.element')->get()
            ->pluck('data_values')->map(fn ($value) => $value->title ?? null)->filter();
        foreach ($items as $values) {
            if (!$existingTitles->contains($values['title'] ?? null)) {
                Frontend::create(['data_keys' => $key . '.element', 'data_values' => $values]);
            }
        }
    }
}
