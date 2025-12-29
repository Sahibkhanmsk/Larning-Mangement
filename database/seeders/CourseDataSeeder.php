<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Course;
use App\Models\Module;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\File;

class CourseDataSeeder extends Seeder
{
    public function run(): void
    {
        // Get teachers and categories
        $teachers = User::role('teacher')->get();
        if ($teachers->isEmpty()) {
            $this->command->error('No teachers found. Please run the main seeder first.');
            return;
        }

        $categories = Category::all();
        if ($categories->isEmpty()) {
            $this->command->error('No categories found. Please run the main seeder first.');
            return;
        }

        $courseData = [
            [
                'title' => 'Full-Stack Web Development BootCamp',
                'description' => 'Master web development from scratch! Learn HTML, CSS, JavaScript, PHP, Laravel, and Vue.js. Build real-world projects and become a professional full-stack developer.',
                'price' => 99.99,
                'category' => 'web-development',
                'image_url' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=800&h=600&fit=crop',
                'modules' => [
                    [
                        'title' => 'The Fundamentals',
                        'heading' => 'Build Your Foundation in Web Development',
                        'description' => 'Start your journey with HTML5 and CSS3. Learn semantic markup, responsive design with Flexbox and Grid, and modern CSS techniques.',
                        'price' => 15.99,
                        'study_hours' => 8,
                        'lessons' => ['HTML5 & Semantic Markup', 'CSS3 Layouts with Flexbox', 'CSS Grid Mastery', 'Responsive Design Principles']
                    ],
                    [
                        'title' => 'JavaScript Essentials',
                        'heading' => 'Master Modern JavaScript',
                        'description' => 'Learn ES6+ features, DOM manipulation, async programming, and modern JavaScript patterns used in real-world applications.',
                        'price' => 24.99,
                        'study_hours' => 10,
                        'lessons' => ['ES6+ Features', 'DOM Manipulation', 'Async/Await & Promises', 'JavaScript Design Patterns']
                    ],
                    [
                        'title' => 'PHP & Laravel Core',
                        'heading' => 'Master Backend Development',
                        'description' => 'Build robust backend systems with Laravel. Learn routing, Eloquent ORM, authentication, and API development.',
                        'price' => 29.99,
                        'study_hours' => 12,
                        'lessons' => ['PHP Fundamentals', 'Laravel Routing & Controllers', 'Database & Eloquent ORM', 'Authentication & Authorization']
                    ],
                    [
                        'title' => 'Frontend with Vue.js',
                        'heading' => 'Create Dynamic User Interfaces',
                        'description' => 'Build interactive SPAs with Vue.js. Master components, state management, routing, and API integration.',
                        'price' => 19.99,
                        'study_hours' => 10,
                        'lessons' => ['Vue.js Basics', 'Component Architecture', 'Vuex State Management', 'Vue Router & Navigation']
                    ],
                ]
            ],
            [
                'title' => 'Advanced UI/UX Design System',
                'description' => 'Create stunning, professional design systems using Figma. Master dark-mode aesthetics, component libraries, and design tokens for scalable projects.',
                'price' => 49.00,
                'category' => 'ui-ux-design',
                'image_url' => 'https://images.unsplash.com/photo-1561070791-2526d30994b5?w=800&h=600&fit=crop',
                'modules' => [
                    [
                        'title' => 'Design Fundamentals',
                        'heading' => 'Master Visual Design Principles',
                        'description' => 'Learn typography, color theory, spacing systems, and visual hierarchy. Foundation for all great designs.',
                        'price' => 12.99,
                        'study_hours' => 6,
                        'lessons' => ['Typography Mastery', 'Color Theory & Palettes', 'Spacing & Grid Systems', 'Visual Hierarchy']
                    ],
                    [
                        'title' => 'Figma Pro Techniques',
                        'heading' => 'Professional Design Workflow',
                        'description' => 'Advanced Figma features: Auto-Layout, variables, component variants, and building scalable design systems.',
                        'price' => 20.00,
                        'study_hours' => 8,
                        'lessons' => ['Auto-Layout Masterclass', 'Design Tokens & Variables', 'Component Libraries', 'Prototyping & Animations']
                    ],
                    [
                        'title' => 'Dark Mode Design',
                        'heading' => 'Premium Dark Aesthetics',
                        'description' => 'Create beautiful dark-mode interfaces with proper contrast, shadows, and modern glassmorphism effects.',
                        'price' => 15.00,
                        'study_hours' => 5,
                        'lessons' => ['Dark Mode Best Practices', 'Shadows & Depth', 'Glassmorphism Effects']
                    ],
                ]
            ],
            [
                'title' => 'Python for Data Science',
                'description' => 'Practical Python course for data analysis. Master Numpy, Pandas, Matplotlib, and Seaborn to transform raw data into actionable insights.',
                'price' => 39.99,
                'category' => 'data-science',
                'image_url' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=800&h=600&fit=crop',
                'modules' => [
                    [
                        'title' => 'Python Essentials',
                        'heading' => 'Programming Fundamentals',
                        'description' => 'Build solid Python foundation: data types, structures, functions, and object-oriented programming.',
                        'price' => 14.99,
                        'study_hours' => 5,
                        'lessons' => ['Python Basics', 'Data Structures', 'Functions & Lambda', 'OOP Concepts']
                    ],
                    [
                        'title' => 'Data Analysis with Pandas',
                        'heading' => 'Transform Data into Insights',
                        'description' => 'Master Pandas DataFrames for data manipulation, cleaning, and analysis. Work with real-world datasets.',
                        'price' => 18.99,
                        'study_hours' => 7,
                        'lessons' => ['Pandas DataFrames', 'Data Cleaning', 'Data Aggregation', 'Merging & Joining Data']
                    ],
                    [
                        'title' => 'Data Visualization',
                        'heading' => 'Create Stunning Visualizations',
                        'description' => 'Learn Matplotlib and Seaborn to create professional charts, graphs, and statistical visualizations.',
                        'price' => 16.99,
                        'study_hours' => 6,
                        'lessons' => ['Matplotlib Basics', 'Seaborn Statistical Plots', 'Customizing Visualizations']
                    ],
                ]
            ],
            [
                'title' => 'Ethical Hacking & Cybersecurity',
                'description' => 'Learn ethical hacking and penetration testing. Understand network security, vulnerabilities, and how to protect systems from cyber threats.',
                'price' => 120.00,
                'category' => 'cyber-security',
                'image_url' => 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=800&h=600&fit=crop',
                'modules' => [
                    [
                        'title' => 'Networking Basics',
                        'heading' => 'Understanding Network Infrastructure',
                        'description' => 'Learn TCP/IP, network protocols, and how to analyze network traffic with Wireshark.',
                        'price' => 22.99,
                        'study_hours' => 6,
                        'lessons' => ['TCP/IP Protocol Suite', 'Network Analysis with Wireshark', 'Network Scanning']
                    ],
                    [
                        'title' => 'OWASP Top 10',
                        'heading' => 'Web Application Security',
                        'description' => 'Master the OWASP Top 10 vulnerabilities: SQL injection, XSS, CSRF, and security best practices.',
                        'price' => 45.00,
                        'study_hours' => 10,
                        'lessons' => ['SQL Injection', 'Cross-Site Scripting (XSS)', 'CSRF Attacks', 'Security Best Practices']
                    ],
                    [
                        'title' => 'Penetration Testing',
                        'heading' => 'Hands-On Ethical Hacking',
                        'description' => 'Learn Kali Linux, Metasploit, and penetration testing methodologies for real-world security assessments.',
                        'price' => 55.00,
                        'study_hours' => 12,
                        'lessons' => ['Kali Linux Basics', 'Metasploit Framework', 'Web App Pentesting', 'Reporting & Documentation']
                    ],
                ]
            ],
            [
                'title' => 'Flutter Mobile App Development',
                'description' => 'Build beautiful cross-platform mobile apps with Flutter. Learn Dart, widgets, state management, and deploy to iOS and Android.',
                'price' => 79.99,
                'category' => 'mobile-apps',
                'image_url' => 'https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?w=800&h=600&fit=crop',
                'modules' => [
                    [
                        'title' => 'Flutter Fundamentals',
                        'heading' => 'Start Building Mobile Apps',
                        'description' => 'Learn Dart programming and Flutter basics. Build your first mobile app with widgets and layouts.',
                        'price' => 19.99,
                        'study_hours' => 8,
                        'lessons' => ['Dart Programming', 'Flutter Widgets', 'Layouts & UI', 'Navigation']
                    ],
                    [
                        'title' => 'State Management',
                        'heading' => 'Master App State',
                        'description' => 'Learn Provider, Bloc, and Riverpod for managing complex application state effectively.',
                        'price' => 29.99,
                        'study_hours' => 9,
                        'lessons' => ['Provider Pattern', 'Bloc Architecture', 'Riverpod', 'State Best Practices']
                    ],
                    [
                        'title' => 'API Integration & Firebase',
                        'heading' => 'Connect to Backend Services',
                        'description' => 'Integrate REST APIs, Firebase authentication, Firestore database, and push notifications.',
                        'price' => 25.00,
                        'study_hours' => 10,
                        'lessons' => ['REST API Integration', 'Firebase Auth', 'Firestore Database', 'Push Notifications']
                    ],
                ]
            ],
            [
                'title' => 'React Native: Build Mobile Apps',
                'description' => 'Create native mobile apps using React and JavaScript. Master React Native, Expo, and deploy to app stores.',
                'price' => 69.99,
                'category' => 'mobile-apps',
                'image_url' => 'https://images.unsplash.com/photo-1551650975-87deedd944c3?w=800&h=600&fit=crop',
                'modules' => [
                    [
                        'title' => 'React Native Basics',
                        'heading' => 'Get Started with React Native',
                        'description' => 'Learn React Native fundamentals, components, styling, and building cross-platform mobile apps.',
                        'price' => 17.99,
                        'study_hours' => 7,
                        'lessons' => ['React Native Setup', 'Core Components', 'Styling in RN', 'Platform-Specific Code']
                    ],
                    [
                        'title' => 'Navigation & Routing',
                        'heading' => 'Build Multi-Screen Apps',
                        'description' => 'Master React Navigation for stack, tab, and drawer navigation patterns in mobile apps.',
                        'price' => 19.99,
                        'study_hours' => 6,
                        'lessons' => ['React Navigation', 'Stack Navigator', 'Tab & Drawer Navigation']
                    ],
                ]
            ],
            [
                'title' => 'AWS Cloud Practitioner',
                'description' => 'Start your cloud journey with AWS. Learn EC2, S3, RDS, Lambda, and prepare for AWS Certified Cloud Practitioner exam.',
                'price' => 54.99,
                'category' => 'cloud-computing',
                'image_url' => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=800&h=600&fit=crop',
                'modules' => [
                    [
                        'title' => 'AWS Fundamentals',
                        'heading' => 'Cloud Computing Basics',
                        'description' => 'Understand cloud computing concepts, AWS global infrastructure, and core services.',
                        'price' => 18.99,
                        'study_hours' => 5,
                        'lessons' => ['Cloud Computing Intro', 'AWS Global Infrastructure', 'IAM & Security']
                    ],
                    [
                        'title' => 'Core AWS Services',
                        'heading' => 'Master Essential Services',
                        'description' => 'Learn EC2, S3, RDS, Lambda, and how to build scalable applications on AWS.',
                        'price' => 24.99,
                        'study_hours' => 10,
                        'lessons' => ['EC2 Instances', 'S3 Storage', 'RDS Databases', 'Lambda Functions']
                    ],
                ]
            ],
        ];

        foreach ($courseData as $index => $data) {
            $this->command->info("Creating course: {$data['title']}");

            $category = $categories->firstWhere('slug', $data['category']);
            if (!$category) {
                $this->command->warn("Category {$data['category']} not found, skipping course.");
                continue;
            }

            $teacher = $teachers->random();

            // Calculate total course price from all modules
            $totalModulePrice = collect($data['modules'])->sum('price');

            $course = Course::updateOrCreate(
                ['slug' => Str::slug($data['title'])],
                [
                    'instructor_id' => $teacher->id,
                    'title' => $data['title'],
                    'description' => $data['description'],
                    'price' => $totalModulePrice,
                    'category_id' => $category->id,
                    'is_published' => true,
                ]
            );

            // Download and attach image
            if (isset($data['image_url'])) {
                try {
                    $response = Http::timeout(30)->get($data['image_url']);
                    if ($response->successful()) {
                        $imageName = $course->slug . '.jpg';
                        $imagePath = public_path('course_images/' . $imageName);
                        File::put($imagePath, $response->body());
                        
                        $course->clearMediaCollection('thumbnails');
                        $course->addMedia($imagePath)
                               ->preservingOriginal()
                               ->toMediaCollection('thumbnails');
                        
                        $this->command->info("  ✓ Image downloaded for {$course->title}");
                    }
                } catch (\Exception $e) {
                    $this->command->warn("  ✗ Failed to download image: {$e->getMessage()}");
                }
            }

            // Create modules
            foreach ($data['modules'] as $mIndex => $moduleData) {
                $module = $course->modules()->updateOrCreate(
                    ['title' => $moduleData['title']],
                    [
                        'heading' => $moduleData['heading'] ?? null,
                        'description' => $moduleData['description'] ?? '',
                        'price' => $moduleData['price'],
                        'study_hours' => $moduleData['study_hours'] ?? 0,
                        'sort_order' => $mIndex,
                    ]
                );

                // Create lessons
                foreach ($moduleData['lessons'] as $lIndex => $lessonTitle) {
                    $module->lessons()->updateOrCreate(
                        ['slug' => Str::slug($course->title . " " . $module->title . " " . $lessonTitle)],
                        [
                            'title' => $lessonTitle,
                            'description' => "Learn everything about {$lessonTitle} in this comprehensive lesson.",
                            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                            'sort_order' => $lIndex,
                            'is_preview' => ($lIndex == 0),
                        ]
                    );
                }
            }

            $this->command->info("  ✓ Course created with {$course->modules->count()} modules");
        }

        $this->command->info("\n✨ Successfully created " . count($courseData) . " courses with images!");
    }
}
