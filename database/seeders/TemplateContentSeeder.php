<?php

namespace Database\Seeders;

use App\Models\ClientStory;
use App\Models\Faq;
use App\Models\JournalPost;
use App\Models\PartnerLogo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class TemplateContentSeeder extends Seeder
{
    public function run(): void
    {
        $data = json_decode(file_get_contents(__DIR__.'/template.json'), true, flags: JSON_THROW_ON_ERROR);
        foreach (['partners' => PartnerLogo::class, 'stories' => ClientStory::class, 'posts' => JournalPost::class, 'faqs' => Faq::class] as $group => $model) {
            foreach ($data[$group] as $index => $fields) {
                $key = $group.'-'.($index + 1);
                if ($model::where('template_key', $key)->exists()) {
                    continue;
                }
                foreach (['portrait', 'avatar', 'cover'] as $field) {
                    if (isset($fields[$field])) {
                        $file = $fields[$field];
                        $fields[$field] = 'template/'.$file;
                        Storage::disk('public')->put($fields[$field], file_get_contents(public_path('assets/images/'.$file)));
                    }
                }
                $record = new $model($fields);
                $record->template_key = $key;
                $record->sort_order = $index + 1;
                $record->is_active = true;
                $record->save();
            }
        }
    }
}
