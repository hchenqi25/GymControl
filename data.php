<?php
session_start();

$dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'];

if (!isset($_SESSION['usuarios'])) {
    $_SESSION['usuarios'] = [
        1 => ['usuario' => 'monitor', 'clave' => 'monitor123', 'rol' => 'admin', 'nombre' => 'Laura Gómez',
            'email' => 'laura@gimnasio.es', 'telefono' => '600111222', 'horario' => 0],
        2 => ['usuario' => 'carlos', 'clave' => 'carlos123', 'rol' => 'normal', 'nombre' => 'Carlos Ruiz',
            'email' => 'carlos@correo.es', 'telefono' => '600333444', 'horario' => 1],
        3 => ['usuario' => 'ana', 'clave' => 'ana123', 'rol' => 'normal', 'nombre' => 'Ana Torres',
            'email' => 'ana@correo.es', 'telefono' => '600555666', 'horario' => 0],
    ];

    $_SESSION['rutinas'] = [
        1 => ['nombre' => 'Full body iniciación', 'descripcion' => 'Rutina de cuerpo completo para empezar',
            'ejercicios' => [
                ['nombre' => 'Sentadillas', 'series' => 4, 'repeticiones' => 12],
                ['nombre' => 'Press de banca', 'series' => 3, 'repeticiones' => 10],
                ['nombre' => 'Remo con mancuerna', 'series' => 3, 'repeticiones' => 12],
            ]],
    ];

    $_SESSION['horarios'] = [
        1 => ['dia' => 'Lunes', 'inicio' => '09:00', 'fin' => '10:00', 'actividad' => 'Musculación', 'rutina' => 1],
        2 => ['dia' => 'Miércoles', 'inicio' => '18:00', 'fin' => '19:00', 'actividad' => 'Cardio', 'rutina' => 0],
        3 => ['dia' => 'Viernes', 'inicio' => '17:00', 'fin' => '18:30', 'actividad' => 'Funcional', 'rutina' => 0],
    ];
}
