<?php

namespace Database\Seeders;

use App\Models\Quiz;
use App\Models\Question;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {

        // Create admin user (optional)        
        User::create([
            'name' => 'Admin',
            'email' => 'admin@quiz.com',
            'password' => 'password',
            'role' => 'admin', ]);
        // Create students with their corresponding emails        
        User::create([
            'name' => 'JOSE EDUARDO MEJIA MICOLTA',
            'email' => 'jose.mejia.micolta@utelvt.edu.ec',
            'password' => 'password',
            'role' => 'student', ]);
        User::create([
            'name' => 'ADA NAOMI GALARZA CAICEDO',
            'email' => 'ada.galarza.caicedo@utelvt.edu.ec',
            'password' => 'password',
            'role' => 'student', ]);
        User::create([
            'name' => 'ANDREA CAROLINA ORDOÑEZ VALENCIA',
            'email' => 'andrea.ordonez.valencia@utelvt.edu.ec',
            'password' => 'password',
            'role' => 'student', ]);
        User::create([
            'name' => 'CAROLINA LISSETTE NAZARENO CHILA',
            'email' => 'carolina.nazareno.chila@utelvt.edu.ec',
            'password' => 'password',
            'role' => 'student', ]);
        User::create([
            'name' => 'DANNA SAYENKA CAPURRO MENDOZA',
            'email' => 'danna.capurro.mendoza@utelvt.edu.ec',
            'password' => 'password',
            'role' => 'student', ]);
        User::create([
            'name' => 'EMIKO JANETH IBARRA HERRERA',
            'email' => 'emiko.ibarra.herrera@utelvt.edu.ec',
            'password' => 'password',
            'role' => 'student', ]);
        User::create([
            'name' => 'ERICK PATRICIO CALDA ANGULO',
            'email' => 'erick.calda.angulo@utelvt.edu.ec',
            'password' => 'password',
            'role' => 'student', ]);
        User::create([
            'name' => 'ESTEFANIA LIZBETH GRANJA JARAMILLO',
            'email' => 'estefania.granja.jaramillo@utelvt.edu.ec',
            'password' => 'password',
            'role' => 'student', ]);
        User::create([
            'name' => 'ISAAC EXEQUIEL GONZALEZ SANCHEZ',
            'email' => 'isaac.gonzalez.sanchez@utelvt.edu.ec',
            'password' => 'password',
            'role' => 'student', ]);
        User::create([
            'name' => 'JHAROL JOSE RUANO JAMA',
            'email' => 'jharol.ruano.jama@utelvt.edu.ec',
            'password' => 'password',
            'role' => 'student', ]);
        User::create([
            'name' => 'JOSE MIGUEL POROZO CAICEDO',
            'email' => 'jose.porozo.caicedo@utelvt.edu.ec',
            'password' => 'password',
            'role' => 'student', ]);
        User::create([
            'name' => 'JOSEPH JAVIER LUCAS ANGULO',
            'email' => 'joseph.lucas.angulo@utelvt.edu.ec',
            'password' => 'password',
            'role' => 'student', ]);
        User::create([
            'name' => 'JOSEPH JOHAN RUANO JAMA',
            'email' => 'joseph.ruano.jama@utelvt.edu.ec',
            'password' => 'password',
            'role' => 'student', ]);
        User::create([
            'name' => 'KEVIN ISMAEL VALENCIA CASTILLO',
            'email' => 'kevin.valencia.castillo@utelvt.edu.ec',
            'password' => 'password',
            'role' => 'student', ]);
        User::create([
            'name' => 'MARTHA LETICIA MORENO SAMANIEGO',
            'email' => 'martha.moreno.samaniego@utelvt.edu.ec',
            'password' => 'password',
            'role' => 'student', ]);

        // Create a demo quiz        
        $quiz = Quiz::create([
            'title' => 'Quiz sobre Desarrollo Rápido de Aplicaciones Web',
            'description' => 'Pon a prueba tus conocimientos sobre desarrollo web moderno',
            'time_per_question' => 20, ]);
        $questions = [
            [
                'question_text' => '¿Qué lenguaje se utiliza principalmente para dar estructura y contenido a una página web?',
                'option_a' => 'CSS',
                'option_b' => 'JavaScript',
                'option_c' => 'HTML',
                'option_d' => 'Python',
                'correct_option' => 'c',
                'order' => 1,
            ],
            [
                'question_text' => '¿Cuál de los siguientes es un framework de frontend basado en JavaScript?',
                'option_a' => 'Laravel',
                'option_b' => 'Django',
                'option_c' => 'React',
                'option_d' => 'Spring Boot',
                'correct_option' => 'c',
                'order' => 2,
            ],
            [
                'question_text' => 'En metodologías ágiles, ¿cómo se llama el ciclo de trabajo típico en Scrum?',
                'option_a' => 'Sprint',
                'option_b' => 'Commit',
                'option_c' => 'Release',
                'option_d' => 'Milestone',
                'correct_option' => 'a',
                'order' => 3,
            ],
            [
                'question_text' => '¿Qué significan las siglas UI y UX respectivamente?',
                'option_a' => 'User Interface / User Experience',
                'option_b' => 'Universal Integration / User eXperience',
                'option_c' => 'User Interactivity / Usability Extension',
                'option_d' => 'Unique Interface / Universal X-change',
                'correct_option' => 'a',
                'order' => 4,
            ],
            [
                'question_text' => '¿Cuál de las siguientes opciones es un sistema de gestión de bases de datos relacional?',
                'option_a' => 'MongoDB',
                'option_b' => 'Redis',
                'option_c' => 'MySQL',
                'option_d' => 'Firebase',
                'correct_option' => 'c',
                'order' => 5,
            ],
            [
                'question_text' => '¿Qué tipo de ataque consiste en la inyección de código malicioso en una consulta a la base de datos?',
                'option_a' => 'XSS',
                'option_b' => 'CSRF',
                'option_c' => 'SQL Injection',
                'option_d' => 'Man-in-the-Middle',
                'correct_option' => 'c',
                'order' => 6,
            ],
            [
                'question_text' => '¿Cuál es el comando utilizado en Git para guardar cambios locales con un mensaje descriptivo?',
                'option_a' => 'git push',
                'option_b' => 'git commit -m "mensaje"',
                'option_c' => 'git add .',
                'option_d' => 'git merge',
                'correct_option' => 'b',
                'order' => 7,
            ],
            [
                'question_text' => '¿Qué entorno se utiliza para probar la aplicación antes de pasar a producción?',
                'option_a' => 'Desarrollo',
                'option_b' => 'Pruebas (Staging)',
                'option_c' => 'Local',
                'option_d' => 'Producción',
                'correct_option' => 'b',
                'order' => 8,
            ],
            [
                'question_text' => '¿Qué tecnología permite que una aplicación web consuma servicios de inteligencia artificial mediante peticiones HTTP?',
                'option_a' => 'WebSockets',
                'option_b' => 'APIs',
                'option_c' => 'GraphQL',
                'option_d' => 'FTP',
                'correct_option' => 'b',
                'order' => 9,
            ],
            [
                'question_text' => '¿Cuál de los siguientes es un ejemplo de herramienta para desarrollo rápido que combina frontend y backend en un solo marco?',
                'option_a' => 'Bootstrap',
                'option_b' => 'Laravel',
                'option_c' => 'jQuery',
                'option_d' => 'Sass',
                'correct_option' => 'b',
                'order' => 10,
            ],
            [
                'question_text' => '¿Qué principio ágil promueve la entrega continua de software funcional en periodos cortos?',
                'option_a' => 'Planificación extensiva',
                'option_b' => 'Software funcionando sobre documentación exhaustiva',
                'option_c' => 'Jerarquía estricta',
                'option_d' => 'Procesos pesados',
                'correct_option' => 'b',
                'order' => 11,
            ],
            [
                'question_text' => '¿Qué técnica de UX se utiliza para representar visualmente la estructura de navegación de un sitio?',
                'option_a' => 'Wireframe',
                'option_b' => 'Prototipo de alta fidelidad',
                'option_c' => 'Sitemap',
                'option_d' => 'User Flow',
                'correct_option' => 'c',
                'order' => 12,
            ],
            [
                'question_text' => '¿Qué tipo de base de datos es más adecuada para almacenar documentos JSON con esquemas flexibles?',
                'option_a' => 'SQL',
                'option_b' => 'NoSQL',
                'option_c' => 'Relacional',
                'option_d' => 'Orientada a objetos',
                'correct_option' => 'b',
                'order' => 13,
            ],
            [
                'question_text' => '¿Qué práctica de seguridad consiste en mantener actualizadas las dependencias y frameworks?',
                'option_a' => 'Principio de mínimo privilegio',
                'option_b' => 'Parcheo de vulnerabilidades',
                'option_c' => 'Validación de entrada',
                'option_d' => 'Cifrado simétrico',
                'correct_option' => 'b',
                'order' => 14,
            ],
            [
                'question_text' => '¿Qué servicio en la nube permite automatizar el despliegue continuo (CI/CD) de aplicaciones web?',
                'option_a' => 'GitHub Actions',
                'option_b' => 'Apache',
                'option_c' => 'Nginx',
                'option_d' => 'Docker Compose',
                'correct_option' => 'a',
                'order' => 15,
            ], ];

        // // Create admin user
        // User::create([
        //     'name' => 'Admin',
        //     'email' => 'admin@quiz.com',
        //     'password' => 'password',
        //     'role' => 'admin',
        // ]);

        // // Create demo student
        // User::create([
        //     'name' => 'Estudiante Demo',
        //     'email' => 'demo@quiz.com',
        //     'password' => 'password',
        //     'role' => 'student',
        // ]);

        // User::create([
        //     'name' => 'María González',
        //     'email' => 'maria.gonzalez@quiz.com',
        //     'password' => 'password',
        //     'role' => 'student',        ]);
        // User::create([
        //     'name' => 'Carlos López',
        //     'email' => 'carlos.lopez@quiz.com',
        //     'password' => 'password',
        //     'role' => 'student',        ]);
        // User::create([
        //     'name' => 'Ana Martínez',
        //     'email' => 'ana.martinez@quiz.com',
        //     'password' => 'password',
        //     'role' => 'student',        ]);
        // User::create([
        //     'name' => 'Luis Fernández',
        //     'email' => 'luis.fernandez@quiz.com',
        //     'password' => 'password',
        //     'role' => 'student',        ]);
        // User::create([
        //     'name' => 'Laura Rodríguez',
        //     'email' => 'laura.rodriguez@quiz.com',
        //     'password' => 'password',
        //     'role' => 'student',        ]);
        // User::create([
        //     'name' => 'Javier Sánchez',
        //     'email' => 'javier.sanchez@quiz.com',
        //     'password' => 'password',
        //     'role' => 'student',        ]);
        // User::create([
        //     'name' => 'Sofía Ramírez',
        //     'email' => 'sofia.ramirez@quiz.com',
        //     'password' => 'password',
        //     'role' => 'student',        ]);
        // User::create([
        //     'name' => 'Diego Torres',
        //     'email' => 'diego.torres@quiz.com',
        //     'password' => 'password',
        //     'role' => 'student',        ]);
        // User::create([
        //     'name' => 'Valentina Herrera',
        //     'email' => 'valentina.herrera@quiz.com',
        //     'password' => 'password',
        //     'role' => 'student',        ]);




        // // Create a demo quiz
        // $quiz = Quiz::create([
        //     'title' => 'Quiz de Cultura General',
        //     'description' => 'Pon a prueba tus conocimientos generales',
        //     'time_per_question' => 15,
        // ]);

        // $questions = [
        //     [
        //         'question_text' => '¿Cuál es el planeta más grande del sistema solar?',
        //         'option_a' => 'Marte',
        //         'option_b' => 'Júpiter',
        //         'option_c' => 'Saturno',
        //         'option_d' => 'Neptuno',
        //         'correct_option' => 'b',
        //         'order' => 1,
        //     ],
        //     [
        //         'question_text' => '¿En qué año llegó el hombre a la luna?',
        //         'option_a' => '1965',
        //         'option_b' => '1970',
        //         'option_c' => '1969',
        //         'option_d' => '1972',
        //         'correct_option' => 'c',
        //         'order' => 2,
        //     ],
        //     [
        //         'question_text' => '¿Cuál es el elemento químico más abundante en el universo?',
        //         'option_a' => 'Oxígeno',
        //         'option_b' => 'Carbono',
        //         'option_c' => 'Helio',
        //         'option_d' => 'Hidrógeno',
        //         'correct_option' => 'd',
        //         'order' => 3,
        //     ],
        //     [
        //         'question_text' => '¿Qué lenguaje de programación creó Guido van Rossum?',
        //         'option_a' => 'Java',
        //         'option_b' => 'Python',
        //         'option_c' => 'Ruby',
        //         'option_d' => 'PHP',
        //         'correct_option' => 'b',
        //         'order' => 4,
        //     ],
        //     [
        //         'question_text' => '¿Cuántos huesos tiene el cuerpo humano adulto?',
        //         'option_a' => '186',
        //         'option_b' => '206',
        //         'option_c' => '226',
        //         'option_d' => '196',
        //         'correct_option' => 'b',
        //         'order' => 5,
        //     ],
        // ];

        foreach ($questions as $q) {
            $quiz->questions()->create($q);
        }
    }
}
