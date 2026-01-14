<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/cursos', function () {

    $cursos = [
        [
            'nombre' => 'Programación I',
            'duracion' => '1 mes',
            'aula' => 'LAB-1',
            'docente' => 'Ing. Alberto Martínez',
            'horario' => '15:00 - 18:00'
        ],
        [
            'nombre' => 'Base de Datos',
            'duracion' => '2 meses',
            'aula' => 'LAB-2',
            'docente' => 'Ing. Bryan Gómez',
            'horario' => '15:00 - 18:00'
        ],
        [
            'nombre' => 'Cálculo I',
            'duracion' => '5 meses',
            'aula' => 'Lab-3',
            'docente' => 'Lic. Alberto Laurean',
            'horario' => '14:00 - 16:00'
        ],
        [
            'nombre' => 'Diseño Web I',
            'duracion' => '3 meses',
            'aula' => 'Lab-4',
            'docente' => 'Ing. Daniel Sierra',
            'horario' => '16:00 - 18:00'
        ],
    ];

    return view('cursos', compact('cursos'));
});


Route::get('/acerca', function () {
    return view('acerca');
});
