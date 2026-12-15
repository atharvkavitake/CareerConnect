<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Announcement;
use App\Models\Application;
use App\Models\Company;
use App\Models\Course;
use App\Models\Department;
use App\Models\DriveRegistration;
use App\Models\EducationRecord;
use App\Models\EligibilityCriteria;
use App\Models\Interview;
use App\Models\InterviewFeedback;
use App\Models\Job;
use App\Models\JobCategory;
use App\Models\Offer;
use App\Models\PlacementDrive;
use App\Models\Resume;
use App\Models\ResumeHistory;
use App\Models\Role;
use App\Models\Skill;
use App\Models\StudentProfile;
use App\Models\User;
use App\Notifications\CareerConnectNotification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $studentRole = Role::where('slug', 'student')->firstOrFail();
        $recruiterRole = Role::where('slug', 'recruiter')->firstOrFail();
        $officerRole = Role::where('slug', 'placement_officer')->firstOrFail();

        // Hash once to keep seeding fast while remaining secure
        $demoPassword = Hash::make('Password@123');

        // Ensure shared demo assets exist on local private disk
        $demoResumePath = $this->ensureDemoResumePdf();
        $logoPaths = $this->ensureDemoCompanyLogos();

        DB::transaction(function () use ($studentRole, $recruiterRole, $officerRole, $demoPassword, $demoResumePath, $logoPaths) {
            // 1. Placement Officers (3 demo officers)
            $officers = $this->seedPlacementOfficers($officerRole, $demoPassword);
            $primaryOfficer = $officers[0];

            // 2. Core Compatibility Companies + 104 Realistic Demo Companies across 4 cities
            [$companies, $recruiters] = $this->seedCompaniesAndRecruiters($recruiterRole, $demoPassword, $logoPaths);

            // 3. 105+ Student Accounts with Profiles, Education, Skills & Resumes
            $studentProfiles = $this->seedStudents($studentRole, $demoPassword, $demoResumePath);

            // 4. 105+ Full-Time/Contract/Part-Time Jobs + 55+ Internships
            [$jobs, $internships] = $this->seedJobsAndInternships($companies, $recruiters);
            $allOpportunities = array_merge($jobs, $internships);

            // 5. 22 Placement Drives + Student Registrations
            $drives = $this->seedPlacementDrives($primaryOfficer, $companies, $allOpportunities, $studentProfiles);

            // 6. 180+ Applications (no duplicates)
            $applications = $this->seedApplications($allOpportunities, $studentProfiles, $recruiters);

            // 7. 60+ Interviews + Feedback
            $interviews = $this->seedInterviews($applications, $recruiters);

            // 8. 36+ Offers (pending, accepted, declined/rejected, expired)
            $offers = $this->seedOffers($applications, $recruiters);

            // 9. Announcements, 120+ Notifications & 120+ Activity Logs
            $this->seedAnnouncements($primaryOfficer, $drives);
            $this->seedNotifications($studentProfiles, $recruiters, $officers, $allOpportunities, $applications, $interviews, $offers, $drives, $companies);
            $this->seedActivityLogs($studentProfiles, $recruiters, $officers, $companies, $allOpportunities, $applications, $interviews, $offers, $drives);
        });
    }

    private function ensureDemoResumePdf(): string
    {
        $path = 'resumes/demo-student-resume.pdf';
        if (! Storage::disk('local')->exists($path)) {
            $minimalPdf = "%PDF-1.4\n1 0 obj<< /Type /Catalog /Pages 2 0 R >>endobj\n2 0 obj<< /Type /Pages /Kids [3 0 R] /Count 1 >>endobj\n3 0 obj<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>endobj\n4 0 obj<< /Length 68 >>stream\nBT /F1 14 Tf 72 720 Td (CareerConnect Demo Student Resume) Tj ET\nendstream\nendobj\n5 0 obj<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>endobj\nxref\n0 6\n0000000000 65535 f \n0000000009 00000 n \n0000000058 00000 n \n0000000115 00000 n \n0000000241 00000 n \n0000000359 00000 n \ntrailer<< /Size 6 /Root 1 0 R >>\nstartxref\n429\n%%EOF";
            Storage::disk('local')->put($path, $minimalPdf);
        }

        return $path;
    }

    private function ensureDemoCompanyLogos(): array
    {
        $palettes = [
            ['#1d4ed8', '#dbeafe', 'IT'],
            ['#0f766e', '#ccfbf1', 'AI'],
            ['#4338ca', '#e0e7ff', 'DS'],
            ['#0369a1', '#e0f2fe', 'WB'],
            ['#b45309', '#fef3c7', 'MF'],
            ['#15803d', '#dcfce7', 'BF'],
            ['#6d28d9', '#ede9fe', 'CN'],
            ['#be123c', '#ffe4e6', 'HC'],
            ['#0e7490', '#cffafe', 'EL'],
            ['#c2410c', '#ffedd5', 'EC'],
        ];

        $paths = [];
        foreach ($palettes as $index => [$fg, $bg, $code]) {
            $path = 'company-logos/demo-logo-' . ($index + 1) . '.svg';
            if (! Storage::disk('local')->exists($path)) {
                $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="120" height="120" viewBox="0 0 120 120">
  <rect width="120" height="120" rx="22" fill="{$bg}"/>
  <text x="60" y="72" text-anchor="middle" font-family="Arial, sans-serif" font-size="40" font-weight="bold" fill="{$fg}">{$code}</text>
</svg>
SVG;
                Storage::disk('local')->put($path, $svg);
            }
            $paths[] = $path;
        }

        return $paths;
    }

    private function seedPlacementOfficers(Role $officerRole, string $demoPassword): array
    {
        $officerSpecs = [
            ['email' => 'officer@careerconnect.test', 'name' => 'Dr. Priya Deshmukh', 'phone' => '9822011001'],
            ['email' => 'officer.pune@demo-careerconnect.test', 'name' => 'Prof. Rajeshwari Kulkarni', 'phone' => '9822011002'],
            ['email' => 'officer.kolhapur@demo-careerconnect.test', 'name' => 'Prof. Suryakant Patil', 'phone' => '9822011003'],
        ];

        $officers = [];
        foreach ($officerSpecs as $spec) {
            $user = User::firstOrCreate(
                ['email' => $spec['email']],
                [
                    'name' => $spec['name'],
                    'phone' => $spec['phone'],
                    'password' => $demoPassword,
                    'status' => 'active',
                    'email_verified_at' => now(),
                ]
            );
            $user->role()->associate($officerRole);
            $user->save();
            $officers[] = $user;
        }

        return $officers;
    }

    private function seedCompaniesAndRecruiters(Role $recruiterRole, string $demoPassword, array $logoPaths): array
    {
        $cities = [
            ['city' => 'Kolhapur', 'state' => 'Maharashtra', 'pin_prefix' => '4160', 'areas' => ['Rajarampuri', 'Udyam Nagar', 'MIDC Shiroli', 'Tarabai Park', 'Shahupuri']],
            ['city' => 'Pune', 'state' => 'Maharashtra', 'pin_prefix' => '4110', 'areas' => ['Hinjewadi Phase 2', 'Magarpatta City', 'Baner', 'Kharadi EON IT Park', 'Viman Nagar']],
            ['city' => 'Bengaluru', 'state' => 'Karnataka', 'pin_prefix' => '5600', 'areas' => ['Whitefield', 'Electronic City', 'Koramangala', 'Indiranagar', 'Manyata Tech Park']],
            ['city' => 'Mumbai', 'state' => 'Maharashtra', 'pin_prefix' => '4000', 'areas' => ['Bandra Kurla Complex', 'Lower Parel', 'Powai', 'Andheri East', 'Goregaon East']],
        ];

        $industries = [
            'IT and Software Development',
            'Artificial Intelligence and Machine Learning',
            'Data Science and Analytics',
            'Web and Mobile App Development',
            'Manufacturing and Automotive',
            'Banking and Finance',
            'Consulting',
            'Healthcare and Pharmaceuticals',
            'Electronics',
            'E-commerce',
        ];

        $prefixes = [
            'Sahyadri', 'Deccan', 'Kaveri', 'Konkan', 'Indus', 'Narmada', 'Vindhya', 'Godavari', 'Krishna', 'Malabar',
            'Bharat', 'Apex', 'Vertex', 'Stratos', 'Nexus', 'Pulse', 'Quantum', 'Zenith', 'Prism', 'Astra',
            'Horizon', 'Vanguard', 'Meridian', 'Catalyst', 'Synergy', 'Summit',
        ];

        $suffixes = [
            'TechWorks', 'SoftLabs', 'AI Systems', 'DataCore', 'Digital', 'Engineering', 'FinServe', 'Consultants',
            'HealthTech', 'MicroElectronics', 'Commerce', 'CloudTech', 'Mobility', 'Analytics',
        ];

        $hrFirstNames = ['Rohan', 'Ananya', 'Siddharth', 'Neha', 'Vikram', 'Sneha', 'Aditya', 'Pooja', 'Karan', 'Shruti', 'Manish', 'Kavita', 'Nikhil', 'Divya'];
        $hrLastNames = ['Kulkarni', 'Nair', 'Deshpande', 'Joshi', 'Patil', 'Mehta', 'Rao', 'Sharma', 'Iyer', 'Kamble', 'Verma', 'Chavan'];
        $sizes = ['11-50', '51-200', '201-500', '501-1000', '1000+'];

        $companies = [];
        $recruiters = [];

        // Keep existing compatibility companies & recruiters
        $compat = [
            [
                'company_email' => 'careers@technova.test',
                'company_name' => 'TechNova Solutions Pvt Ltd (Demo)',
                'industry' => 'IT and Software Development',
                'city' => 'Pune',
                'state' => 'Maharashtra',
                'address' => 'Plot 14, Hinjewadi Phase 2, Pune',
                'recruiter_email' => 'recruiter@technova.test',
                'recruiter_name' => 'Rohan Kulkarni',
                'status' => 'approved',
                'logo' => $logoPaths[0],
            ],
            [
                'company_email' => 'talent@datapulse.test',
                'company_name' => 'DataPulse Analytics (Demo)',
                'industry' => 'Data Science and Analytics',
                'city' => 'Bengaluru',
                'state' => 'Karnataka',
                'address' => 'Tower B, Whitefield IT Park, Bengaluru',
                'recruiter_email' => 'recruiter@datapulse.test',
                'recruiter_name' => 'Ananya Nair',
                'status' => 'approved',
                'logo' => $logoPaths[2],
            ],
        ];

        foreach ($compat as $idx => $item) {
            $company = Company::updateOrCreate(
                ['email' => $item['company_email']],
                [
                    'name' => $item['company_name'],
                    'phone' => '020-4000123' . $idx,
                    'website' => 'https://demo-company-' . ($idx + 1) . '.careerconnect.test',
                    'industry' => $item['industry'],
                    'company_size' => '201-500',
                    'description' => 'Demo company record created for CareerConnect campus placement demonstration and testing.',
                    'address' => $item['address'],
                    'city' => $item['city'],
                    'state' => $item['state'],
                    'country' => 'India',
                    'pincode' => $item['city'] === 'Pune' ? '411057' : '560066',
                    'logo_path' => $item['logo'],
                    'verification_status' => $item['status'],
                    'verification_remarks' => 'Verified demo campus hiring partner.',
                    'is_suspended' => false,
                ]
            );

            $recruiter = User::firstOrCreate(
                ['email' => $item['recruiter_email']],
                [
                    'name' => $item['recruiter_name'],
                    'phone' => '982000100' . $idx,
                    'password' => $demoPassword,
                    'status' => 'active',
                    'email_verified_at' => now(),
                ]
            );
            $recruiter->role()->associate($recruiterRole);
            $recruiter->company()->associate($company);
            $recruiter->save();

            $companies[] = $company;
            $recruiters[$company->id] = $recruiter;
        }

        // Create 102 additional companies (total 104 demo companies = 26 per city)
        $counter = 1;
        foreach ($cities as $cityIndex => $cityMeta) {
            for ($j = 0; $j < 26; $j++) {
                // Skip 1 each in Pune & Bengaluru so total with compat is still 104 (26 Kolhapur, 26 Pune, 26 Bengaluru, 26 Mumbai)
                if (($cityMeta['city'] === 'Pune' || $cityMeta['city'] === 'Bengaluru') && $j === 25) {
                    continue;
                }

                $prefix = $prefixes[($counter + $j) % count($prefixes)];
                $suffix = $suffixes[($counter * 3 + $cityIndex) % count($suffixes)];
                $industryIndex = ($counter - 1) % count($industries);
                $industry = $industries[$industryIndex];
                $area = $cityMeta['areas'][$j % count($cityMeta['areas'])];
                $companyName = "{$prefix} {$suffix} {$counter} (Demo)";
                $companyEmail = "hr.company{$counter}@demo-careerconnect.test";

                $verificationStatus = match (true) {
                    $counter % 13 === 0 => 'rejected',
                    $counter % 9 === 0 => 'pending',
                    default => 'approved',
                };

                $createdAt = now()->subDays(($counter % 85) + 1);

                $company = Company::updateOrCreate(
                    ['email' => $companyEmail],
                    [
                        'name' => $companyName,
                        'phone' => '0' . (20 + $cityIndex * 2) . '-' . (3100000 + $counter * 137),
                        'website' => "https://company-{$counter}.demo-careerconnect.test",
                        'industry' => $industry,
                        'company_size' => $sizes[$counter % count($sizes)],
                        'description' => "{$companyName} is a demo {$industry} organization based in {$cityMeta['city']}, {$cityMeta['state']}, seeded for CareerConnect demonstration.",
                        'address' => 'Plot ' . (10 + $counter) . ", {$area}, {$cityMeta['city']}",
                        'city' => $cityMeta['city'],
                        'state' => $cityMeta['state'],
                        'country' => 'India',
                        'pincode' => $cityMeta['pin_prefix'] . str_pad((string) (10 + ($counter % 89)), 2, '0', STR_PAD_LEFT),
                        'logo_path' => $logoPaths[$industryIndex % count($logoPaths)],
                        'verification_status' => $verificationStatus,
                        'verification_remarks' => match ($verificationStatus) {
                            'approved' => 'Verified demo company profile.',
                            'pending' => 'Awaiting placement cell verification.',
                            'rejected' => 'Incomplete registration documents (demo).',
                        },
                        'is_suspended' => false,
                    ]
                );
                Company::where('id', $company->id)->update(['created_at' => $createdAt]);

                $hrName = $hrFirstNames[$counter % count($hrFirstNames)] . ' ' . $hrLastNames[($counter * 2) % count($hrLastNames)];
                $recruiterEmail = "recruiter{$counter}@demo-careerconnect.test";

                $recruiter = User::firstOrCreate(
                    ['email' => $recruiterEmail],
                    [
                        'name' => $hrName,
                        'phone' => '98' . str_pad((string) (20000000 + $counter * 7919), 8, '0', STR_PAD_LEFT),
                        'password' => $demoPassword,
                        'status' => 'active',
                        'email_verified_at' => $createdAt,
                    ]
                );
                $recruiter->role()->associate($recruiterRole);
                $recruiter->company()->associate($company);
                $recruiter->save();

                $companies[] = $company;
                $recruiters[$company->id] = $recruiter;
                $counter++;
            }
        }

        return [$companies, $recruiters];
    }

    private function seedStudents(Role $studentRole, string $demoPassword, string $demoResumePath): array
    {
        $firstNames = [
            'Aarav', 'Vivaan', 'Aditya', 'Vihaan', 'Arjun', 'Sai', 'Reyansh', 'Ayaan', 'Krishna', 'Ishaan',
            'Ananya', 'Diya', 'Saanvi', 'Aadhya', 'Kiara', 'Pari', 'Myra', 'Meera', 'Riya', 'Kavya',
            'Rohan', 'Pranav', 'Siddharth', 'Omkar', 'Tejas', 'Tanvi', 'Shreya', 'Sneha', 'Nikhil', 'Yash',
            'Rutvik', 'Kunal', 'Aishwarya', 'Pooja', 'Gaurav',
        ];
        $lastNames = [
            'Sharma', 'Patil', 'Kulkarni', 'Deshmukh', 'Joshi', 'Nair', 'Kamble', 'More', 'Sawant', 'Shinde',
            'Pawar', 'Gokhale', 'Chavan', 'Bhosale', 'Verma', 'Gupta', 'Mehta', 'Iyer', 'Reddy', 'Rao',
        ];

        $colleges = [
            ['name' => "KIT's College of Engineering, Kolhapur", 'city' => 'Kolhapur', 'state' => 'Maharashtra'],
            ['name' => 'Shivaji University Department of Technology, Kolhapur', 'city' => 'Kolhapur', 'state' => 'Maharashtra'],
            ['name' => 'COEP Technological University, Pune', 'city' => 'Pune', 'state' => 'Maharashtra'],
            ['name' => 'Pune Institute of Computer Technology (PICT), Pune', 'city' => 'Pune', 'state' => 'Maharashtra'],
            ['name' => 'BMS College of Engineering, Bengaluru', 'city' => 'Bengaluru', 'state' => 'Karnataka'],
            ['name' => 'RV College of Engineering, Bengaluru', 'city' => 'Bengaluru', 'state' => 'Karnataka'],
            ['name' => 'Veermata Jijabai Technological Institute (VJTI), Mumbai', 'city' => 'Mumbai', 'state' => 'Maharashtra'],
            ['name' => 'Sardar Patel Institute of Technology (SPIT), Mumbai', 'city' => 'Mumbai', 'state' => 'Maharashtra'],
        ];

        $departments = Department::all()->keyBy('code');
        $courses = Course::all();
        $skills = Skill::all();

        $deptChoices = [
            ['code' => 'CE', 'name' => 'Computer Engineering', 'degree' => 'B.Tech', 'course' => 'B.Tech Computer Engineering'],
            ['code' => 'AIDS', 'name' => 'Artificial Intelligence & Data Science', 'degree' => 'B.Tech', 'course' => 'B.Tech AI & Data Science'],
            ['code' => 'IT', 'name' => 'Information Technology', 'degree' => 'B.Tech', 'course' => 'B.Tech Information Technology'],
            ['code' => 'ENTC', 'name' => 'Electronics & Telecommunication', 'degree' => 'B.E.', 'course' => 'B.E. Electronics & Telecommunication'],
            ['code' => 'MECH', 'name' => 'Mechanical Engineering', 'degree' => 'B.E.', 'course' => 'B.E. Mechanical Engineering'],
        ];

        $profiles = [];

        // Keep existing compatibility students first
        $compatStudents = [
            ['email' => 'aarav.student@careerconnect.test', 'name' => 'Aarav Sharma', 'dept' => 0, 'cgpa' => 8.65, 'year' => 2026, 'city' => 'Pune', 'enr' => 'CE2026001'],
            ['email' => 'meera.student@careerconnect.test', 'name' => 'Meera Joshi', 'dept' => 1, 'cgpa' => 9.10, 'year' => 2026, 'city' => 'Mumbai', 'enr' => 'AIDS2026014'],
        ];

        foreach ($compatStudents as $idx => $cs) {
            $deptInfo = $deptChoices[$cs['dept']];
            $deptModel = $departments->get($deptInfo['code']);
            $courseModel = $courses->firstWhere('department_id', $deptModel?->id);

            $user = User::firstOrCreate(
                ['email' => $cs['email']],
                [
                    'name' => $cs['name'],
                    'phone' => '98110000' . (10 + $idx),
                    'password' => $demoPassword,
                    'status' => 'active',
                    'email_verified_at' => now(),
                ]
            );
            $user->role()->associate($studentRole);
            $user->save();

            $profile = StudentProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'phone' => $user->phone ?? '98110000' . (10 + $idx),
                    'date_of_birth' => '2004-05-' . str_pad((string) (10 + $idx), 2, '0', STR_PAD_LEFT),
                    'gender' => $idx === 0 ? 'Male' : 'Female',
                    'city' => $cs['city'],
                    'state' => 'Maharashtra',
                    'pincode' => $cs['city'] === 'Pune' ? '411001' : '400001',
                    'department_id' => $deptModel?->id,
                    'course_id' => $courseModel?->id,
                    'department' => $deptInfo['name'],
                    'course' => $deptInfo['course'],
                    'enrollment_number' => $cs['enr'],
                    'graduation_year' => $cs['year'],
                    'cgpa' => $cs['cgpa'],
                    'active_backlogs' => 0,
                    'is_placement_eligible' => true,
                    'bio' => 'Final year engineering student passionate about software development and campus placements.',
                ]
            );

            $this->attachStudentExtras($profile, $colleges[$idx], $deptInfo, $skills, $demoResumePath, $idx + 1);
            $profiles[] = $profile;
        }

        // Seed 103 additional student accounts (105 total demo students)
        for ($i = 1; $i <= 103; $i++) {
            $first = $firstNames[$i % count($firstNames)];
            $last = $lastNames[($i * 3) % count($lastNames)];
            $fullName = "{$first} {$last}";
            $email = sprintf('student%03d@demo-careerconnect.test', $i);
            $deptInfo = $deptChoices[$i % count($deptChoices)];
            $deptModel = $departments->get($deptInfo['code']);
            $courseModel = $courses->firstWhere('department_id', $deptModel?->id);
            $college = $colleges[$i % count($colleges)];
            $gradYear = [2025, 2026, 2027][$i % 3];
            $cgpa = round(6.30 + (($i * 17) % 335) / 100, 2);
            $backlogs = $i % 11 === 0 ? 2 : ($i % 7 === 0 ? 1 : 0);
            $eligible = $backlogs <= 1 && $cgpa >= 6.40;
            $phone = '97' . str_pad((string) (10000000 + $i * 6543), 8, '0', STR_PAD_LEFT);

            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => $fullName,
                    'phone' => $phone,
                    'password' => $demoPassword,
                    'status' => 'active',
                    'email_verified_at' => now()->subDays($i % 60),
                ]
            );
            $user->role()->associate($studentRole);
            $user->save();

            $profile = StudentProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'phone' => $phone,
                    'date_of_birth' => sprintf('%04d-%02d-%02d', 2002 + ($i % 4), ($i % 12) + 1, ($i % 27) + 1),
                    'gender' => $i % 2 === 0 ? 'Female' : 'Male',
                    'address' => "Hostel Block " . (($i % 5) + 1) . ", {$college['name']}",
                    'city' => $college['city'],
                    'state' => $college['state'],
                    'pincode' => $college['city'] === 'Bengaluru' ? '560019' : ($college['city'] === 'Kolhapur' ? '416234' : '411005'),
                    'department_id' => $deptModel?->id,
                    'course_id' => $courseModel?->id,
                    'department' => $deptInfo['name'],
                    'course' => $deptInfo['course'],
                    'enrollment_number' => $deptInfo['code'] . $gradYear . str_pad((string) $i, 3, '0', STR_PAD_LEFT),
                    'graduation_year' => $gradYear,
                    'cgpa' => $cgpa,
                    'active_backlogs' => $backlogs,
                    'is_placement_eligible' => $eligible,
                    'placement_status' => 'unplaced',
                    'bio' => "Demo student profile ({$deptInfo['course']}) at {$college['name']}.",
                    'linkedin_url' => "https://linkedin.com/in/demo-student-{$i}",
                    'github_url' => "https://github.com/demo-student-{$i}",
                ]
            );

            $this->attachStudentExtras($profile, $college, $deptInfo, $skills, $demoResumePath, $i + 10);
            $profiles[] = $profile;
        }

        return $profiles;
    }

    private function attachStudentExtras(StudentProfile $profile, array $college, array $deptInfo, $skills, string $demoResumePath, int $seed): void
    {
        if ($profile->educationRecords()->count() === 0) {
            EducationRecord::create([
                'student_profile_id' => $profile->id,
                'institution_name' => $college['name'],
                'degree' => $deptInfo['degree'],
                'department' => $deptInfo['name'],
                'passing_year' => $profile->graduation_year ?? 2026,
                'score_type' => 'CGPA',
                'score_value' => $profile->cgpa ?? 8.0,
                'is_current' => true,
            ]);
            EducationRecord::create([
                'student_profile_id' => $profile->id,
                'institution_name' => "Junior Science College, {$college['city']}",
                'degree' => 'Higher Secondary (12th)',
                'department' => 'Science (PCM)',
                'passing_year' => ($profile->graduation_year ?? 2026) - 4,
                'score_type' => 'Percentage',
                'score_value' => round(74 + ($seed % 21), 2),
                'is_current' => false,
            ]);
        }

        if ($profile->skills()->count() === 0 && $skills->isNotEmpty()) {
            $levels = ['Beginner', 'Intermediate', 'Advanced'];
            $chosen = $skills->values();
            $sync = [];
            for ($k = 0; $k < 5; $k++) {
                $sk = $chosen[($seed + $k * 3) % $chosen->count()];
                $sync[$sk->id] = ['proficiency_level' => $levels[($seed + $k) % 3]];
            }
            $profile->skills()->sync($sync);
        }

        if (! $profile->resume) {
            $resumeName = Str::slug($profile->enrollment_number ?? ('student-' . $profile->id)) . '-resume.pdf';
            Resume::create([
                'student_profile_id' => $profile->id,
                'file_path' => $demoResumePath,
                'original_name' => $resumeName,
                'mime_type' => 'application/pdf',
                'file_size' => Storage::disk('local')->size($demoResumePath) ?: 512,
            ]);
            ResumeHistory::create([
                'student_profile_id' => $profile->id,
                'file_path' => $demoResumePath,
                'original_name' => $resumeName,
                'mime_type' => 'application/pdf',
                'file_size' => Storage::disk('local')->size($demoResumePath) ?: 512,
                'is_active' => true,
            ]);
        }
    }

    private function seedJobsAndInternships(array $companies, array $recruiters): array
    {
        $approvedCompanies = array_values(array_filter($companies, fn (Company $c) => $c->verification_status === 'approved'));
        $categories = JobCategory::all();

        $jobTitles = [
            'Software Engineer', 'Java Developer', 'Python Developer', 'Full Stack Developer',
            'Frontend Developer', 'Backend Developer', 'AI/ML Engineer', 'Data Analyst',
            'Data Scientist', 'DevOps Engineer', 'UI/UX Designer', 'Cybersecurity Analyst',
            'Business Analyst', 'Mechanical Engineer', 'Electronics Engineer',
        ];

        $internshipTitles = [
            'AI/ML Intern', 'Python Developer Intern', 'Java Developer Intern', 'Web Developer Intern',
            'Data Analyst Intern', 'Full Stack Developer Intern', 'Software Testing Intern',
            'Cybersecurity Intern', 'Cloud Computing Intern', 'Business Development Intern',
        ];

        $workModes = ['onsite', 'hybrid', 'remote'];
        $jobTypes = ['full_time', 'full_time', 'full_time', 'part_time', 'contract'];
        $expLevels = ['Fresher', '0-1 Years', '1-3 Years'];
        $skillSets = [
            'PHP, Laravel, MySQL, JavaScript, Git',
            'Java, Spring Boot, SQL, REST APIs, Docker',
            'Python, Machine Learning, Pandas, SQL, Scikit-learn',
            'React, TypeScript, HTML, CSS, Node.js',
            'AWS, Docker, Linux, CI/CD, GitHub Actions',
            'Figma, UI/UX Research, Prototyping, HTML/CSS',
            'Network Security, SIEM, Python, Vulnerability Assessment',
            'CAD, SolidWorks, Manufacturing Quality, Thermodynamics',
            'Embedded C, Microcontrollers, PCB Design, IoT',
        ];

        $jobs = [];
        $internships = [];

        // 105 Job Listings
        for ($i = 1; $i <= 105; $i++) {
            $company = $approvedCompanies[($i - 1) % count($approvedCompanies)];
            $recruiter = $recruiters[$company->id];
            $baseTitle = $jobTitles[($i - 1) % count($jobTitles)];
            $title = $i <= count($jobTitles) ? $baseTitle : "{$baseTitle} (#{$i})";
            $category = $categories->isNotEmpty() ? $categories[$i % $categories->count()] : null;

            $status = match (true) {
                $i % 15 === 0 => 'closed',
                $i % 12 === 0 => 'draft',
                default => 'published',
            };

            $salaryMin = 400000 + (($i % 8) * 100000);
            $salaryMax = $salaryMin + 250000;
            $deadline = $status === 'closed' ? now()->subDays(($i % 10) + 1) : now()->addDays(15 + ($i % 45));

            $job = Job::updateOrCreate(
                ['company_id' => $company->id, 'title' => $title],
                [
                    'posted_by' => $recruiter->id,
                    'job_category_id' => $category?->id,
                    'employment_type' => $jobTypes[$i % count($jobTypes)],
                    'work_mode' => $workModes[$i % count($workModes)],
                    'location' => "{$company->city}, {$company->state}",
                    'description' => "Join {$company->name} in {$company->city} as a {$baseTitle}. Work on real-world enterprise systems with structured mentorship and career growth.",
                    'requirements' => 'Required skills: ' . $skillSets[$i % count($skillSets)] . '. Qualification: B.Tech / B.E. / MCA.',
                    'responsibilities' => 'Design, build, test, and maintain reliable software or engineering deliverables alongside senior team leads.',
                    'experience_level' => $expLevels[$i % count($expLevels)],
                    'salary_min' => $salaryMin,
                    'salary_max' => $salaryMax,
                    'openings' => ($i % 6) + 1,
                    'application_deadline' => $deadline->toDateString(),
                    'status' => $status,
                    'moderation_status' => 'approved',
                    'published_at' => $status === 'draft' ? null : now()->subDays($i % 20),
                ]
            );

            EligibilityCriteria::updateOrCreate(
                ['job_post_id' => $job->id],
                [
                    'min_cgpa' => [6.0, 6.5, 7.0, 7.5][$i % 4],
                    'max_backlogs' => $i % 3 === 0 ? 1 : 0,
                    'eligible_graduation_years' => [2025, 2026, 2027],
                    'additional_notes' => 'Qualification: B.Tech / B.E. / MCA / M.Tech',
                ]
            );

            $jobs[] = $job;
        }

        // 55 Internship Listings
        $durations = ['2 Months', '3 Months', '6 Months'];
        for ($i = 1; $i <= 55; $i++) {
            $company = $approvedCompanies[($i * 2) % count($approvedCompanies)];
            $recruiter = $recruiters[$company->id];
            $baseTitle = $internshipTitles[($i - 1) % count($internshipTitles)];
            $title = $i <= count($internshipTitles) ? $baseTitle : "{$baseTitle} (#{$i})";
            $category = $categories->isNotEmpty() ? $categories[$i % $categories->count()] : null;

            $status = match (true) {
                $i % 14 === 0 => 'closed',
                $i % 11 === 0 => 'draft',
                default => 'published',
            };

            $stipend = 10000 + (($i % 6) * 4000);
            $deadline = $status === 'closed' ? now()->subDays(($i % 8) + 1) : now()->addDays(12 + ($i % 35));

            $intern = Job::updateOrCreate(
                ['company_id' => $company->id, 'title' => $title],
                [
                    'posted_by' => $recruiter->id,
                    'job_category_id' => $category?->id,
                    'employment_type' => 'internship',
                    'work_mode' => $workModes[$i % count($workModes)],
                    'location' => "{$company->city}, {$company->state}",
                    'description' => "Hands-on campus internship at {$company->name} in {$company->city} for {$baseTitle} with PPO conversion opportunities.",
                    'requirements' => 'Required skills: ' . $skillSets[$i % count($skillSets)],
                    'responsibilities' => 'Collaborate with engineering mentors on live sprint tasks, documentation, and testing.',
                    'experience_level' => 'Fresher',
                    'stipend' => $stipend,
                    'duration' => $durations[$i % count($durations)],
                    'openings' => ($i % 5) + 1,
                    'application_deadline' => $deadline->toDateString(),
                    'status' => $status,
                    'moderation_status' => 'approved',
                    'published_at' => $status === 'draft' ? null : now()->subDays($i % 15),
                ]
            );

            EligibilityCriteria::updateOrCreate(
                ['job_post_id' => $intern->id],
                [
                    'min_cgpa' => [6.0, 6.5, 7.0][$i % 3],
                    'max_backlogs' => 1,
                    'eligible_graduation_years' => [2026, 2027],
                    'additional_notes' => 'Pre-final and final year students eligible.',
                ]
            );

            $internships[] = $intern;
        }

        return [$jobs, $internships];
    }

    private function seedPlacementDrives(User $officer, array $companies, array $allOpportunities, array $studentProfiles): array
    {
        $approvedCompanies = array_values(array_filter($companies, fn (Company $c) => $c->verification_status === 'approved'));
        $publishedOpps = array_values(array_filter($allOpportunities, fn (Job $j) => $j->status === 'published'));
        $cities = ['Kolhapur', 'Pune', 'Bengaluru', 'Mumbai'];
        $modes = ['onsite', 'hybrid', 'online'];
        $drives = [];

        for ($i = 1; $i <= 22; $i++) {
            $city = $cities[($i - 1) % count($cities)];
            $status = $i <= 12 ? 'upcoming' : ($i <= 17 ? 'ongoing' : 'completed');
            $driveDate = $status === 'completed' ? now()->subDays($i) : now()->addDays($i * 2);
            $regDeadline = $driveDate->copy()->subDays(2);

            $drive = PlacementDrive::updateOrCreate(
                ['title' => "Campus Placement Drive #{$i} - {$city} Chapter"],
                [
                    'created_by' => $officer->id,
                    'description' => "Multi-company campus recruitment drive hosted for {$city} region hiring partners across software, AI/ML, and core engineering.",
                    'drive_date' => $driveDate->toDateString(),
                    'end_date' => $driveDate->copy()->addDay()->toDateString(),
                    'venue' => "{$city} Central Placement Auditorium",
                    'mode' => $modes[$i % count($modes)],
                    'min_cgpa' => [6.5, 7.0, 7.5][$i % 3],
                    'max_backlogs' => $i % 2,
                    'eligible_graduation_years' => [2026, 2027],
                    'registration_deadline' => $regDeadline->toDateString(),
                    'status' => $status,
                ]
            );

            $syncCompanies = [];
            for ($k = 0; $k < 3; $k++) {
                $comp = $approvedCompanies[($i * 3 + $k) % count($approvedCompanies)];
                $opp = collect($publishedOpps)->firstWhere('company_id', $comp->id);
                $syncCompanies[$comp->id] = [
                    'job_post_id' => $opp?->id,
                    'notes' => 'Participating campus partner',
                ];
            }
            $drive->companies()->sync($syncCompanies);

            $regStatuses = ['registered', 'attended', 'shortlisted', 'selected'];
            for ($s = 0; $s < 6; $s++) {
                $stu = $studentProfiles[($i * 5 + $s) % count($studentProfiles)];
                DriveRegistration::updateOrCreate(
                    ['placement_drive_id' => $drive->id, 'student_profile_id' => $stu->id],
                    ['status' => $regStatuses[($i + $s) % count($regStatuses)]]
                );
            }

            $drives[] = $drive;
        }

        return $drives;
    }

    private function seedApplications(array $allOpportunities, array $studentProfiles, array $recruiters): array
    {
        $published = array_values(array_filter($allOpportunities, fn (Job $j) => $j->status === 'published'));
        $applications = [];

        // Status distribution: ensures plenty of interview_scheduled (60+) & selected/offered (36+)
        $statusPool = [
            'applied', 'under_review', 'shortlisted',
            'interview_scheduled', 'interview_scheduled', 'interview_scheduled',
            'selected', 'selected', 'offered',
            'rejected', 'withdrawn',
        ];

        $remarksMap = [
            'applied' => 'Application received and queued for screening.',
            'under_review' => 'Profile under review by technical hiring team.',
            'shortlisted' => 'Candidate shortlisted based on CGPA and skill match.',
            'interview_scheduled' => 'Shortlisted for upcoming interview rounds.',
            'selected' => 'Cleared technical and HR evaluation rounds.',
            'offered' => 'Formal placement offer issued to candidate.',
            'rejected' => 'Does not match current role requirements.',
            'withdrawn' => 'Withdrawn by candidate prior to interview.',
        ];

        // Generate 190 deterministic unique (job_post_id, student_profile_id) applications
        $oppCount = count($published);
        $stuCount = count($studentProfiles);

        for ($i = 0; $i < 190; $i++) {
            $job = $published[$i % $oppCount];
            // Offset student index by stride so pairs never collide across passes
            $stuIndex = ($i + intval($i / $oppCount) * 7) % $stuCount;
            $student = $studentProfiles[$stuIndex];
            $status = $statusPool[$i % count($statusPool)];
            $recruiter = $recruiters[$job->company_id] ?? null;
            $appliedAt = now()->subDays(($i % 30) + 1);

            $app = Application::updateOrCreate(
                ['job_post_id' => $job->id, 'student_profile_id' => $student->id],
                [
                    'resume_id' => $student->resume?->id,
                    'resume_snapshot_path' => $student->resume?->file_path,
                    'resume_snapshot_name' => $student->resume?->original_name,
                    'cover_letter' => "I am excited to apply for the {$job->title} opportunity at {$job->company->name}.",
                    'status' => $status,
                    'status_remarks' => $remarksMap[$status],
                    'reviewed_by' => $status === 'applied' ? null : $recruiter?->id,
                    'reviewed_at' => $status === 'applied' ? null : $appliedAt->copy()->addDays(1),
                ]
            );
            Application::where('id', $app->id)->update(['created_at' => $appliedAt]);

            $applications[] = $app->fresh(['job.company', 'studentProfile.user']);
        }

        return $applications;
    }

    private function seedInterviews(array $applications, array $recruiters): array
    {
        $eligibleApps = array_values(array_filter(
            $applications,
            fn (Application $a) => in_array($a->status, ['interview_scheduled', 'selected', 'offered', 'shortlisted'], true)
        ));

        $rounds = ['Aptitude Test', 'Technical Round 1', 'Technical Round 2', 'HR Interview', 'Final Interview'];
        $types = ['online', 'technical', 'in_person', 'hr', 'phone'];
        $recommendations = ['strongly_recommend', 'recommend', 'neutral', 'do_not_recommend'];

        $interviews = [];
        $limit = min(65, count($eligibleApps));

        for ($i = 0; $i < $limit; $i++) {
            $app = $eligibleApps[$i];
            $recruiter = $recruiters[$app->job->company_id] ?? User::first();
            $isUpcoming = $i % 2 === 0;
            $scheduledAt = $isUpcoming
                ? now()->addDays(($i % 14) + 1)->setTime(10 + ($i % 6), 0)
                : now()->subDays(($i % 10) + 1)->setTime(11 + ($i % 5), 30);

            $status = match (true) {
                $i % 15 === 0 => 'cancelled',
                $i % 9 === 0 && $isUpcoming => 'rescheduled',
                ! $isUpcoming => 'completed',
                default => 'scheduled',
            };

            $result = $status === 'completed'
                ? (in_array($app->status, ['selected', 'offered'], true) ? 'passed' : ($i % 5 === 0 ? 'failed' : 'passed'))
                : 'pending';

            $round = $rounds[$i % count($rounds)];

            $interview = Interview::updateOrCreate(
                ['application_id' => $app->id, 'round_name' => $round],
                [
                    'scheduled_by' => $recruiter->id,
                    'interview_type' => $types[$i % count($types)],
                    'scheduled_at' => $scheduledAt,
                    'duration_minutes' => [30, 45, 60][$i % 3],
                    'meeting_link' => $types[$i % count($types)] === 'in_person' ? null : "https://meet.demo-careerconnect.test/room-{$app->id}",
                    'location' => $types[$i % count($types)] === 'in_person' ? "{$app->job->company->city} Campus Placement Hall" : 'Online Video Conference',
                    'instructions' => 'Keep your college ID card, updated resume, and academic transcripts ready.',
                    'status' => $status,
                    'result' => $result,
                ]
            );

            if ($status === 'completed') {
                InterviewFeedback::updateOrCreate(
                    ['interview_id' => $interview->id],
                    [
                        'evaluator_id' => $recruiter->id,
                        'technical_rating' => 3 + ($i % 3),
                        'communication_rating' => 3 + (($i + 1) % 3),
                        'overall_rating' => 3 + (($i + 2) % 3),
                        'recommendation' => $result === 'passed' ? $recommendations[$i % 2] : $recommendations[2 + ($i % 2)],
                        'comments' => $result === 'passed'
                            ? 'Strong analytical fundamentals and clear project explanation.'
                            : 'Needs further improvement in core problem-solving depth.',
                    ]
                );
            }

            $interviews[] = $interview;
        }

        return $interviews;
    }

    private function seedOffers(array $applications, array $recruiters): array
    {
        $offerCandidates = array_values(array_filter(
            $applications,
            fn (Application $a) => in_array($a->status, ['selected', 'offered'], true)
        ));

        $offerStatuses = ['pending', 'accepted', 'accepted', 'rejected', 'expired'];
        $offers = [];
        $limit = min(40, count($offerCandidates));

        for ($i = 0; $i < $limit; $i++) {
            $app = $offerCandidates[$i];
            $recruiter = $recruiters[$app->job->company_id] ?? User::first();
            $status = $offerStatuses[$i % count($offerStatuses)];

            $package = $app->job->employment_type === 'internship'
                ? (float) (($app->job->stipend ?? 20000) * 12)
                : (float) ($app->job->salary_max ?? 650000);

            $offerDate = now()->subDays(($i % 15) + 3);
            $expiryDate = $status === 'expired' ? now()->subDays(1) : now()->addDays(14 + ($i % 15));

            $offer = Offer::updateOrCreate(
                ['application_id' => $app->id],
                [
                    'issued_by' => $recruiter->id,
                    'company_id' => $app->job->company_id,
                    'student_profile_id' => $app->student_profile_id,
                    'job_title' => $app->job->title,
                    'salary_package' => $package,
                    'joining_date' => now()->addMonths(2)->addDays($i % 20)->toDateString(),
                    'expiry_date' => $expiryDate->toDateString(),
                    'location' => $app->job->location ?? "{$app->job->company->city}, {$app->job->company->state}",
                    'terms' => 'Standard full-time/internship onboarding subject to final semester degree verification.',
                    'status' => $status,
                    'student_response_note' => match ($status) {
                        'accepted' => 'Thank you for the opportunity. Excited to join!',
                        'rejected' => 'Declined due to another accepted offer.',
                        default => null,
                    },
                    'responded_at' => in_array($status, ['accepted', 'rejected'], true) ? $offerDate->copy()->addDays(2) : null,
                ]
            );
            Offer::where('id', $offer->id)->update(['created_at' => $offerDate]);

            if ($status === 'accepted') {
                $app->studentProfile->update(['placement_status' => 'placed']);
                $app->update(['status' => 'offered']);
            }

            $offers[] = $offer;
        }

        return $offers;
    }

    private function seedAnnouncements(User $officer, array $drives): void
    {
        $items = [
            ['title' => 'Campus Recruitment Drive Registrations Open', 'audience' => 'students', 'pinned' => true],
            ['title' => 'Pre-Placement Resume Verification Schedule', 'audience' => 'eligible_students', 'pinned' => true],
            ['title' => 'Recruiter Campus Onboarding Guidelines 2026', 'audience' => 'recruiters', 'pinned' => false],
            ['title' => 'Mock Aptitude & Technical Assessment Week', 'audience' => 'all', 'pinned' => false],
        ];

        foreach ($items as $idx => $item) {
            Announcement::firstOrCreate(
                ['title' => $item['title']],
                [
                    'created_by' => $officer->id,
                    'placement_drive_id' => $drives[$idx % count($drives)]->id ?? null,
                    'message' => "{$item['title']} — Check the CareerConnect portal for detailed dates, eligibility criteria, and registration steps.",
                    'audience' => $item['audience'],
                    'is_pinned' => $item['pinned'],
                    'published_at' => now()->subDays($idx + 1),
                ]
            );
        }
    }

    private function seedNotifications(
        array $studentProfiles,
        array $recruiters,
        array $officers,
        array $opportunities,
        array $applications,
        array $interviews,
        array $offers,
        array $drives,
        array $companies
    ): void {
        $rows = [];
        $recruiterList = array_values($recruiters);

        for ($i = 1; $i <= 120; $i++) {
            $kind = $i % 8;
            $notifiable = match ($kind) {
                0, 1, 2, 3, 4 => $studentProfiles[$i % count($studentProfiles)]->user,
                5, 6 => $recruiterList[$i % count($recruiterList)],
                default => $officers[$i % count($officers)],
            };

            [$title, $message, $category, $url] = match ($kind) {
                0 => [
                    'New Job Published',
                    "New opportunity '{$opportunities[$i % count($opportunities)]->title}' is open for applications.",
                    'job',
                    '/student/jobs',
                ],
                1 => [
                    'Application Submitted',
                    'Your application has been successfully submitted to the recruiter.',
                    'application',
                    '/student/applications',
                ],
                2 => [
                    'Application Shortlisted',
                    'Congratulations! Your profile has been shortlisted for the next stage.',
                    'application',
                    '/student/applications',
                ],
                3 => [
                    'Interview Scheduled',
                    'An interview round has been scheduled. Review date, time, and meeting link.',
                    'interview',
                    '/student/interviews',
                ],
                4 => [
                    'Offer Received',
                    'You have received a campus placement offer. Please review before expiry.',
                    'offer',
                    '/student/offers',
                ],
                5 => [
                    'Offer Accepted by Candidate',
                    'A selected candidate has accepted your placement offer.',
                    'offer',
                    '/recruiter/offers',
                ],
                6 => [
                    'Company Verified',
                    "Company '{$companies[$i % count($companies)]->name}' verification status updated.",
                    'verification',
                    '/recruiter/company-profile',
                ],
                default => [
                    'Placement Drive Announced',
                    "Placement drive '{$drives[$i % count($drives)]->title}' is open for student registration.",
                    'drive',
                    '/placement-officer/drives',
                ],
            };

            $hash = md5("careerconnect-demo-notification-{$i}");
            $uuid = sprintf(
                '%s-%s-%s-%s-%s',
                substr($hash, 0, 8),
                substr($hash, 8, 4),
                substr($hash, 12, 4),
                substr($hash, 16, 4),
                substr($hash, 20, 12)
            );

            $createdAt = now()->subHours($i * 3);

            $rows[] = [
                'id' => $uuid,
                'type' => CareerConnectNotification::class,
                'notifiable_type' => User::class,
                'notifiable_id' => $notifiable->id,
                'data' => json_encode([
                    'title' => $title,
                    'message' => $message,
                    'category' => $category,
                    'action_url' => $url,
                    'meta' => ['demo_index' => $i],
                ]),
                'read_at' => $i % 3 === 0 ? $createdAt->copy()->addHours(1) : null,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ];
        }

        foreach (array_chunk($rows, 50) as $chunk) {
            DB::table('notifications')->upsert(
                $chunk,
                ['id'],
                ['data', 'read_at', 'updated_at']
            );
        }
    }

    private function seedActivityLogs(
        array $studentProfiles,
        array $recruiters,
        array $officers,
        array $companies,
        array $opportunities,
        array $applications,
        array $interviews,
        array $offers,
        array $drives
    ): void {
        $recruiterList = array_values($recruiters);

        for ($i = 1; $i <= 120; $i++) {
            $kind = $i % 8;

            [$actor, $action, $subject, $description] = match ($kind) {
                0 => [
                    $recruiterList[$i % count($recruiterList)],
                    'job.created',
                    $opportunities[$i % count($opportunities)],
                    "Demo Log #{$i}: Published opportunity '{$opportunities[$i % count($opportunities)]->title}'.",
                ],
                1 => [
                    $studentProfiles[$i % count($studentProfiles)]->user,
                    'application.submitted',
                    $applications[$i % count($applications)],
                    "Demo Log #{$i}: Student submitted application #{$applications[$i % count($applications)]->id}.",
                ],
                2 => [
                    $recruiterList[$i % count($recruiterList)],
                    'application.status_updated',
                    $applications[$i % count($applications)],
                    "Demo Log #{$i}: Application #{$applications[$i % count($applications)]->id} shortlisted.",
                ],
                3 => [
                    $recruiterList[$i % count($recruiterList)],
                    'interview.scheduled',
                    $interviews[$i % count($interviews)],
                    "Demo Log #{$i}: Scheduled interview #{$interviews[$i % count($interviews)]->id}.",
                ],
                4 => [
                    $recruiterList[$i % count($recruiterList)],
                    'offer.issued',
                    $offers[$i % count($offers)],
                    "Demo Log #{$i}: Issued offer #{$offers[$i % count($offers)]->id}.",
                ],
                5 => [
                    $studentProfiles[$i % count($studentProfiles)]->user,
                    'offer.accepted',
                    $offers[$i % count($offers)],
                    "Demo Log #{$i}: Student responded to offer #{$offers[$i % count($offers)]->id}.",
                ],
                6 => [
                    $officers[$i % count($officers)],
                    'drive.created',
                    $drives[$i % count($drives)],
                    "Demo Log #{$i}: Managed placement drive '{$drives[$i % count($drives)]->title}'.",
                ],
                default => [
                    $officers[$i % count($officers)],
                    'company.moderated',
                    $companies[$i % count($companies)],
                    "Demo Log #{$i}: Reviewed company '{$companies[$i % count($companies)]->name}'.",
                ],
            };

            $log = ActivityLog::firstOrCreate(
                ['action' => $action, 'description' => $description],
                [
                    'user_id' => $actor->id,
                    'subject_type' => $subject::class,
                    'subject_id' => $subject->getKey(),
                    'metadata' => ['demo' => true, 'seq' => $i],
                    'ip_address' => '127.0.0.1',
                    'user_agent' => 'CareerConnect Demo Seeder',
                ]
            );
            ActivityLog::where('id', $log->id)->update(['created_at' => now()->subHours($i * 2)]);
        }
    }
}
