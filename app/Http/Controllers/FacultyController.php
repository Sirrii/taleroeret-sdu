<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class FacultyController
{
    private const FACULTIES = [
        'hum' => [
            'code' => 'HUM', 'name' => 'Humaniora',
            'background' => '#E9DFF4', 'ink' => '#3E244A', 'accent' => '#D1A35C',
            'intro' => 'Et stærkt studieliv på Humaniora begynder med, at de studerendes erfaringer bliver taget alvorligt. Vi vil gøre det lettere at blive hørt og være med til at forme beslutningerne.',
        ],
        'nat' => [
            'code' => 'NAT', 'name' => 'Naturvidenskab',
            'background' => '#DDEBE4', 'ink' => '#203B37', 'accent' => '#A4BE75',
            'intro' => 'På Naturvidenskab skal der være plads til både faglig fordybelse og et studieliv, der hænger sammen. Vi vil styrke studenternes mulighed for at præge beslutningerne.',
        ],
        'samf' => [
            'code' => 'SAMF', 'name' => 'Samfundsvidenskab',
            'background' => '#F5D76E', 'ink' => '#412B40', 'accent' => '#FFF7E6',
            'intro' => 'Samfundsvidenskab rummer mange perspektiver — og studerende skal også have reel indflydelse på deres eget studiemiljø. Vi vil gøre den vej mere åben og tydelig.',
        ],
        'sund' => [
            'code' => 'SUND', 'name' => 'Sundhedsvidenskab',
            'background' => '#F2DEE1', 'ink' => '#4D2C3C', 'accent' => '#D0A27A',
            'intro' => 'Et bæredygtigt studieliv på Sundhedsvidenskab kræver, at trivsel og studerendes erfaringer bliver en del af samtalen. Vi vil skabe bedre rammer for at blive hørt og finde fællesskab.',
        ],
        'tek' => [
            'code' => 'TEK', 'name' => 'Tekniske Fakultet',
            'background' => '#DFE8EC', 'ink' => '#26363D', 'accent' => '#E1A84B',
            'intro' => 'På TEK skal studerende kunne få deres idéer hele vejen fra hverdagen til beslutningsbordet. Vi vil gøre det lettere at bidrage, blive inddraget og skabe et stærkere fællesskab.',
        ],
    ];

    public function show(string $faculty): View
    {
        abort_unless(isset(self::FACULTIES[$faculty]), 404);

        return view("faculties.{$faculty}", [
            'faculty' => self::FACULTIES[$faculty],
            'allFaculties' => self::FACULTIES,
        ]);
    }
}
