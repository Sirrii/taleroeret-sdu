<?php

namespace App\\Http\\Controllers;

use Illuminate\\View\\View;

class FacultyController extends Controller
{
    /**
     * Faculty content lives here so each page can have its own colour palette,
     * introduction and future faculty-specific information.
     */
    private const FACULTIES = [
        'hum' => [
            'code' => 'HUM',
            'name' => 'Humaniora',
            'short_name' => 'Humaniora',
            'background' => '#E9DFF4',
            'ink' => '#3E244A',
            'accent' => '#D1A35C',
            'intro' => 'Et stærkt studieliv på Humaniora begynder med, at de studerendes erfaringer bliver taget alvorligt. Vi vil gøre det lettere at blive hørt og være med til at forme beslutningerne.',
            'stamp' => 'ORD<br>DER<br>RYKKER',
        ],
        'nat' => [
            'code' => 'NAT',
            'name' => 'Naturvidenskab',
            'short_name' => 'Naturvidenskab',
            'background' => '#DDEBE4',
            'ink' => '#203B37',
            'accent' => '#A4BE75',
            'intro' => 'På Naturvidenskab skal der være plads til både faglig fordybelse og et studieliv, der hænger sammen. Vi vil styrke studenternes mulighed for at præge de beslutninger, der påvirker hverdagen.',
            'stamp' => 'PLADS<br>TIL NYE<br>PERSPEKTIVER',
        ],
        'samf' => [
            'code' => 'SAMF',
            'name' => 'Samfundsvidenskab',
            'short_name' => 'Samfundsvidenskab',
            'background' => '#F5D76E',
            'ink' => '#412B40',
            'accent' => '#FFF7E6',
            'intro' => 'Samfundsvidenskab rummer mange perspektiver på samfundet — og de studerende skal også have reel indflydelse på deres eget studiemiljø. Vi vil gøre den vej mere åben og tydelig.',
            'stamp' => 'FLERE<br>STEMMER<br>I SPIL',
        ],
        'sund' => [
            'code' => 'SUND',
            'name' => 'Sundhedsvidenskab',
            'short_name' => 'Sundhedsvidenskab',
            'background' => '#F2DEE1',
            'ink' => '#4D2C3C',
            'accent' => '#D0A27A',
            'intro' => 'Et bæredygtigt studieliv på Sundhedsvidenskab kræver, at trivsel og studerendes erfaringer bliver en del af samtalen. Vi vil skabe bedre rammer for at blive hørt og finde fællesskab.',
            'stamp' => 'TRIVSEL<br>HØRER TIL<br>HER',
        ],
        'tek' => [
            'code' => 'TEK',
            'name' => 'Tekniske Fakultet',
            'short_name' => 'TEK',
            'background' => '#DFE8EC',
            'ink' => '#26363D',
            'accent' => '#E1A84B',
            'intro' => 'På TEK skal studerende kunne få deres idéer hele vejen fra hverdagen til beslutningsbordet. Vi vil gøre det lettere at bidrage, blive inddraget og skabe et stærkere fællesskab.',
            'stamp' => 'IDÉER<br>BLIVER TIL<br>HANDLING',
        ],
    ];

    public function show(string $faculty): View
    {
        abort_unless(array_key_exists($faculty, self::FACULTIES), 404);

        return view('faculty', [
            'faculty' => self::FACULTIES[$faculty],
            'faculties' => self::FACULTIES,
        ]);
    }
}
