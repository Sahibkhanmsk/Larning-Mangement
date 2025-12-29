<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class CourseImageSeeder extends Seeder
{
    public function run(): void
    {
        $imageMap = [
            'full-stack-web-development-bootcamp' => 'web_dev_course',
            'advanced-ui-design-system' => 'ui_ux_course',
            'python-for-data-science' => 'python_data_science',
            'ethical-hacking-101' => 'cyber_security_course',
            'flutter-hybrid-apps' => 'flutter_course_mobile',
        ];

        // This is a bit tricky because the generated images are in a hidden dir.
        // I will look for the most recent files matching the names in the gemini assets dir if possible, 
        // but since I don't have direct access to list that dir easily with full paths in a script,
        // I will assume the paths I got from the generate_image tool.
        
        // Actually, a better way is to use the paths provided in the tool output.
        // Since I am the assistant, I know the paths.

        $paths = [
            'web_dev_course' => 'C:/Users/salee/.gemini/antigravity/brain/56879e55-f3d1-4fd9-931e-f6c52798ab8f/web_dev_course_1766860694440.png',
            'ui_ux_course' => 'C:/Users/salee/.gemini/antigravity/brain/56879e55-f3d1-4fd9-931e-f6c52798ab8f/ui_ux_course_1766860722093.png',
            'python_data_science' => 'C:/Users/salee/.gemini/antigravity/brain/56879e55-f3d1-4fd9-931e-f6c52798ab8f/python_data_science_1766860767547.png',
            'cyber_security_course' => 'C:/Users/salee/.gemini/antigravity/brain/56879e55-f3d1-4fd9-931e-f6c52798ab8f/cyber_security_course_1766860804415.png',
            'flutter_course_mobile' => 'C:/Users/salee/.gemini/antigravity/brain/56879e55-f3d1-4fd9-931e-f6c52798ab8f/flutter_course_mobile_1766860827748.png',
        ];

        foreach ($imageMap as $slug => $key) {
            $course = Course::where('slug', $slug)->first();
            if ($course && isset($paths[$key]) && File::exists($paths[$key])) {
                // Clear existing media first to avoid duplicates
                $course->clearMediaCollection('thumbnails');
                $course->addMedia($paths[$key])
                       ->preservingOriginal()
                       ->toMediaCollection('thumbnails');
            }
        }
    }
}
