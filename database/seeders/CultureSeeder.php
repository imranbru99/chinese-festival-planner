<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Dragon Boat Festival'],
            [
                'title' => 'Dragon Boat Festival',
                'happened_on' => '19 June 2026',
                'place' => 'China',
                'summary' => 'The 5th day of the 5th lunar month. Zongzi are eaten. The poet Qu Yuan is the story most Han communities tell.',
                'practice' => 'Races are club events. A family that does not row still wraps rice.',
                'source' => 'Hong Kong Observatory lunar tables and Beijing\'s 2026 public-holiday notice',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Qixi'],
            [
                'title' => 'Qixi',
                'happened_on' => '19 August 2026',
                'place' => 'China',
                'summary' => 'The 7th day of the 7th month, the cowherd and the weaver girl.',
                'practice' => 'Treat it as a lovers\' story some families mark and many ignore. Do not rename it Valentine\'s Day.',
                'source' => 'Hong Kong Observatory lunar tables and Beijing\'s 2026 public-holiday notice',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Mid-Autumn'],
            [
                'title' => 'Mid-Autumn',
                'happened_on' => '25 September 2026',
                'place' => 'China',
                'summary' => 'The 15th of the eighth month. Mooncakes are shared. Chang\'e is the story told to children.',
                'practice' => 'Cut the cake at the table and name who is absent. The full moon is the point, not the brand of cake.',
                'source' => 'Hong Kong Observatory lunar tables and Beijing\'s 2026 public-holiday notice',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Double Ninth'],
            [
                'title' => 'Double Ninth',
                'happened_on' => '18 October 2026',
                'place' => 'China',
                'summary' => 'The 9th day of the 9th month, a day for climbing and for elders.',
                'practice' => 'Visit an older relative. Chrysanthemum wine is customary in some houses and absent in others.',
                'source' => 'Hong Kong Observatory lunar tables and Beijing\'s 2026 public-holiday notice',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Winter Solstice'],
            [
                'title' => 'Winter Solstice',
                'happened_on' => '22 December 2026',
                'place' => 'China',
                'summary' => 'Dongzhi. Northern tables lean to dumplings. Southern tables lean to tangyuan.',
                'practice' => 'Ask the family which side of that map they come from before you print a menu.',
                'source' => 'Hong Kong Observatory lunar tables and Beijing\'s 2026 public-holiday notice',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Spring Festival'],
            [
                'title' => 'Spring Festival',
                'happened_on' => '17 February 2026',
                'place' => 'China',
                'summary' => 'The first day of the lunar year, a Tuesday, opening the Year of the Horse. Beijing\'s holiday runs 15–23 February.',
                'practice' => 'Reunion dinner on New Year\'s Eve, the 16th. Couplets go up before the meal. Red envelopes are for children, not a bill you present to a guest.',
                'source' => 'Hong Kong Observatory lunar tables and Beijing\'s 2026 public-holiday notice',
            ]
        );
    }
}
