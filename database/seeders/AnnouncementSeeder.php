<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $announcements = [
            ['Enrollment for Second Semester Now Open',
                'All students are advised that enrollment for AY 2026-2027 Second Semester is now open. Complete your enrollment on or before December 30, 2026.',
                'Academic', 'high', true, '2026-12-30 23:59:59'],
            ['Campus WiFi Maintenance — October 10',
                'The campus WiFi will undergo maintenance on October 10 from 12:00 AM to 4:00 AM. Internet will be temporarily unavailable.',
                'IT Services', 'medium', false, '2026-10-10 04:00:00'],
            ['Foundation Week Activities — October 18-22',
                'Join us for a week-long celebration! Activities: sports festival, cultural night, academic quiz bowl, food bazaar, and alumni homecoming.',
                'Events', 'medium', true, '2026-10-22 23:59:59'],
            ['Scholarship Application Period Open',
                'OSS accepts scholarship applications for 2nd Semester: Academic Excellence, Financial Assistance, Sports. Submit by November 15.',
                'Financial Aid', 'high', false, '2026-11-15 17:00:00'],
            ['Library Hours Extended During Exam Week',
                'Library extends hours to 6AM-10PM weekdays and 8AM-6PM weekends during examination week November 25-29.',
                'Academic', 'low', false, '2026-11-29 23:59:59'],
        ];

        foreach ($announcements as [$title, $body, $cat, $pri, $pin, $exp]) {
            Announcement::firstOrCreate(['title' => $title], [
                'user_id' => $admin->id,
                'title' => $title,
                'body' => $body,
                'category' => $cat,
                'priority' => $pri,
                'is_pinned' => $pin,
                'expires_at' => $exp,
            ]);
        }

        $this->command->info('✅ Announcements seeded (5 records).');
    }
}