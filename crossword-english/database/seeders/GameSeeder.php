<?php

namespace Database\Seeders;

use App\Models\Level;
use App\Models\Question;
use App\Services\GameEngineService;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        $levels = [
            [
                'title' => 'Daily Conversation',
                'description' => 'Kosakata dan susunan kalimat percakapan sehari-hari.',
                'time_limit' => 30,
                'difficulty' => 'easy',
                'questions' => [
                    [
                        'type' => 'scramble',
                        'prompt_text' => 'Susun: Saya pergi ke kampus setiap pagi',
                        'correct_answer' => 'I go to campus every morning',
                        'options_json' => ['morning', 'go', 'every', 'I', 'campus', 'to'],
                    ],
                    [
                        'type' => 'vocab',
                        'prompt_text' => 'What is the Indonesian meaning of "Schedule"?',
                        'correct_answer' => 'Jadwal',
                        'options_json' => ['Jadwal', 'Tugas', 'Ruangan', 'Dosen'],
                    ],
                    [
                        'type' => 'scramble',
                        'prompt_text' => 'Susun: Dia sedang belajar bahasa Inggris',
                        'correct_answer' => 'She is studying English',
                        'options_json' => ['English', 'She', 'studying', 'is'],
                    ],
                    [
                        'type' => 'vocab',
                        'prompt_text' => 'What does "Thank you" mean?',
                        'correct_answer' => 'Terima kasih',
                        'options_json' => ['Terima kasih', 'Sampai jumpa', 'Selamat pagi', 'Permisi'],
                    ],
                    [
                        'type' => 'vocab',
                        'prompt_text' => 'How do you say "sampai jumpa" in English?',
                        'correct_answer' => 'See you',
                        'options_json' => ['See you', 'Thank you', 'Good morning', 'Excuse me'],
                    ],
                ],
            ],
            [
                'title' => 'Animals',
                'description' => 'Pelajari nama hewan dan gunakan dalam kalimat sederhana.',
                'time_limit' => 30,
                'difficulty' => 'easy',
                'questions' => [
                    [
                        'type' => 'vocab',
                        'prompt_text' => 'What is the English word for "kucing"?',
                        'correct_answer' => 'Cat',
                        'options_json' => ['Cat', 'Dog', 'Bird', 'Fish'],
                    ],
                    [
                        'type' => 'vocab',
                        'prompt_text' => 'Which animal can fly and has feathers?',
                        'correct_answer' => 'Bird',
                        'options_json' => ['Bird', 'Cat', 'Cow', 'Fish'],
                    ],
                    [
                        'type' => 'scramble',
                        'prompt_text' => 'Susun: Anjing itu sedang berlari',
                        'correct_answer' => 'The dog is running',
                        'options_json' => ['running', 'dog', 'The', 'is'],
                    ],
                    [
                        'type' => 'vocab',
                        'prompt_text' => 'What is the English word for "ikan"?',
                        'correct_answer' => 'Fish',
                        'options_json' => ['Fish', 'Fox', 'Frog', 'Horse'],
                    ],
                    [
                        'type' => 'vocab',
                        'prompt_text' => 'Which animal gives us wool?',
                        'correct_answer' => 'Sheep',
                        'options_json' => ['Sheep', 'Tiger', 'Dolphin', 'Eagle'],
                    ],
                ],
            ],
            [
                'title' => 'Food',
                'description' => 'Kenali kosakata makanan dan minuman dalam bahasa Inggris.',
                'time_limit' => 30,
                'difficulty' => 'easy',
                'questions' => [
                    [
                        'type' => 'vocab',
                        'prompt_text' => 'What is the English word for "apel"?',
                        'correct_answer' => 'Apple',
                        'options_json' => ['Apple', 'Bread', 'Rice', 'Milk'],
                    ],
                    [
                        'type' => 'vocab',
                        'prompt_text' => 'Which food is made from flour and often used for sandwiches?',
                        'correct_answer' => 'Bread',
                        'options_json' => ['Bread', 'Egg', 'Water', 'Cheese'],
                    ],
                    [
                        'type' => 'scramble',
                        'prompt_text' => 'Susun: Saya makan nasi untuk makan siang',
                        'correct_answer' => 'I eat rice for lunch',
                        'options_json' => ['lunch', 'rice', 'I', 'for', 'eat'],
                    ],
                    [
                        'type' => 'vocab',
                        'prompt_text' => 'What is the English word for "susu"?',
                        'correct_answer' => 'Milk',
                        'options_json' => ['Milk', 'Juice', 'Soup', 'Cake'],
                    ],
                    [
                        'type' => 'vocab',
                        'prompt_text' => 'What is the English word for "telur"?',
                        'correct_answer' => 'Egg',
                        'options_json' => ['Egg', 'Rice', 'Bread', 'Cheese'],
                    ],
                ],
            ],
            [
                'title' => 'School',
                'description' => 'Latih kosakata benda dan kegiatan di sekolah.',
                'time_limit' => 35,
                'difficulty' => 'easy',
                'questions' => [
                    [
                        'type' => 'vocab',
                        'prompt_text' => 'What is the English word for "pensil"?',
                        'correct_answer' => 'Pencil',
                        'options_json' => ['Pencil', 'Window', 'Garden', 'Plate'],
                    ],
                    [
                        'type' => 'vocab',
                        'prompt_text' => 'Where can students borrow books?',
                        'correct_answer' => 'Library',
                        'options_json' => ['Library', 'Kitchen', 'Hospital', 'Station'],
                    ],
                    [
                        'type' => 'scramble',
                        'prompt_text' => 'Susun: Kami belajar bahasa Inggris di sekolah',
                        'correct_answer' => 'We study English at school',
                        'options_json' => ['school', 'English', 'We', 'at', 'study'],
                    ],
                    [
                        'type' => 'vocab',
                        'prompt_text' => 'What is the English word for "guru"?',
                        'correct_answer' => 'Teacher',
                        'options_json' => ['Teacher', 'Student', 'Doctor', 'Farmer'],
                    ],
                    [
                        'type' => 'vocab',
                        'prompt_text' => 'What do students use to write in a notebook?',
                        'correct_answer' => 'Pen',
                        'options_json' => ['Pen', 'Plate', 'Spoon', 'Pillow'],
                    ],
                ],
            ],
            [
                'title' => 'Daily Activities',
                'description' => 'Pelajari kata kerja untuk menceritakan rutinitas harian.',
                'time_limit' => 40,
                'difficulty' => 'medium',
                'questions' => [
                    [
                        'type' => 'vocab',
                        'prompt_text' => 'What does "wake up" mean?',
                        'correct_answer' => 'Bangun tidur',
                        'options_json' => ['Bangun tidur', 'Pergi tidur', 'Makan siang', 'Mandi'],
                    ],
                    [
                        'type' => 'scramble',
                        'prompt_text' => 'Susun: Dia menyikat giginya setiap pagi',
                        'correct_answer' => 'She brushes her teeth every morning',
                        'options_json' => ['morning', 'brushes', 'her', 'She', 'every', 'teeth'],
                    ],
                    [
                        'type' => 'vocab',
                        'prompt_text' => 'What is the English word for "memasak"?',
                        'correct_answer' => 'Cook',
                        'options_json' => ['Cook', 'Sleep', 'Read', 'Drive'],
                    ],
                    [
                        'type' => 'scramble',
                        'prompt_text' => 'Susun: Mereka berjalan ke taman setelah makan malam',
                        'correct_answer' => 'They walk to the park after dinner',
                        'options_json' => ['dinner', 'walk', 'They', 'after', 'park', 'the', 'to'],
                    ],
                    [
                        'type' => 'vocab',
                        'prompt_text' => 'What does "have breakfast" mean?',
                        'correct_answer' => 'Sarapan',
                        'options_json' => ['Sarapan', 'Makan malam', 'Berolahraga', 'Beristirahat'],
                    ],
                ],
            ],
            [
                'title' => 'Places',
                'description' => 'Kenali tempat umum dan cara menjelaskannya.',
                'time_limit' => 40,
                'difficulty' => 'medium',
                'questions' => [
                    [
                        'type' => 'vocab',
                        'prompt_text' => 'Where do sick people go to see a doctor?',
                        'correct_answer' => 'Hospital',
                        'options_json' => ['Hospital', 'Market', 'Beach', 'Museum'],
                    ],
                    [
                        'type' => 'vocab',
                        'prompt_text' => 'What is the English word for "pasar"?',
                        'correct_answer' => 'Market',
                        'options_json' => ['Market', 'Airport', 'Library', 'Office'],
                    ],
                    [
                        'type' => 'scramble',
                        'prompt_text' => 'Susun: Kami mengunjungi pantai kemarin',
                        'correct_answer' => 'We visited the beach yesterday',
                        'options_json' => ['beach', 'yesterday', 'We', 'visited', 'the'],
                    ],
                    [
                        'type' => 'vocab',
                        'prompt_text' => 'Where can travelers stay for a few nights?',
                        'correct_answer' => 'Hotel',
                        'options_json' => ['Hotel', 'Farm', 'Classroom', 'Factory'],
                    ],
                    [
                        'type' => 'vocab',
                        'prompt_text' => 'Where can people watch a movie?',
                        'correct_answer' => 'Cinema',
                        'options_json' => ['Cinema', 'Pharmacy', 'Bakery', 'Library'],
                    ],
                ],
            ],
            [
                'title' => 'Adjectives',
                'description' => 'Gunakan kata sifat untuk menggambarkan orang dan benda.',
                'time_limit' => 45,
                'difficulty' => 'hard',
                'questions' => [
                    [
                        'type' => 'vocab',
                        'prompt_text' => 'Which word means "feeling or showing joy"?',
                        'correct_answer' => 'Happy',
                        'options_json' => ['Happy', 'Hungry', 'Angry', 'Tired'],
                    ],
                    [
                        'type' => 'vocab',
                        'prompt_text' => 'What is the opposite of "weak"?',
                        'correct_answer' => 'Strong',
                        'options_json' => ['Strong', 'Quiet', 'Short', 'Slow'],
                    ],
                    [
                        'type' => 'scramble',
                        'prompt_text' => 'Susun: Anak anjing kecil itu sangat lucu',
                        'correct_answer' => 'The little puppy is very cute',
                        'options_json' => ['cute', 'puppy', 'very', 'The', 'is', 'little'],
                    ],
                    [
                        'type' => 'vocab',
                        'prompt_text' => 'Which adjective means "moving fast"?',
                        'correct_answer' => 'Quick',
                        'options_json' => ['Quick', 'Cold', 'Kind', 'Dark'],
                    ],
                    [
                        'type' => 'vocab',
                        'prompt_text' => 'Which word means "very big"?',
                        'correct_answer' => 'Huge',
                        'options_json' => ['Huge', 'Tiny', 'Quiet', 'Weak'],
                    ],
                ],
            ],
        ];

        foreach ($levels as $levelData) {
            $questions = $levelData['questions'];
            unset($levelData['questions']);

            $level = Level::updateOrCreate(
                ['title' => $levelData['title']],
                $levelData
            );

            foreach ($questions as $questionData) {
                Question::updateOrCreate(
                    [
                        'level_id' => $level->id,
                        'prompt_text' => $questionData['prompt_text'],
                    ],
                    $questionData + ['base_points' => GameEngineService::POINTS_PER_CORRECT_ANSWER]
                );
            }
        }
    }
}