<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Course;
use App\Models\Module;
use App\Models\Lesson;
use App\Models\Category;
use App\Models\Payment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Permissions
        $permissions = [
            'manage-courses',
            'manage-users',
            'manage-categories',
            'manage-payments',
            'view-reports',
        ];

        foreach ($permissions as $p) {
            Permission::findOrCreate($p);
        }

        // 2. Create Roles
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $teacherRole = Role::firstOrCreate(['name' => 'teacher']);
        $studentRole = Role::firstOrCreate(['name' => 'student']);

        // Assign all permissions to admin
        $adminRole->syncPermissions(Permission::all());
        $teacherRole->syncPermissions(['manage-courses']);

        // 3. Create Categories
        $categories = [
            ['name' => 'Web Development', 'slug' => 'web-development'],
            ['name' => 'UI/UX Design', 'slug' => 'ui-ux-design'],
            ['name' => 'Mobile Apps', 'slug' => 'mobile-apps'],
            ['name' => 'Data Science', 'slug' => 'data-science'],
            ['name' => 'Cyber Security', 'slug' => 'cyber-security'],
            ['name' => 'Cloud Computing', 'slug' => 'cloud-computing'],
        ];

        $catModels = [];
        foreach ($categories as $cat) {
            $catModels[] = Category::firstOrCreate(['slug' => $cat['slug']], ['name' => $cat['name']]);
        }

        // 4. Create Admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@lms.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );
        $admin->syncRoles([$adminRole]);

        // 5. Create Teachers
        $teachers = [];
        $teacherData = [
            ['name' => 'Alex Richards', 'email' => 'alex@teacher.com'],
            ['name' => 'Sarah Johnson', 'email' => 'sarah@teacher.com'],
            ['name' => 'Michael Chen', 'email' => 'michael@teacher.com'],
        ];

        foreach ($teacherData as $data) {
            $teacher = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => bcrypt('password'),
                    'email_verified_at' => now(),
                ]
            );
            $teacher->syncRoles([$teacherRole]);
            $teachers[] = $teacher;
        }

        // 6. Create Students
        $students = [];
        for ($i = 1; $i <= 10; $i++) {
            $student = User::firstOrCreate(
                ['email' => "student$i@example.com"],
                [
                    'name' => "Student $i",
                    'password' => bcrypt('password'),
                ]
            );
            $student->syncRoles([$studentRole]);
            $students[] = $student;
        }

        // 7. Create Detailed Courses
        $courseData = [
            [
                'teacher' => $teachers[0],
                'title' => 'Full-Stack Web Development BootCamp',
                'description' => 'Learn everything from HTML/CSS to Laravel and Vue.js in this comprehensive bootcamp designed for beginners.',
                'price' => 99.99,
                'category_id' => $catModels[0]->id,
                'image_file' => 'web_dev.png',
                'modules' => [
                    [
                        'title' => 'The Fundamentals',
                        'heading' => 'Build Your Foundation in Web Development',
                        'description' => 'Start your journey with HTML5 and CSS3. Learn semantic markup, responsive design with Flexbox and Grid, and modern CSS techniques that will serve as the foundation for all your future web projects.',
                        'price' => 0,
                        'study_hours' => 8,
                        'lessons' => ['HTML5 & Semantic Grid', 'CSS3 Layouts with Flexbox', 'Responsive Design Principles']
                    ],
                    [
                        'title' => 'PHP & Laravel Core',
                        'heading' => 'Master Backend Development with Laravel',
                        'description' => 'Dive deep into PHP and Laravel framework. Build robust backend systems with routing, controllers, Eloquent ORM, and database migrations. Perfect for creating scalable web applications.',
                        'price' => 29.99,
                        'study_hours' => 12,
                        'lessons' => ['Routing & Controllers', 'Database & Migrations', 'Eloquent Relationships', 'Authentication & Authorization']
                    ],
                    [
                        'title' => 'Frontend with Vue.js',
                        'heading' => 'Create Dynamic User Interfaces',
                        'description' => 'Learn modern JavaScript framework Vue.js. Build interactive single-page applications with component architecture, state management using Vuex, and seamless API integration.',
                        'price' => 19.99,
                        'study_hours' => 10,
                        'lessons' => ['Component Architecture', 'State Management', 'Vue Router & Navigation']
                    ],
                ]
            ],
            [
                'teacher' => $teachers[1],
                'title' => 'Advanced UI Design System',
                'description' => 'Master Figma and create high-end design systems that developers will love. Focused on premium dark-mode aesthetics.',
                'price' => 49.00,
                'category_id' => $catModels[1]->id,
                'image_file' => 'ui_design.png',
                'modules' => [
                    [
                        'title' => 'Visual Hierarchy',
                        'heading' => 'Design with Purpose and Clarity',
                        'description' => 'Master the art of visual hierarchy through typography, spacing, and color theory. Learn to create interfaces that guide users naturally through content with professional dark-mode aesthetics.',
                        'price' => 15.00,
                        'study_hours' => 6,
                        'lessons' => ['Typography & Spacing', 'Color Theory for Dark Mode', 'Layout Composition']
                    ],
                    [
                        'title' => 'Figma Pro Techniques',
                        'heading' => 'Professional Design Workflow',
                        'description' => 'Unlock advanced Figma features including Auto-Layout, design variables, and component systems. Build scalable design systems that maintain consistency across large projects.',
                        'price' => 20.00,
                        'study_hours' => 8,
                        'lessons' => ['Auto-Layout Masterclass', 'Variables & Tokens', 'Component Libraries']
                    ],
                ]
            ],
            [
                'teacher' => $teachers[2],
                'title' => 'Python for Data Science',
                'description' => 'Practical Python course focusing on Numpy, Pandas, and Matplotlib for real-world data analysis.',
                'price' => 0,
                'category_id' => $catModels[3]->id,
                'image_file' => 'python_ds.png',
                'modules' => [
                    [
                        'title' => 'Python Essentials',
                        'heading' => 'Programming Fundamentals for Data Science',
                        'description' => 'Build a solid Python foundation with data types, structures, and functional programming concepts. Essential skills for any aspiring data scientist.',
                        'price' => 0,
                        'study_hours' => 5,
                        'lessons' => ['Data Types & Structures', 'Functional Programming', 'List Comprehensions']
                    ],
                    [
                        'title' => 'Data Analysis',
                        'heading' => 'Transform Data into Insights',
                        'description' => 'Master Pandas for data manipulation and Seaborn for stunning visualizations. Learn to clean, analyze, and present data like a professional data scientist.',
                        'price' => 0,
                        'study_hours' => 7,
                        'lessons' => ['Pandas DataFrames', 'Visualization with Seaborn', 'Statistical Analysis']
                    ],
                ]
            ],
            [
                'teacher' => $teachers[0],
                'title' => 'Ethical Hacking 101',
                'description' => 'Understand the basics of network security and how to protect systems from common vulnerabilities.',
                'price' => 120.00,
                'category_id' => $catModels[4]->id,
                'image_file' => 'ethical_hacking.png',
                'modules' => [
                    [
                        'title' => 'Networking Basics',
                        'heading' => 'Understanding Network Infrastructure',
                        'description' => 'Learn the fundamentals of networking including TCP/IP protocol suite, network analysis with Wireshark, and how data flows across the internet.',
                        'price' => 0,
                        'study_hours' => 6,
                        'lessons' => ['TCP/IP Protocol Suite', 'Wireshark Analysis', 'Network Topologies']
                    ],
                    [
                        'title' => 'OWASP Top 10',
                        'heading' => 'Critical Web Application Security Risks',
                        'description' => 'Deep dive into the OWASP Top 10 vulnerabilities. Learn to identify and prevent SQL injection, XSS attacks, and other critical security flaws in web applications.',
                        'price' => 45.00,
                        'study_hours' => 10,
                        'lessons' => ['SQL Injection', 'Cross Site Scripting (XSS)', 'Security Best Practices']
                    ],
                ]
            ]
        ];

        foreach ($courseData as $c) {
            $course = $c['teacher']->courses()->updateOrCreate(
                ['slug' => Str::slug($c['title'])],
                [
                    'title' => $c['title'],
                    'description' => $c['description'],
                    'price' => $c['price'],
                    'category_id' => $c['category_id'],
                    'is_published' => true,
                ]
            );

            // Seed Image
            if (isset($c['image_file'])) {
                $imagePath = public_path('course_images/' . $c['image_file']);
                if (file_exists($imagePath)) {
                    $course->clearMediaCollection('thumbnails');
                    $course->addMedia($imagePath)
                           ->preservingOriginal()
                           ->toMediaCollection('thumbnails');
                }
            }

            foreach ($c['modules'] as $mIndex => $m) {
                $module = $course->modules()->updateOrCreate(
                    ['title' => $m['title']],
                    [
                        'heading' => $m['heading'] ?? null,
                        'description' => $m['description'] ?? "Deep dive into {$m['title']}.",
                        'price' => $m['price'],
                        'study_hours' => $m['study_hours'] ?? 0,
                        'sort_order' => $mIndex,
                    ]
                );

                // Attach demo PDFs to specific modules
                $pdfMap = [
                    'The Fundamentals' => 'html_css_fundamentals.pdf',
                    'PHP & Laravel Core' => 'laravel_backend.pdf',
                    'Frontend with Vue.js' => 'vuejs_frontend.pdf',
                ];

                if (isset($pdfMap[$m['title']])) {
                    $pdfPath = public_path('demo_pdfs/' . $pdfMap[$m['title']]);
                    if (file_exists($pdfPath)) {
                        $module->clearMediaCollection('module_pdfs');
                        $module->addMedia($pdfPath)
                               ->preservingOriginal()
                               ->toMediaCollection('module_pdfs');
                    }
                }

                foreach ($m['lessons'] as $lIndex => $lTitle) {
                    $module->lessons()->updateOrCreate(
                        ['slug' => Str::slug($course->title . " " . $module->title . " " . $lTitle)],
                        [
                            'title' => $lTitle,
                            'description' => "This lesson covers the essential concepts of {$lTitle}.",
                            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                            'sort_order' => $lIndex,
                            'is_preview' => ($lIndex == 0),
                        ]
                    );
                }
            }
        }

        // 8. Demo Enrollments & Payments
        // Student 1: Enrolled in Full Course (Paid)
        $course1 = Course::first();
        Payment::create([
            'user_id' => $students[0]->id,
            'course_id' => $course1->id,
            'amount' => $course1->price,
            'payment_method' => 'online',
            'payment_status' => 'approved',
            'transaction_id' => 'DEMO-' . strtoupper(Str::random(10)),
        ]);
        $students[0]->enrolledCourses()->syncWithoutDetaching([$course1->id]);

        // Student 2: Enrolled in Free Course
        $freeCourse = Course::where('price', 0)->first();
        $students[1]->enrolledCourses()->syncWithoutDetaching([$freeCourse->id]);

        // Student 3: Enrolled in just one Module of Course 1
        $module2 = $course1->modules()->skip(1)->first();
        Payment::create([
            'user_id' => $students[2]->id,
            'course_id' => $course1->id,
            'module_id' => $module2->id,
            'amount' => $module2->price,
            'payment_method' => 'online',
            'payment_status' => 'approved',
            'transaction_id' => 'MOD-' . strtoupper(Str::random(10)),
        ]);
        $students[2]->enrolledModules()->syncWithoutDetaching([$module2->id => ['course_id' => $course1->id]]);

        // Student 4: Pending Payment
        Payment::create([
            'user_id' => $students[3]->id,
            'course_id' => $course1->id,
            'amount' => $course1->price,
            'payment_method' => 'cash',
            'payment_status' => 'pending',
        ]);
    }
}
