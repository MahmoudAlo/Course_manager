<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Programming' => ['Backend','Frontend','Mobile Development','Game Development','Desktop Applications','WordPress','DevOps'],

            'Design' => ['UI/UX','Graphic Design','Logo Design','Social Media Design','Motion Graphics','Adobe Photoshop',],

            'Content Creation' => ['Video Editing','Content Creation','Short Videos Editing','Social Media Content'],

            'Business' => ['Marketing','Management','Accounting','Entrepreneurship','Finance','Project Management'],

            'Natural Sciences' => ['Mathematics', 'Physics','Chemistry','Biology','Statistics'],
    
            'Languages' => ['English','Arabic','French','German','Spanish'],
        ];

        foreach ($categories as $mainCategory=>$subCategories){
            $mainCategory = Category::create(['name'=>$mainCategory]); 
            foreach ($subCategories as $sub_category){
                Category::create(['name'=>$sub_category,'parent_id'=>$mainCategory->id]);
            }
        }
    }
}
