<?php

namespace Database\Seeders;

use App\Models\College;
use App\Models\Department;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $ndReqs = fn (string $subjects) => [
            [
                'title' => 'ND Requirements',
                'content' => '<h3>Minimum Entry Requirements</h3>'
                    .'<p>Candidates with one or two of the following certificates may be considered for admission into the National Diploma programme:</p>'
                    .'<p>SSCE/NECO/NABTEB, GCE O/L/TC II with credit passes in five subjects relevant to the programme obtained at not more than two sittings.</p>'
                    .'<p>A pass in the final examination of the Polytechnic.</p>'
                    .'<p>Subjects required: '.$subjects.'.</p>'
                    .'<h3>Other Requirements</h3>'
                    .'<p>Credit level passes in English Language, Mathematics and three of the following subjects: Economics, Commerce, Geography, Business Studies, Literature in English, History, Government, Biology, Physics, Chemistry, Agricultural Science, Christian/Islamic Religious Studies.</p>'
                    .'<p>Social Studies could be accepted in place of Government; History and Geography for Candidates with NABTEB results.</p>'
                    .'<p>Pass in Use of Library.</p>',
            ],
            [
                'title' => 'HND Requirements',
                'content' => '<h3>Minimum Entry Requirements</h3>'
                    .'<p>Candidates must possess the minimum entry requirements for the National Diploma (ND) programme.</p>'
                    .'<p>ND (lower credit) from any accredited institution or State Polytechnic, Abia or any recognized Polytechnic in the appropriate discipline with a minimum of Lower Credit (CGPA of 2.50).</p>'
                    .'<p>With CGPA below 2.50 must have completed a minimum of two years and not less than one year post-ND experience relevant to the field of study.</p>'
                    .'<h3>Work Experience</h3>'
                    .'<p>NYSC discharge or exemption certificate may be required where applicable.</p>',
            ],
        ];

        $curriculum = fn (string $nd1f, string $nd1s, string $nd2f, string $nd2s, string $hnd1f, string $hnd1s, string $hnd2f, string $hnd2s) => [
            [
                'level' => 'ND 1',
                'first_semester' => $nd1f,
                'second_semester' => $nd1s,
            ],
            [
                'level' => 'ND 2',
                'first_semester' => $nd2f,
                'second_semester' => $nd2s,
            ],
            [
                'level' => 'HND 1',
                'first_semester' => $hnd1f,
                'second_semester' => $hnd1s,
            ],
            [
                'level' => 'HND 2',
                'first_semester' => $hnd2f,
                'second_semester' => $hnd2s,
            ],
        ];

        $courses = fn (array $items) => '<ul>'.implode('', array_map(fn ($c) => "<li>{$c}</li>", $items)).'</ul>';

        $departments = [

            // ── School of Vocational & Technical Education ───────────────────
            'School of Vocational & Technical Education' => [
                [
                    'name' => 'Department of Technical Education',
                    'about' => '<p>The Department of Technical Education prepares students to become proficient technical teachers capable of delivering practical skills-based instruction in secondary and tertiary institutions.</p>',
                    'hod_name' => 'Dr. Ikechukwu Ani',
                    'hod_about' => '<p>Dr. Ikechukwu Ani holds a doctorate in Technical Education and has over 18 years of experience in technical teacher training. He is a member of the Technical and Vocational Education and Training (TVET) working group.</p>',
                    'adm_requirements' => $ndReqs('Mathematics, Technical Drawing, Physics'),
                    'dept_curriculum' => $curriculum(
                        $courses(['Technical Drawing I', 'Workshop Technology I', 'Engineering Mathematics I', 'Communication Skills', 'Use of Library', 'Entrepreneurship I']),
                        $courses(['Technical Drawing II', 'Workshop Technology II', 'Engineering Mathematics II', 'Introduction to Computing', 'Citizenship Education', 'Entrepreneurship II']),
                        $courses(['Advanced Technical Drawing', 'Materials Science', 'Strength of Materials', 'Electrical Technology', 'Research Methods I', 'Teaching Practice I']),
                        $courses(['Project Management', 'Industrial Safety', 'Curriculum Development', 'Teaching Practice II', 'Research Methods II', 'Technical Education Policy']),
                        $courses(['Advanced Workshop Technology', 'Instructional Technology', 'Occupational Safety', 'Educational Psychology', 'TVET Policy Studies', 'Seminar I']),
                        $courses(['Technical Communication', 'Curriculum Evaluation', 'Industrial Attachment', 'Advanced Research Methods', 'Educational Administration', 'Seminar II']),
                        $courses(['Project Work', 'Advanced Instructional Design', 'Human Resource in TVET', 'Environmental Education', 'Entrepreneurship Development', 'Professional Ethics']),
                        $courses(['Final Year Project', 'Industrial Liaison', 'Assessment in Technical Education', 'Contemporary Issues in TVET', 'Leadership in Education', 'Seminar III'])
                    ),
                ],
                [
                    'name' => 'Department of Electrical/Electronics Technology Education',
                    'about' => '<p>This department trains educators in electrical and electronics engineering principles, preparing them to teach and demonstrate practical skills in technical institutions across Nigeria.</p>',
                    'hod_name' => 'Engr. Chidi Okafor',
                    'hod_about' => '<p>Engr. Chidi Okafor is a registered engineer with COREN and holds an MSc in Electrical Engineering Education. He has over 12 years of industry and academic experience.</p>',
                    'adm_requirements' => $ndReqs('Mathematics, Physics, Technical Drawing'),
                    'dept_curriculum' => $curriculum(
                        $courses(['Basic Electrical Principles', 'Circuit Theory I', 'Engineering Mathematics I', 'Technical Drawing', 'Workshop Practice', 'Communication Skills']),
                        $courses(['Circuit Theory II', 'Electronics I', 'Electrical Measurements', 'Engineering Mathematics II', 'Computer Applications', 'Citizenship Education']),
                        $courses(['Power Systems I', 'Electronics II', 'Machines I', 'Instrumentation', 'Research Methods', 'Teaching Practice I']),
                        $courses(['Power Systems II', 'Machines II', 'Control Systems', 'Renewable Energy', 'Teaching Practice II', 'Industrial Training']),
                        $courses(['Advanced Power Systems', 'Microprocessors', 'Electrical Installation', 'Educational Technology', 'Seminar I', 'Industrial Electronics']),
                        $courses(['Power Electronics', 'Telecommunications', 'Project Supervision Methods', 'Advanced Machines', 'Seminar II', 'Professional Ethics']),
                        $courses(['High Voltage Engineering', 'Fibre Optics', 'Automation Systems', 'Entrepreneurship in Electronics', 'Seminar III', 'Research Project']),
                        $courses(['Final Year Project', 'Smart Grid Technology', 'Advanced Control Systems', 'Electric Vehicle Technology', 'Leadership Studies', 'Professional Practice'])
                    ),
                ],
                [
                    'name' => 'Department of Agricultural Education',
                    'about' => '<p>The Department of Agricultural Education develops skilled agricultural teachers and extension workers equipped with modern farming techniques, agribusiness knowledge, and practical field competencies.</p>',
                    'hod_name' => 'Dr. Chinyere Uzoma',
                    'hod_about' => '<p>Dr. Chinyere Uzoma is an agricultural scientist and educator with a PhD in Agricultural Extension. She has over 14 years of experience in teaching agronomy and has conducted fieldwork in several rural farming communities in Abia State.</p>',
                    'adm_requirements' => $ndReqs('Biology, Chemistry, Agricultural Science'),
                    'dept_curriculum' => $curriculum(
                        $courses(['Introduction to Crop Science', 'Soil Science I', 'General Agriculture', 'Agricultural Economics I', 'Communication Skills', 'Use of Library']),
                        $courses(['Crop Production I', 'Soil Science II', 'Animal Production I', 'Agricultural Economics II', 'Citizenship Education', 'Farm Practicals I']),
                        $courses(['Crop Protection', 'Irrigation and Drainage', 'Livestock Management', 'Agricultural Extension I', 'Teaching Practice I', 'Research Methods']),
                        $courses(['Agronomy', 'Post-Harvest Technology', 'Fisheries', 'Agricultural Extension II', 'Teaching Practice II', 'Farm Management']),
                        $courses(['Advanced Crop Production', 'Agricultural Mechanisation', 'Agribusiness Management', 'Educational Psychology', 'Seminar I', 'Environmental Agriculture']),
                        $courses(['Precision Agriculture', 'Aquaculture', 'Agricultural Policy', 'Advanced Extension Methods', 'Seminar II', 'Research Project I']),
                        $courses(['Agricultural Biotechnology', 'Rural Sociology', 'Climate Change and Agriculture', 'Advanced Agribusiness', 'Seminar III', 'Research Project II']),
                        $courses(['Final Year Project', 'Food Systems', 'Agricultural Leadership', 'Professional Ethics', 'Entrepreneurship in Agriculture', 'Field Studies'])
                    ),
                ],
                [
                    'name' => 'Department of Home Economics Education',
                    'about' => '<p>The Department of Home Economics Education trains students in family and consumer sciences, nutrition, textile technology, and child development, producing competent home economics teachers.</p>',
                    'hod_name' => 'Mrs. Obiageli Okonkwo',
                    'hod_about' => '<p>Mrs. Obiageli Okonkwo holds a Master of Science in Home Economics Education. With 16 years of teaching experience, she has championed nutrition awareness programmes in Abia State schools.</p>',
                    'adm_requirements' => $ndReqs('Home Economics, Biology, Chemistry'),
                    'dept_curriculum' => $curriculum(
                        $courses(['Introduction to Home Economics', 'Food and Nutrition I', 'Clothing and Textiles I', 'Child Development I', 'Communication Skills', 'Use of Library']),
                        $courses(['Food and Nutrition II', 'Clothing and Textiles II', 'Home Management I', 'Child Development II', 'Citizenship Education', 'Entrepreneurship I']),
                        $courses(['Advanced Nutrition', 'Textile Technology', 'Family Resource Management', 'Consumer Education', 'Teaching Practice I', 'Research Methods']),
                        $courses(['Food Preservation', 'Fashion Design', 'Housing and Interior Design', 'Family Studies', 'Teaching Practice II', 'Entrepreneurship II']),
                        $courses(['Clinical Nutrition', 'Advanced Textiles', 'Home Economics Curriculum', 'Educational Psychology', 'Seminar I', 'Community Nutrition']),
                        $courses(['Food Science', 'Garment Construction', 'Consumer Policy', 'Research in Home Economics', 'Seminar II', 'Professional Development']),
                        $courses(['Dietetics', 'Retail Fashion', 'Smart Home Technology', 'Advanced Family Studies', 'Seminar III', 'Research Project']),
                        $courses(['Final Year Project', 'Contemporary Issues in Home Economics', 'Leadership', 'Entrepreneurship', 'Professional Ethics', 'Industrial Attachment'])
                    ),
                ],
                [
                    'name' => 'Department of Building Technology Education',
                    'about' => '<p>The Department of Building Technology Education trains technical education students in construction technology, building materials, and structural systems, preparing them to teach and practice building trade skills.</p>',
                    'hod_name' => 'Mr. Emeka Nwobi',
                    'hod_about' => '<p>Mr. Emeka Nwobi holds an HND in Building Technology and a Postgraduate Diploma in Education. He is a member of the Nigerian Institute of Building and has practical experience spanning 20 years.</p>',
                    'adm_requirements' => $ndReqs('Mathematics, Physics, Technical Drawing'),
                    'dept_curriculum' => $curriculum(
                        $courses(['Building Construction I', 'Technical Drawing I', 'Engineering Mathematics', 'Building Materials', 'Communication Skills', 'Workshop Practice']),
                        $courses(['Building Construction II', 'Technical Drawing II', 'Structural Theory I', 'Masonry', 'Citizenship Education', 'Entrepreneurship I']),
                        $courses(['Advanced Building Construction', 'Structural Theory II', 'Site Management', 'Quantity Surveying I', 'Teaching Practice I', 'Research Methods']),
                        $courses(['Building Services', 'Contract Management', 'Quantity Surveying II', 'Professional Practice', 'Teaching Practice II', 'Industrial Training']),
                        $courses(['Advanced Structural Design', 'Environmental Building Studies', 'Project Management', 'Educational Technology', 'Seminar I', 'Building Codes']),
                        $courses(['Reinforced Concrete Design', 'Construction Economics', 'Facility Management', 'Building Inspection', 'Seminar II', 'Research Project I']),
                        $courses(['Smart Building Systems', 'Sustainable Construction', 'Advanced Estimating', 'Construction Law', 'Seminar III', 'Research Project II']),
                        $courses(['Final Year Project', 'Contemporary Construction Issues', 'Leadership in Construction', 'Professional Ethics', 'Entrepreneurship', 'Field Studies'])
                    ),
                ],
            ],

            // ── School of Business & Management Studies ───────────────────────
            'School of Business & Management Studies' => [
                [
                    'name' => 'Department of Accountancy',
                    'about' => '<p>The Department of Accountancy offers comprehensive training in financial reporting, auditing, taxation, and management accounting, equipping graduates with the skills demanded by industry and the public sector.</p>',
                    'hod_name' => 'Dr. Lovinah C. Emelogu',
                    'hod_about' => '<p>Dr. Lovinah C. Emelogu is a seasoned accounting academic from Osisioma Ngwa Local Government Area of Abia State. She is the first female Head of the Department of Accountancy. She holds HND, PGD, MBA, M.Sc and PhD in Accounting.</p>',
                    'adm_requirements' => $ndReqs('Mathematics, Economics, Commerce or Accounting'),
                    'dept_curriculum' => $curriculum(
                        $courses(['Principles of Accounting I', 'Elements of Banking I', 'Business Mathematics', 'Principles of Management I', 'Communication Skills', 'Use of Library']),
                        $courses(['Principles of Accounting II', 'Introduction to Entrepreneurship', 'Business Law', 'Principles of Management II', 'Citizenship Education', 'Information Communication Technology']),
                        $courses(['Financial Accounting I', 'Cost Accounting I', 'Business Finance', 'Auditing I', 'Business Research Methods', 'Company Law']),
                        $courses(['Financial Accounting II', 'Cost Accounting II', 'Business Finance II', 'Auditing II', 'Financial Accounting Package', 'Cash Accounting']),
                        $courses(['Advanced Financial Accounting', 'Management Accounting I', 'Advanced Auditing', 'Taxation I', 'Public Sector Accounting', 'Seminar I']),
                        $courses(['Advanced Financial Accounting II', 'Management Accounting II', 'Financial Reporting', 'Taxation II', 'Managerial Accounting', 'Seminar II']),
                        $courses(['Case Study', 'Accounting Package II', 'Auditing Investigation', 'Advanced Financial Management', 'Advanced Taxation II', 'Public Sector Accounting']),
                        $courses(['Final Year Project', 'Advanced Managerial Accounting', 'Business Communication', 'Contemporary Accounting Issues', 'Professional Ethics', 'Research Project'])
                    ),
                ],
                [
                    'name' => 'Department of Business Administration',
                    'about' => '<p>The Department of Business Administration trains students in organisational management, strategic planning, human resource development, and entrepreneurship for effective corporate leadership.</p>',
                    'hod_name' => 'Mr. Uchenna Mba',
                    'hod_about' => '<p>Mr. Uchenna Mba holds an MBA from Abia State University and is a certified management consultant. He has over 13 years of experience in business education and corporate training.</p>',
                    'adm_requirements' => $ndReqs('Economics, Commerce, Mathematics'),
                    'dept_curriculum' => $curriculum(
                        $courses(['Business Communication I', 'Principles of Management I', 'Economics I', 'Business Mathematics', 'Entrepreneurship I', 'Use of Library']),
                        $courses(['Business Communication II', 'Principles of Management II', 'Economics II', 'Organisational Behaviour', 'Entrepreneurship II', 'Citizenship Education']),
                        $courses(['Human Resource Management I', 'Marketing Management', 'Business Law', 'Quantitative Methods', 'Research Methods', 'Office Management']),
                        $courses(['Human Resource Management II', 'Strategic Management', 'Financial Management', 'Operations Research', 'Business Ethics', 'Industrial Training']),
                        $courses(['Advanced Management Theory', 'International Business', 'Corporate Governance', 'Change Management', 'Seminar I', 'Leadership Studies']),
                        $courses(['Strategic Planning', 'Managerial Decision Making', 'Project Management', 'Advanced HRM', 'Seminar II', 'Research Project I']),
                        $courses(['Corporate Strategy', 'Globalisation and Business', 'Advanced Entrepreneurship', 'Risk Management', 'Seminar III', 'Research Project II']),
                        $courses(['Final Year Project', 'Contemporary Business Issues', 'Executive Leadership', 'Professional Development', 'SME Management', 'Industrial Attachment'])
                    ),
                ],
                [
                    'name' => 'Department of Office Technology & Management',
                    'about' => '<p>The Department of Office Technology and Management trains students in modern office procedures, information management, secretarial practice, and digital communication technologies.</p>',
                    'hod_name' => 'Mrs. Chinwe Okwu',
                    'hod_about' => '<p>Mrs. Chinwe Okwu is a specialist in office management and secretarial administration with an MSc in Information Management. She has 11 years of teaching and administrative experience.</p>',
                    'adm_requirements' => $ndReqs('Commerce, Economics, English Language'),
                    'dept_curriculum' => $curriculum(
                        $courses(['Typewriting/Keyboarding I', 'Office Practice I', 'Business English I', 'Computer Applications I', 'Communication Skills', 'Use of Library']),
                        $courses(['Typewriting/Keyboarding II', 'Office Practice II', 'Business English II', 'Computer Applications II', 'Entrepreneurship', 'Citizenship Education']),
                        $courses(['Shorthand I', 'Records Management', 'Office Administration', 'Word Processing', 'Research Methods', 'Business Law']),
                        $courses(['Shorthand II', 'Database Management', 'Business Communication', 'Spreadsheet Applications', 'Industrial Training', 'Professional Practice']),
                        $courses(['Advanced Shorthand', 'Office Systems Management', 'Document Management', 'Digital Communication', 'Seminar I', 'Leadership Studies']),
                        $courses(['Executive Secretaryship', 'Project Management Software', 'Legal Office Procedures', 'Advanced Database', 'Seminar II', 'Research Project I']),
                        $courses(['Virtual Office Management', 'Advanced Office Technology', 'HR for Office Managers', 'Digital Archiving', 'Seminar III', 'Research Project II']),
                        $courses(['Final Year Project', 'Contemporary Office Issues', 'Professional Ethics', 'Entrepreneurship in OTM', 'Leadership', 'Industrial Attachment'])
                    ),
                ],
                [
                    'name' => 'Department of Marketing',
                    'about' => '<p>The Department of Marketing provides students with a thorough grounding in market research, consumer behaviour, advertising, sales management, and digital marketing strategies.</p>',
                    'hod_name' => 'Dr. Kelechi Alozie',
                    'hod_about' => '<p>Dr. Kelechi Alozie holds a PhD in Marketing and has consulted for several FMCG companies. He has 10 years of combined industry and academic experience and is a member of the Chartered Institute of Marketing Nigeria.</p>',
                    'adm_requirements' => $ndReqs('Economics, Commerce, Mathematics'),
                    'dept_curriculum' => $curriculum(
                        $courses(['Principles of Marketing I', 'Business Mathematics', 'Economics I', 'Communication Skills', 'Entrepreneurship I', 'Use of Library']),
                        $courses(['Principles of Marketing II', 'Consumer Behaviour I', 'Economics II', 'Business Communication', 'Entrepreneurship II', 'Citizenship Education']),
                        $courses(['Marketing Research I', 'Advertising I', 'Sales Management I', 'Product Management', 'Research Methods', 'Business Law']),
                        $courses(['Marketing Research II', 'Advertising II', 'Sales Management II', 'Distribution Management', 'Retail Management', 'Industrial Training']),
                        $courses(['Strategic Marketing', 'Digital Marketing I', 'Brand Management', 'International Marketing', 'Seminar I', 'Marketing Analytics']),
                        $courses(['Advanced Strategic Marketing', 'Digital Marketing II', 'Social Media Marketing', 'Services Marketing', 'Seminar II', 'Research Project I']),
                        $courses(['Marketing Leadership', 'E-Commerce', 'Integrated Marketing Communications', 'Customer Relationship Management', 'Seminar III', 'Research Project II']),
                        $courses(['Final Year Project', 'Contemporary Marketing Issues', 'Marketing Ethics', 'Entrepreneurship in Marketing', 'Professional Development', 'Industrial Attachment'])
                    ),
                ],
            ],

            // ── School of Science & Computer Education ───────────────────────
            'School of Science & Computer Education' => [
                [
                    'name' => 'Department of Computer Science Education',
                    'about' => '<p>The Department of Computer Science Education produces competent ICT educators versed in programming, networking, database administration, and digital pedagogy for secondary and tertiary levels.</p>',
                    'hod_name' => 'Mr. Obiora Nwachukwu',
                    'hod_about' => '<p>Mr. Obiora Nwachukwu holds an MSc in Computer Science and a Postgraduate Diploma in Education. He is a certified Cisco instructor and has 9 years of experience in computing education.</p>',
                    'adm_requirements' => $ndReqs('Mathematics, Physics, Chemistry or Computer Studies'),
                    'dept_curriculum' => $curriculum(
                        $courses(['Introduction to Computer Science', 'Computer Hardware I', 'Programming Fundamentals I', 'Mathematics for Computing', 'Communication Skills', 'Use of Library']),
                        $courses(['Operating Systems I', 'Computer Hardware II', 'Programming Fundamentals II', 'Discrete Mathematics', 'Entrepreneurship', 'Citizenship Education']),
                        $courses(['Data Structures', 'Database Systems I', 'Web Development I', 'Networking I', 'Research Methods', 'Teaching Practice I']),
                        $courses(['Algorithms', 'Database Systems II', 'Web Development II', 'Networking II', 'Teaching Practice II', 'Industrial Training']),
                        $courses(['Software Engineering I', 'Cybersecurity I', 'Mobile App Development', 'Educational Technology', 'Seminar I', 'AI Fundamentals']),
                        $courses(['Software Engineering II', 'Cybersecurity II', 'Cloud Computing', 'Advanced Database', 'Seminar II', 'Research Project I']),
                        $courses(['Machine Learning Basics', 'IoT Systems', 'Advanced Networking', 'System Analysis & Design', 'Seminar III', 'Research Project II']),
                        $courses(['Final Year Project', 'Big Data Analytics', 'Contemporary Computing Issues', 'Professional Ethics', 'Entrepreneurship in ICT', 'Industrial Attachment'])
                    ),
                ],
                [
                    'name' => 'Department of Mathematics Education',
                    'about' => '<p>The Department of Mathematics Education trains capable mathematics teachers grounded in pure and applied mathematics, statistics, and modern pedagogical methods for effective classroom delivery.</p>',
                    'hod_name' => 'Dr. Ifeoma Ugwu',
                    'hod_about' => '<p>Dr. Ifeoma Ugwu holds a PhD in Mathematics Education and has published extensively on problem-solving pedagogy in Nigerian secondary schools. She has 15 years of teaching and research experience.</p>',
                    'adm_requirements' => $ndReqs('Mathematics, Further Mathematics, Physics'),
                    'dept_curriculum' => $curriculum(
                        $courses(['Algebra I', 'Calculus I', 'Statistics I', 'Number Theory', 'Communication Skills', 'Use of Library']),
                        $courses(['Algebra II', 'Calculus II', 'Statistics II', 'Discrete Mathematics', 'Entrepreneurship', 'Citizenship Education']),
                        $courses(['Real Analysis I', 'Differential Equations I', 'Probability Theory', 'Research Methods', 'Teaching Practice I', 'Logic and Sets']),
                        $courses(['Real Analysis II', 'Differential Equations II', 'Linear Algebra', 'Numerical Methods', 'Teaching Practice II', 'Mathematical Modelling I']),
                        $courses(['Abstract Algebra', 'Complex Analysis', 'Mathematical Statistics', 'Educational Psychology', 'Seminar I', 'Topology I']),
                        $courses(['Functional Analysis', 'Operations Research I', 'Regression Analysis', 'Curriculum Development', 'Seminar II', 'Research Project I']),
                        $courses(['Advanced Applied Mathematics', 'Operations Research II', 'Mathematical Modelling II', 'Assessment in Mathematics', 'Seminar III', 'Research Project II']),
                        $courses(['Final Year Project', 'Contemporary Issues in Math Education', 'Professional Ethics', 'Entrepreneurship', 'Leadership', 'Industrial Attachment'])
                    ),
                ],
                [
                    'name' => 'Department of Physics Education',
                    'about' => '<p>The Department of Physics Education combines theoretical physics with science pedagogy, producing graduates who can effectively teach physics at secondary and post-secondary levels while inspiring scientific curiosity.</p>',
                    'hod_name' => 'Dr. Ikenna Okafor',
                    'hod_about' => '<p>Dr. Ikenna Okafor holds a PhD in Physics Education with a specialisation in nuclear physics pedagogy. He has co-authored two physics textbooks widely used in Nigerian secondary schools.</p>',
                    'adm_requirements' => $ndReqs('Physics, Mathematics, Chemistry'),
                    'dept_curriculum' => $curriculum(
                        $courses(['Mechanics I', 'Electricity & Magnetism I', 'Laboratory Physics I', 'Mathematics for Physics', 'Communication Skills', 'Use of Library']),
                        $courses(['Mechanics II', 'Electricity & Magnetism II', 'Laboratory Physics II', 'Thermal Physics', 'Entrepreneurship', 'Citizenship Education']),
                        $courses(['Optics I', 'Modern Physics I', 'Electronics I', 'Research Methods', 'Teaching Practice I', 'Mathematical Physics I']),
                        $courses(['Optics II', 'Modern Physics II', 'Electronics II', 'Atomic Physics', 'Teaching Practice II', 'Mathematical Physics II']),
                        $courses(['Quantum Mechanics I', 'Nuclear Physics', 'Solid State Physics', 'Educational Technology', 'Seminar I', 'Electrodynamics']),
                        $courses(['Quantum Mechanics II', 'Astrophysics', 'Advanced Laboratory', 'Physics Curriculum Studies', 'Seminar II', 'Research Project I']),
                        $courses(['Statistical Mechanics', 'Plasma Physics', 'Environmental Physics', 'Advanced Nuclear Physics', 'Seminar III', 'Research Project II']),
                        $courses(['Final Year Project', 'Contemporary Physics Issues', 'Professional Ethics', 'Renewable Energy Physics', 'Leadership', 'Industrial Attachment'])
                    ),
                ],
                [
                    'name' => 'Department of Biology Education',
                    'about' => '<p>The Department of Biology Education trains biology teachers with strong foundations in the life sciences, ecology, genetics, and modern biotechnology, emphasising laboratory skills and field study competencies.</p>',
                    'hod_name' => 'Dr. Nnenna Obi',
                    'hod_about' => '<p>Dr. Nnenna Obi holds a PhD in Biology Education and specialises in environmental science curriculum development. She has conducted field research in the mangrove ecosystems of the Niger Delta.</p>',
                    'adm_requirements' => $ndReqs('Biology, Chemistry, Mathematics'),
                    'dept_curriculum' => $curriculum(
                        $courses(['Cell Biology', 'Botany I', 'Zoology I', 'Ecology I', 'Communication Skills', 'Use of Library']),
                        $courses(['Genetics I', 'Botany II', 'Zoology II', 'Ecology II', 'Entrepreneurship', 'Citizenship Education']),
                        $courses(['Microbiology I', 'Plant Physiology', 'Animal Physiology', 'Research Methods', 'Teaching Practice I', 'Biochemistry I']),
                        $courses(['Microbiology II', 'Molecular Biology', 'Evolution', 'Biochemistry II', 'Teaching Practice II', 'Environmental Biology']),
                        $courses(['Immunology', 'Developmental Biology', 'Biotechnology I', 'Educational Technology', 'Seminar I', 'Conservation Biology']),
                        $courses(['Advanced Genetics', 'Biotechnology II', 'Marine Biology', 'Biology Curriculum', 'Seminar II', 'Research Project I']),
                        $courses(['Genomics', 'Parasitology', 'Advanced Ecology', 'Bioinformatics', 'Seminar III', 'Research Project II']),
                        $courses(['Final Year Project', 'Contemporary Issues in Biology', 'Professional Ethics', 'Environmental Management', 'Leadership', 'Industrial Attachment'])
                    ),
                ],
                [
                    'name' => 'Department of Chemistry Education',
                    'about' => '<p>The Department of Chemistry Education equips students with expertise in inorganic, organic, and physical chemistry alongside effective science teaching methodologies for secondary and tertiary institution contexts.</p>',
                    'hod_name' => 'Dr. Celestine Agu',
                    'hod_about' => '<p>Dr. Celestine Agu holds a PhD in Industrial Chemistry and a Postgraduate Diploma in Education. He has 12 years of research experience in polymer chemistry and chemical education reform.</p>',
                    'adm_requirements' => $ndReqs('Chemistry, Mathematics, Physics or Biology'),
                    'dept_curriculum' => $curriculum(
                        $courses(['General Chemistry I', 'Inorganic Chemistry I', 'Laboratory Chemistry I', 'Mathematics for Science', 'Communication Skills', 'Use of Library']),
                        $courses(['General Chemistry II', 'Inorganic Chemistry II', 'Laboratory Chemistry II', 'Physical Chemistry I', 'Entrepreneurship', 'Citizenship Education']),
                        $courses(['Organic Chemistry I', 'Physical Chemistry II', 'Analytical Chemistry I', 'Research Methods', 'Teaching Practice I', 'Thermodynamics']),
                        $courses(['Organic Chemistry II', 'Analytical Chemistry II', 'Industrial Chemistry', 'Environmental Chemistry', 'Teaching Practice II', 'Industrial Training']),
                        $courses(['Advanced Organic Chemistry', 'Spectroscopy', 'Polymer Chemistry', 'Educational Technology', 'Seminar I', 'Biochemistry']),
                        $courses(['Advanced Inorganic Chemistry', 'Electrochemistry', 'Chemical Kinetics', 'Chemistry Curriculum', 'Seminar II', 'Research Project I']),
                        $courses(['Computational Chemistry', 'Green Chemistry', 'Advanced Analytical Methods', 'Safety in Chemical Labs', 'Seminar III', 'Research Project II']),
                        $courses(['Final Year Project', 'Contemporary Chemistry Issues', 'Professional Ethics', 'Nanochemistry', 'Leadership', 'Industrial Attachment'])
                    ),
                ],
            ],

            // ── School of Languages & General Studies ────────────────────────
            'School of Languages & General Studies' => [
                [
                    'name' => 'Department of English Language Education',
                    'about' => '<p>The Department of English Language Education trains skilled English language teachers with expertise in linguistics, literature, composition, and communicative language teaching methodologies.</p>',
                    'hod_name' => 'Dr. Nkemdirim Okonkwo',
                    'hod_about' => '<p>Dr. Nkemdirim Okonkwo holds a PhD in Applied Linguistics and has authored textbooks on communicative English for secondary school use. He has 14 years of teaching experience at tertiary level.</p>',
                    'adm_requirements' => $ndReqs('English Language, Literature in English, Any Social Science'),
                    'dept_curriculum' => $curriculum(
                        $courses(['Introduction to Linguistics', 'Written Communication I', 'Literature in English I', 'Phonetics and Phonology', 'Communication Skills', 'Use of Library']),
                        $courses(['Morphology & Syntax I', 'Written Communication II', 'Literature in English II', 'Oral Communication', 'Entrepreneurship', 'Citizenship Education']),
                        $courses(['Sociolinguistics', 'Advanced Composition', 'African Literature', 'Research Methods', 'Teaching Practice I', 'Discourse Analysis']),
                        $courses(['Psycholinguistics', 'Technical Writing', 'World Literature', 'Language Assessment', 'Teaching Practice II', 'Stylistics']),
                        $courses(['Language Acquisition', 'Advanced Syntax', 'Drama', 'Educational Technology', 'Seminar I', 'Pragmatics']),
                        $courses(['Cognitive Linguistics', 'Second Language Teaching', 'Creative Writing', 'English Curriculum', 'Seminar II', 'Research Project I']),
                        $courses(['Corpus Linguistics', 'Advanced Literature', 'Language Policy', 'Assessment in English Education', 'Seminar III', 'Research Project II']),
                        $courses(['Final Year Project', 'Contemporary Linguistics', 'Professional Ethics', 'Media Language', 'Leadership', 'Industrial Attachment'])
                    ),
                ],
                [
                    'name' => 'Department of French Education',
                    'about' => '<p>The Department of French Education trains students in the French language, Francophone literature, and cultural studies, equipping them to teach French effectively in Nigerian secondary schools.</p>',
                    'hod_name' => 'Mr. Chukwudi Opara',
                    'hod_about' => '<p>Mr. Chukwudi Opara holds an MA in French and Francophone Studies from the University of Ibadan. He is a DELF examiner and has 10 years of experience teaching French language and culture.</p>',
                    'adm_requirements' => $ndReqs('French, English Language, Any Social Science or Art'),
                    'dept_curriculum' => $curriculum(
                        $courses(['French Grammar I', 'French Phonetics', 'Oral French I', 'Introduction to Francophone Literature', 'Communication Skills', 'Use of Library']),
                        $courses(['French Grammar II', 'Written French I', 'Oral French II', 'Francophone Culture I', 'Entrepreneurship', 'Citizenship Education']),
                        $courses(['Advanced French Grammar', 'Written French II', 'Francophone Literature I', 'Research Methods', 'Teaching Practice I', 'French Civilization']),
                        $courses(['Translation I', 'French Composition', 'Francophone Literature II', 'Language Teaching Methods', 'Teaching Practice II', 'French Cinema']),
                        $courses(['Translation II', 'Advanced Oral French', 'Contemporary Francophone Issues', 'Educational Technology', 'Seminar I', 'French Linguistics']),
                        $courses(['Interpretation', 'Advanced Written French', 'French Curriculum Development', 'DELF/DALF Preparation', 'Seminar II', 'Research Project I']),
                        $courses(['Advanced Translation', 'French for Specific Purposes', 'French Language Policy in Africa', 'Advanced Francophone Studies', 'Seminar III', 'Research Project II']),
                        $courses(['Final Year Project', 'Contemporary French Language Issues', 'Professional Ethics', 'French Educational Media', 'Leadership', 'Industrial Attachment'])
                    ),
                ],
                [
                    'name' => 'Department of Igbo Language Education',
                    'about' => '<p>The Department of Igbo Language Education promotes the teaching, study, and preservation of the Igbo language and its rich cultural heritage, training educators to deliver Igbo language instruction with confidence and authenticity.</p>',
                    'hod_name' => 'Dr. Adaobi Nwankpa',
                    'hod_about' => '<p>Dr. Adaobi Nwankpa holds a PhD in Igbo Language and Linguistics. She is a prolific writer of Igbo educational materials and has championed indigenous language revitalisation programmes in Abia State.</p>',
                    'adm_requirements' => $ndReqs('Igbo Language, English Language, Any Humanities or Social Science'),
                    'dept_curriculum' => $curriculum(
                        $courses(['Igbo Phonology I', 'Igbo Grammar I', 'Oral Igbo I', 'Introduction to Igbo Literature', 'Communication Skills', 'Use of Library']),
                        $courses(['Igbo Phonology II', 'Igbo Grammar II', 'Oral Igbo II', 'Igbo Oral Tradition', 'Entrepreneurship', 'Citizenship Education']),
                        $courses(['Igbo Morphology', 'Igbo Written Prose', 'Igbo Poetry', 'Research Methods', 'Teaching Practice I', 'Igbo Sociolinguistics']),
                        $courses(['Igbo Syntax', 'Igbo Drama', 'Igbo Folklore', 'Language Assessment', 'Teaching Practice II', 'Igbo Translation I']),
                        $courses(['Advanced Igbo Grammar', 'Igbo Literature in Translation', 'Igbo Curriculum Development', 'Educational Technology', 'Seminar I', 'Igbo Lexicography']),
                        $courses(['Comparative Igbo Linguistics', 'Advanced Igbo Prose', 'Igbo Language Policy', 'Igbo Translation II', 'Seminar II', 'Research Project I']),
                        $courses(['Historical Linguistics', 'Igbo Dialectology', 'Contemporary Igbo Issues', 'Advanced Translation', 'Seminar III', 'Research Project II']),
                        $courses(['Final Year Project', 'Igbo Language and Technology', 'Professional Ethics', 'Igbo Media Studies', 'Leadership', 'Industrial Attachment'])
                    ),
                ],
                [
                    'name' => 'Department of Social Studies Education',
                    'about' => '<p>The Department of Social Studies Education prepares teachers to deliver integrated social studies instruction, fostering civic values, cultural awareness, and critical thinking in learners at primary and junior secondary levels.</p>',
                    'hod_name' => 'Mr. Sylvester Onuoha',
                    'hod_about' => '<p>Mr. Sylvester Onuoha holds an MEd in Social Studies Education and has been involved in curriculum review for basic education in Abia State. He has 12 years of teaching experience.</p>',
                    'adm_requirements' => $ndReqs('Social Studies, Government, History or Geography'),
                    'dept_curriculum' => $curriculum(
                        $courses(['Introduction to Social Studies', 'Principles of Sociology', 'Nigerian History I', 'Geography of Nigeria', 'Communication Skills', 'Use of Library']),
                        $courses(['Social Studies Curriculum', 'Civic Education', 'Nigerian History II', 'Cultural Studies', 'Entrepreneurship', 'Citizenship Education']),
                        $courses(['Human Geography', 'Contemporary Social Issues', 'Conflict Resolution', 'Research Methods', 'Teaching Practice I', 'Environmental Studies']),
                        $courses(['Political Science Basics', 'Development Studies', 'African Studies', 'Language of Instruction', 'Teaching Practice II', 'Industrial Training']),
                        $courses(['Advanced Social Studies Theory', 'Peace Education', 'Gender Studies', 'Educational Technology', 'Seminar I', 'Community Development']),
                        $courses(['Multicultural Education', 'Human Rights Education', 'Social Studies Assessment', 'Curriculum Evaluation', 'Seminar II', 'Research Project I']),
                        $courses(['Globalisation and Society', 'Sustainable Development', 'Advanced Civics', 'Policy in Social Education', 'Seminar III', 'Research Project II']),
                        $courses(['Final Year Project', 'Contemporary Social Issues', 'Professional Ethics', 'Leadership', 'Entrepreneurship', 'Industrial Attachment'])
                    ),
                ],
            ],

            // ── School of Social Sciences & Humanities ────────────────────────
            'School of Social Sciences & Humanities' => [
                [
                    'name' => 'Department of Economics Education',
                    'about' => '<p>The Department of Economics Education trains students in macro and microeconomic theory, econometrics, and economic pedagogy, equipping them to be effective economics educators and policy analysts.</p>',
                    'hod_name' => 'Dr. Azubuike Onwumere',
                    'hod_about' => '<p>Dr. Azubuike Onwumere holds a PhD in Economics from the University of Nigeria. His research interests include monetary policy transmission and economic education reform at the tertiary level.</p>',
                    'adm_requirements' => $ndReqs('Economics, Mathematics, Commerce or Geography'),
                    'dept_curriculum' => $curriculum(
                        $courses(['Principles of Economics I', 'Mathematics for Economics', 'Statistics I', 'Business Communication', 'Communication Skills', 'Use of Library']),
                        $courses(['Principles of Economics II', 'Introduction to Econometrics', 'Statistics II', 'History of Economic Thought', 'Entrepreneurship', 'Citizenship Education']),
                        $courses(['Microeconomics I', 'Macroeconomics I', 'Econometrics I', 'Research Methods', 'Teaching Practice I', 'Development Economics']),
                        $courses(['Microeconomics II', 'Macroeconomics II', 'Econometrics II', 'International Trade', 'Teaching Practice II', 'Public Finance']),
                        $courses(['Advanced Microeconomics', 'Monetary Economics', 'Labour Economics', 'Educational Technology', 'Seminar I', 'Environmental Economics']),
                        $courses(['Advanced Macroeconomics', 'Financial Economics', 'Agricultural Economics', 'Curriculum Development', 'Seminar II', 'Research Project I']),
                        $courses(['Industrial Economics', 'Economics of Education', 'Advanced Econometrics', 'Policy Analysis', 'Seminar III', 'Research Project II']),
                        $courses(['Final Year Project', 'Contemporary Economic Issues', 'Professional Ethics', 'Entrepreneurship Economics', 'Leadership', 'Industrial Attachment'])
                    ),
                ],
                [
                    'name' => 'Department of Political Science Education',
                    'about' => '<p>The Department of Political Science Education prepares students to teach government and political science, covering political theory, comparative politics, Nigerian politics, and international relations.</p>',
                    'hod_name' => 'Dr. Ogechukwu Mbah',
                    'hod_about' => '<p>Dr. Ogechukwu Mbah holds a PhD in Political Science from the University of Lagos. She specialises in democratic governance, election studies, and civic education, with over 11 years of teaching experience.</p>',
                    'adm_requirements' => $ndReqs('Government, History, Economics or Geography'),
                    'dept_curriculum' => $curriculum(
                        $courses(['Introduction to Political Science', 'Nigerian Government I', 'Political Thought I', 'Introduction to International Relations', 'Communication Skills', 'Use of Library']),
                        $courses(['Comparative Politics I', 'Nigerian Government II', 'Political Thought II', 'Diplomacy Basics', 'Entrepreneurship', 'Citizenship Education']),
                        $courses(['Political Parties', 'African Politics', 'Public Administration I', 'Research Methods', 'Teaching Practice I', 'Federalism']),
                        $courses(['Electoral Studies', 'Comparative Government', 'Public Administration II', 'Constitutional Law', 'Teaching Practice II', 'Industrial Training']),
                        $courses(['Advanced Political Theory', 'International Security', 'Nigerian Foreign Policy', 'Educational Technology', 'Seminar I', 'Human Rights Law']),
                        $courses(['Democratic Governance', 'Peace and Conflict Studies', 'Development Administration', 'Curriculum Studies', 'Seminar II', 'Research Project I']),
                        $courses(['Geopolitics', 'Electoral Management', 'Advanced Public Policy', 'Political Economy', 'Seminar III', 'Research Project II']),
                        $courses(['Final Year Project', 'Contemporary Political Issues', 'Professional Ethics', 'Civic Education Methods', 'Leadership', 'Industrial Attachment'])
                    ),
                ],
                [
                    'name' => 'Department of Geography Education',
                    'about' => '<p>The Department of Geography Education offers a rigorous programme in physical and human geography, cartography, GIS, and geographic pedagogy, preparing students to inspire spatial thinking in learners.</p>',
                    'hod_name' => 'Mr. Emeka Dike',
                    'hod_about' => '<p>Mr. Emeka Dike holds an MSc in Environmental Geography and is a certified GIS practitioner. He has contributed to environmental impact assessment projects in South-East Nigeria and has 9 years of academic experience.</p>',
                    'adm_requirements' => $ndReqs('Geography, Mathematics, Biology or Physics'),
                    'dept_curriculum' => $curriculum(
                        $courses(['Physical Geography I', 'Human Geography I', 'Cartography I', 'Introduction to GIS', 'Communication Skills', 'Use of Library']),
                        $courses(['Physical Geography II', 'Human Geography II', 'Cartography II', 'Remote Sensing Basics', 'Entrepreneurship', 'Citizenship Education']),
                        $courses(['Climatology', 'Population Geography', 'GIS Applications', 'Research Methods', 'Teaching Practice I', 'Geomorphology']),
                        $courses(['Hydrology', 'Urban Geography', 'Field Techniques', 'Environmental Studies', 'Teaching Practice II', 'Economic Geography']),
                        $courses(['Advanced Climatology', 'Advanced GIS', 'Agricultural Geography', 'Educational Technology', 'Seminar I', 'Biogeography']),
                        $courses(['Coastal Geography', 'Transport Geography', 'Advanced Remote Sensing', 'Geography Curriculum', 'Seminar II', 'Research Project I']),
                        $courses(['Environmental Management', 'Tourism Geography', 'Advanced Geomorphology', 'Natural Disaster Studies', 'Seminar III', 'Research Project II']),
                        $courses(['Final Year Project', 'Contemporary Geographic Issues', 'Professional Ethics', 'Geography of Nigeria', 'Leadership', 'Industrial Attachment'])
                    ),
                ],
                [
                    'name' => 'Department of History Education',
                    'about' => '<p>The Department of History Education cultivates a deep understanding of African, Nigerian, and world history in students, equipping them to teach history with critical rigour and cultural sensitivity.</p>',
                    'hod_name' => 'Dr. Uchenna Amaefule',
                    'hod_about' => '<p>Dr. Uchenna Amaefule holds a PhD in African History from the University of Ibadan. His research focuses on pre-colonial Igbo societies, oral history, and the history of education in South-East Nigeria.</p>',
                    'adm_requirements' => $ndReqs('History, Government, English Language or Any Social Science'),
                    'dept_curriculum' => $curriculum(
                        $courses(['Introduction to History', 'Pre-Colonial African History', 'Nigerian History I', 'Historical Methods I', 'Communication Skills', 'Use of Library']),
                        $courses(['Ancient World History', 'Colonial African History', 'Nigerian History II', 'Historical Methods II', 'Entrepreneurship', 'Citizenship Education']),
                        $courses(['European History', 'Post-Colonial Africa', 'Abia State History', 'Research Methods', 'Teaching Practice I', 'Historiography I']),
                        $courses(['American History', 'Nigerian Political History', 'Economic History of Nigeria', 'Historiography II', 'Teaching Practice II', 'Industrial Training']),
                        $courses(['History of Education in Nigeria', 'Islamic History', 'World Wars', 'Educational Technology', 'Seminar I', 'Oral History']),
                        $courses(['Contemporary African History', 'Cold War Studies', 'Social History', 'History Curriculum', 'Seminar II', 'Research Project I']),
                        $courses(['Digital History', 'Gender in History', 'Environmental History', 'Advanced Historiography', 'Seminar III', 'Research Project II']),
                        $courses(['Final Year Project', 'Contemporary Historical Issues', 'Professional Ethics', 'Public History', 'Leadership', 'Industrial Attachment'])
                    ),
                ],
            ],
        ];

        foreach ($departments as $collegeName => $deptList) {
            $college = College::where('name', $collegeName)->first();

            if (! $college) {
                continue;
            }

            // firstOrCreate keeps this safe to run on every deploy.
            foreach ($deptList as $dept) {
                Department::firstOrCreate(
                    ['slug' => Str::slug($dept['name'])],
                    [
                        'college_id' => $college->id,
                        'name' => $dept['name'],
                        'about' => $dept['about'],
                        'hod_name' => $dept['hod_name'],
                        'hod_about' => $dept['hod_about'],
                        'adm_requirements' => $dept['adm_requirements'],
                        'dept_curriculum' => $dept['dept_curriculum'],
                    ]
                );
            }
        }
    }
}
