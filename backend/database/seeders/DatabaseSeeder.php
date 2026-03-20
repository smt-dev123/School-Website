<?php

namespace Database\Seeders;

use App\Models\Content;
use App\Models\ContentType;
use App\Models\GradeLevel;
use App\Models\Teacher;
use App\Models\TeacherEducation;
use App\Models\TeacherExperience;
use App\Models\TeacherRole;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Base data
        $this->call(ImageSeeder::class);
        $this->call(UserRoleSeeder::class);
        $this->call(UserSeeder::class);

        // Teacher related
        $this->call(TeacherRoleSeeder::class);
        $this->call(TeacherSeeder::class);
        $this->call(TeacherEducationSeeder::class);
        $this->call(TeacherExperienceSeeder::class);
        $this->call(OfficeHourSeeder::class);

        // Content related
        $this->call(ContentTypeSeeder::class);
        $this->call(ContentSeeder::class);

        // Blog related
        $this->call(TagSeeder::class);
        $this->call(BlogSeeder::class);
        $this->call(BlogTagSeeder::class);

        // News related
        $this->call(LatestNewTagSeeder::class);
        $this->call(LatestNewSeeder::class);

        // Academic structure
        $this->call(GradeLevelSeeder::class);
        $this->call(CoreListSeeder::class);
        $this->call(CoreSubjectSeeder::class);
        $this->call(AdditionalSubjectSeeder::class);
        $this->call(CurriculumSeeder::class);

        // Club related
        $this->call(ClubTypeSeeder::class);
        $this->call(ClubSeeder::class);

        // Frontend content
        $this->call(SlideSeeder::class);
        $this->call(PartnerSeeder::class);
        $this->call(AboutSeeder::class);
        $this->call(OurCoreSeeder::class);
        $this->call(HeaderSeeder::class);
        $this->call(ContactDetailSeeder::class);
    }
}
