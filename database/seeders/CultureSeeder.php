<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'You are a guest'],
            [
                'title' => 'You are a guest',
                'happened_on' => 'A village feast',
                'place' => 'Europe',
                'summary' => 'A feast has a table plan. Moving a chair can insult a grandparent.',
                'practice' => 'Sit where you are put.',
                'source' => 'Table custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'All Saints and All Souls'],
            [
                'title' => 'All Saints and All Souls',
                'happened_on' => '1 and 2 November',
                'place' => 'Catholic Europe',
                'summary' => 'Graves are visited and candles lit. Poland\'s roads to the cemetery fill on the 1st.',
                'practice' => 'Name the country. The theology is the church\'s, not this desk\'s.',
                'source' => 'Church calendar',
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
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Midsommar'],
            [
                'title' => 'Midsommar',
                'happened_on' => 'The Friday near 24 June',
                'place' => 'Sweden',
                'summary' => 'A pole, flowers, and herring. The public Friday is set each year.',
                'practice' => 'Do not import the film. The meal is potatoes and fish in many families.',
                'source' => 'Swedish custom',
            ]
        );
    }
}
