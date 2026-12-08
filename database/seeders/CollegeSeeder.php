<?php

namespace Database\Seeders;

use App\Models\College;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CollegeSeeder extends Seeder
{
    public function run(): void
    {
        $colleges = [
            [
                'name' => 'School of Vocational & Technical Education',
                'about' => '<p>The School of Vocational and Technical Education is committed to producing highly skilled technical teachers capable of imparting practical knowledge across trade and vocational disciplines. Students are trained with hands-on competencies aligned with national and international standards.</p>',
                'dean_name' => 'Prof. Chukwuemeka Obi',
                'dean_about' => '<p>Prof. Chukwuemeka Obi holds a PhD in Technical Education from the University of Nigeria, Nsukka. With over 20 years of experience in vocational teacher training, he has published widely in technical education journals and served as a consultant to the Federal Ministry of Education.</p>',
            ],
            [
                'name' => 'School of Business & Management Studies',
                'about' => '<p>The School of Business and Management Studies equips students with the theoretical and applied skills required for effective business management, entrepreneurship, and office administration. Graduates are well prepared for careers in both public and private sector organisations.</p>',
                'dean_name' => 'Dr. Ngozi Eze',
                'dean_about' => '<p>Dr. Ngozi Eze is a distinguished academic with a doctorate in Business Education. She has over 15 years of teaching and research experience and has served on several national curriculum development committees. She is a fellow of the Institute of Management Consultants of Nigeria.</p>',
            ],
            [
                'name' => 'School of Science & Computer Education',
                'about' => '<p>The School of Science and Computer Education trains prospective teachers in the sciences and information technology. The school emphasises laboratory practice, computational thinking, and innovative pedagogy to prepare students for a technology-driven classroom environment.</p>',
                'dean_name' => 'Dr. Emmanuel Nwosu',
                'dean_about' => '<p>Dr. Emmanuel Nwosu holds a PhD in Computer Science Education and has extensive experience in curriculum development for ICT-integrated learning. He is a certified Microsoft Educator and has led several research projects on digital literacy in Nigerian tertiary institutions.</p>',
            ],
            [
                'name' => 'School of Languages & General Studies',
                'about' => '<p>The School of Languages and General Studies fosters communication excellence, cultural literacy, and interdisciplinary understanding. The school trains language teachers who can bridge communication gaps and promote national unity through education.</p>',
                'dean_name' => 'Dr. Adaeze Iroha',
                'dean_about' => '<p>Dr. Adaeze Iroha is a linguist and educator with a doctorate in Applied Linguistics. Her research focuses on multilingualism in Nigerian classrooms and indigenous language preservation. She has authored several textbooks adopted across tertiary institutions in South-East Nigeria.</p>',
            ],
            [
                'name' => 'School of Social Sciences & Humanities',
                'about' => '<p>The School of Social Sciences and Humanities provides students with a deep understanding of human society, history, governance, and culture. Graduates are equipped to teach the social sciences effectively while promoting civic consciousness and critical thinking among secondary school students.</p>',
                'dean_name' => 'Prof. Bartholomew Kalu',
                'dean_about' => '<p>Prof. Bartholomew Kalu is a professor of Social Studies Education with extensive publications in citizenship education and social cohesion. He has served as an external examiner for several universities and has contributed to NCCE curriculum reform initiatives over the past decade.</p>',
            ],
        ];

        // firstOrCreate keeps this safe to run on every deploy.
        foreach ($colleges as $data) {
            College::firstOrCreate(
                ['slug' => Str::slug($data['name'])],
                [
                    'name' => $data['name'],
                    'about' => $data['about'],
                    'dean_name' => $data['dean_name'],
                    'dean_about' => $data['dean_about'],
                ]
            );
        }
    }
}
