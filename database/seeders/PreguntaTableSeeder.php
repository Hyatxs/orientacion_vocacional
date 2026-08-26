<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PreguntaTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('pregunta')->delete();
        
        \DB::table('pregunta')->insert(array (
            0 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 1,
                'pregunta_descripcion' => 'Selecciona el grado/semestre que estas cursando',
                'tipo' => 'cerrada',
            ),
            1 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 2,
                'pregunta_descripcion' => '¿Cómo consideras que es tu desempeño como estudiante?',
                'tipo' => 'cerrada',
            ),
            2 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 3,
                'pregunta_descripcion' => '¿Número de materias reprobadas en el ciclo escolar actual?',
                'tipo' => 'cerrada',
            ),
            3 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 4,
                'pregunta_descripcion' => 'Considero que la tutoría es un proceso de acompañamiento durante la formación de los estudiantes, que se lleva a cabo mediante la atención personalizada. Algunos de sus objetivos son la solución de los problemas escolares y el mejoramiento de la convivenc',
                'tipo' => 'cerrada',
            ),
            4 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 5,
                'pregunta_descripcion' => 'Conozco cuál es la función de mi tutor/a.',
                'tipo' => 'cerrada',
            ),
            5 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 6,
                'pregunta_descripcion' => 'Mi tutor/a me ofreció atención individualizada cuando lo necesité.',
                'tipo' => 'cerrada',
            ),
            6 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 7,
                'pregunta_descripcion' => 'Mi relación con mi tutor es buena. ',
                'tipo' => 'cerrada',
            ),
            7 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 8,
                'pregunta_descripcion' => 'Considero que el desempeño de mi tutor es:',
                'tipo' => 'cerrada',
            ),
            8 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 9,
                'pregunta_descripcion' => 'Cuándo he tenido algún problema que afecte mis calificaciones, mi tutor habla conmigo para asesorarme.',
                'tipo' => 'cerrada',
            ),
            9 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 10,
                'pregunta_descripcion' => 'Mi tutor da seguimiento a mis calificaciones, me canaliza a asesorías cuando repruebo alguna materia y continúa con el seguimiento.',
                'tipo' => 'cerrada',
            ),
            10 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 11,
                'pregunta_descripcion' => 'Mi tutor me dio atención cuando le solicité su apoyo de manera personal.',
                'tipo' => 'cerrada',
            ),
            11 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 12,
                'pregunta_descripcion' => 'Cuando ha sido necesario, mi tutor se ha reunido con mis padres o familiares encargados de mi cuidado.',
                'tipo' => 'cerrada',
            ),
            12 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 13,
                'pregunta_descripcion' => 'Cuándo he requerido apoyo del orientador educativo, mi tutor me ha canalizado.',
                'tipo' => 'cerrada',
            ),
            13 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 14,
            'pregunta_descripcion' => ' Mi tutor me presentó al inicio del curso el programa de la materia de tutorías con el que vamos a trabajar todo el año (Programa de Acción Tutorial-PAT).',
                'tipo' => 'cerrada',
            ),
            14 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 15,
                'pregunta_descripcion' => 'Asisto con regularidad a las sesiones de la materia de tutorías. ',
                'tipo' => 'cerrada',
            ),
            15 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 16,
                'pregunta_descripcion' => 'Mi tutor asiste a la clase de tutorías y nos brinda estrategias e información para mejorar nuestro desempeño escolar.',
                'tipo' => 'cerrada',
            ),
            16 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 17,
                'pregunta_descripcion' => '¿Qué opinas de la clase de tutorías?',
                'tipo' => 'cerrada',
            ),
            17 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 18,
                'pregunta_descripcion' => 'En mi escuela existe un lugar adecuado para la tutoría individual.',
                'tipo' => 'cerrada',
            ),
            18 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 19,
                'pregunta_descripcion' => 'Observaciones y/o sugerencias para el tutor',
                'tipo' => 'abierta',
            ),
            19 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 1,
            'pregunta_descripcion' => 'Selecciona el nombre de tu Orientador(a) Educativo(a)',
                'tipo' => 'lista',
            ),
            20 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 2,
                'pregunta_descripcion' => 'Conozco el programa de APOEd',
                'tipo' => 'cerrada',
            ),
            21 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 3,
            'pregunta_descripcion' => 'Conozco los servicios que me brinda el programa de APOEd y/o mi orientador(a) educativo(a)',
                'tipo' => 'cerrada',
            ),
            22 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 4,
                'pregunta_descripcion' => 'El orientador/a educativo/a se presentó con mi grupo al inicio del ciclo escolar y presentó el programa APOEd',
                'tipo' => 'cerrada',
            ),
            23 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 5,
                'pregunta_descripcion' => 'Identifico el nombre de mi orientador educativo y como puede apoyarme',
                'tipo' => 'cerrada',
            ),
            24 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 6,
            'pregunta_descripcion' => 'Durante tu trayectoria escolar, ¿has recibido atención individual por parte de tu orientador(a) educativo(a)? ',
                'tipo' => 'condicional_una_opcion',
            ),
            25 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 7,
                'pregunta_descripcion' => 'Considero que el servicio que presta APOEd a la comunidad estudiantil favorece a la disminución de la reprobación.',
                'tipo' => 'cerrada',
            ),
            26 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 8,
                'pregunta_descripcion' => 'En caso de tener algún problema emocional que afecte mi desarrollo académico buscaría apoyo en…',
                'tipo' => 'cerrada',
            ),
            27 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 9,
                'pregunta_descripcion' => 'Considero que el apoyo de un/a Orientador/a Educativo/a beneficiaría mi desempeño académico positivamente.',
                'tipo' => 'cerrada',
            ),
            28 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 10,
                'pregunta_descripcion' => 'En la institución me han preguntado si requiero de apoyo emocional y/o académico.',
                'tipo' => 'cerrada',
            ),
            29 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 11,
                'pregunta_descripcion' => 'Sugerencias o comentarios',
                'tipo' => 'abierta',
            ),
        ));
        
        
    }
}