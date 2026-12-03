<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Twelve grapes'],
            [
                'title' => 'Twelve grapes',
                'happened_on' => 'Midnight, 31 December',
                'place' => 'Spain',
                'summary' => 'One grape on each bell. A missed grape is a joke, not a sin.',
                'practice' => 'Have the grapes peeled if children are eating.',
                'source' => 'Spanish New Year',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A parish book'],
            [
                'title' => 'A parish book',
                'happened_on' => 'Baptism, marriage, burial',
                'place' => 'European archives',
                'summary' => 'Civil and church registers are the paper trail. Access rules are the archive\'s.',
                'practice' => 'Do not scrape a living person\'s record into a demo.',
                'source' => 'Archive practice',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Christmas is not one day'],
            [
                'title' => 'Christmas is not one day',
                'happened_on' => '24, 25, or 7 January',
                'place' => 'Europe',
                'summary' => 'Many Orthodox churches keep Christmas on 7 January. Western churches keep 25 December. Some families do both.',
                'practice' => 'Ask which morning the gifts are for.',
                'source' => 'Church calendars',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Burns Night'],
            [
                'title' => 'Burns Night',
                'happened_on' => '25 January',
                'place' => 'Scotland',
                'summary' => 'The supper for Robert Burns. Haggis, a poem, and a whisky toast.',
                'practice' => 'Read the Address only if someone there can carry it. Do not mock the poem.',
                'source' => 'Scottish custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Carnival before Lent'],
            [
                'title' => 'Carnival before Lent',
                'happened_on' => 'The week the city publishes',
                'place' => 'Venice, Cologne, Cádiz',
                'summary' => 'Catholic Carnival is not one parade. Venice is masked. Cologne is a set of sessions. Cádiz is a song contest.',
                'practice' => 'Use the city\'s poster for the year.',
                'source' => 'City calendars',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Semana Santa'],
            [
                'title' => 'Semana Santa',
                'happened_on' => 'The week before Easter',
                'place' => 'Spain',
                'summary' => 'Brotherhoods carry floats. Seville, Málaga, and Valladolid do not keep the same timetable.',
                'practice' => 'Name the city. Silence is part of some streets.',
                'source' => 'Local brotherhood schedules',
            ]
        );
    }
}
