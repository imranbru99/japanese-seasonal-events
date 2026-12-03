<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Onsen towns'],
            [
                'title' => 'Onsen towns',
                'happened_on' => 'A soak',
                'place' => 'Kusatsu, Beppu, Dogo, Hakone',
                'summary' => 'Hot-spring towns with public baths. You wash before you enter. The towel stays out of the water.',
                'practice' => 'Tattoos are refused at many baths. Read the door.',
                'source' => 'Bathhouse custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Calligraphy'],
            [
                'title' => 'Calligraphy',
                'happened_on' => 'Shodo',
                'place' => 'Japan and the Chinese brush tradition',
                'summary' => 'Brush, ink, paper. Copy a model sheet. The character must be one you can read.',
                'practice' => 'Practice the stroke order. Do not sell a guest\'s name you cannot pronounce.',
                'source' => 'Brush practice',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Shamisen and koto'],
            [
                'title' => 'Shamisen and koto',
                'happened_on' => 'A listening note',
                'place' => 'Japan',
                'summary' => 'Name the genre: jiuta, nagauta, or minyo. They are not one playlist.',
                'practice' => 'Write the piece and the player. Do not host a ripped album.',
                'source' => 'Instrument families',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Before a meal'],
            [
                'title' => 'Before a meal',
                'happened_on' => 'いただきます',
                'place' => 'Japan',
                'summary' => 'Itadakimasu is said before eating. Gochisousama is said after.',
                'practice' => 'Teach both, or neither.',
                'source' => 'Everyday Japanese',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Shoes off'],
            [
                'title' => 'Shoes off',
                'happened_on' => 'The genkan',
                'place' => 'Japan',
                'summary' => 'Shoes stop at the step. Slippers for the hall, and a different pair for the toilet in many homes.',
                'practice' => 'Follow the host. Do not wander in outdoor shoes.',
                'source' => 'House custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Osechi'],
            [
                'title' => 'Osechi',
                'happened_on' => 'New Year',
                'place' => 'Japan',
                'summary' => 'Stacked boxes of dishes, each with a wish attached to the ingredient.',
                'practice' => 'Buy the explanation card with the box. Do not invent the wish.',
                'source' => 'New Year food',
            ]
        );
    }
}
