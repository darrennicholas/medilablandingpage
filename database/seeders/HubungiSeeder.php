<?php

namespace Database\Seeders;

use App\Http\Controllers\Admin\HubungiCmsController;
use App\Models\HubungiContactSection;
use App\Models\HubungiHeroSection;
use App\Models\HubungiQuestionSection;
use Illuminate\Database\Seeder;

class HubungiSeeder extends Seeder
{
    public function run(): void
    {
        $heroDefaults = HubungiCmsController::HERO_DEFAULTS;
        if (! HubungiHeroSection::query()->exists()) {
            HubungiHeroSection::query()->create($heroDefaults + [
                'status' => 'publish',
                'published_at' => now(),
            ]);
        } else {
            foreach (HubungiHeroSection::query()->get() as $hero) {
                foreach ($heroDefaults as $field => $default) {
                    if (trim((string) $hero->{$field}) === '') {
                        $hero->{$field} = $default;
                    }
                }
                if ($hero->isDirty()) {
                    $hero->save();
                }
            }
        }

        if (! HubungiContactSection::query()->exists()) {
            HubungiContactSection::query()->create(HubungiCmsController::contactDefaults() + [
                'status' => 'publish',
                'published_at' => now(),
            ]);
        }

        if (! HubungiQuestionSection::query()->exists()) {
            HubungiQuestionSection::query()->create(HubungiCmsController::QUESTION_DEFAULTS + [
                'status' => 'publish',
                'published_at' => now(),
            ]);
        }
    }
}
