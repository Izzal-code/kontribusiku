<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\EvidenceReview;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Models\WorkEvidence;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@kontribusiku.test'],
            ['name' => 'Administrator', 'password' => Hash::make('password123'), 'role' => User::ROLE_ADMINISTRATOR]
        );

        $leader = User::firstOrCreate(
            ['email' => 'ketua@kontribusiku.test'],
            ['name' => 'Ketua Proyek', 'password' => Hash::make('password123'), 'role' => User::ROLE_PROJECT_LEADER]
        );

        $member1 = User::firstOrCreate(
            ['email' => 'analisis@kontribusiku.test'],
            ['name' => 'Ana Analisis', 'password' => Hash::make('password123'), 'role' => User::ROLE_MEMBER]
        );

        $member2 = User::firstOrCreate(
            ['email' => 'uiux@kontribusiku.test'],
            ['name' => 'Budi Desain', 'password' => Hash::make('password123'), 'role' => User::ROLE_MEMBER]
        );

        $member3 = User::firstOrCreate(
            ['email' => 'frontend@kontribusiku.test'],
            ['name' => 'Citra Frontend', 'password' => Hash::make('password123'), 'role' => User::ROLE_MEMBER]
        );

        $member4 = User::firstOrCreate(
            ['email' => 'backend@kontribusiku.test'],
            ['name' => 'Dedi Backend', 'password' => Hash::make('password123'), 'role' => User::ROLE_MEMBER]
        );

        $member5 = User::firstOrCreate(
            ['email' => 'testing@kontribusiku.test'],
            ['name' => 'Eka Testing', 'password' => Hash::make('password123'), 'role' => User::ROLE_MEMBER]
        );

        $project = Project::firstOrCreate(
            ['code' => 'KAMPUS-INFO'],
            [
                'name' => 'Pengembangan Website Informasi Kampus',
                'description' => 'Proyek pengembangan website informasi kampus untuk menampilkan berita, profil, dan layanan akademik.',
                'objective' => 'Menyediakan portal informasi kampus yang rapi, mudah dipelajari, dan dapat diakses oleh mahasiswa dan dosen.',
                'start_date' => now()->subDays(20)->toDateString(),
                'end_date' => now()->addDays(30)->toDateString(),
                'status' => 'active',
                'leader_id' => $leader->id,
            ]
        );

        $project->members()->syncWithoutDetaching([
            $leader->id => ['role_in_project' => 'leader', 'joined_at' => now()],
            $member1->id => ['role_in_project' => 'member', 'joined_at' => now()],
            $member2->id => ['role_in_project' => 'member', 'joined_at' => now()],
            $member3->id => ['role_in_project' => 'member', 'joined_at' => now()],
            $member4->id => ['role_in_project' => 'member', 'joined_at' => now()],
            $member5->id => ['role_in_project' => 'member', 'joined_at' => now()],
        ]);

        $tasks = [
            ['title' => 'Analisis kebutuhan', 'assignee_id' => $member1->id, 'status' => 'approved', 'priority' => 'high'],
            ['title' => 'Perancangan UI/UX', 'assignee_id' => $member2->id, 'status' => 'waiting_review', 'priority' => 'high'],
            ['title' => 'Implementasi frontend', 'assignee_id' => $member3->id, 'status' => 'in_progress', 'priority' => 'critical'],
            ['title' => 'Implementasi backend', 'assignee_id' => $member4->id, 'status' => 'needs_revision', 'priority' => 'critical'],
            ['title' => 'Pengujian aplikasi', 'assignee_id' => $member5->id, 'status' => 'not_started', 'priority' => 'medium'],
            ['title' => 'Penyusunan dokumentasi', 'assignee_id' => $member1->id, 'status' => 'approved', 'priority' => 'medium'],
        ];

        foreach ($tasks as $index => $taskData) {
            $task = Task::firstOrCreate(
                ['project_id' => $project->id, 'title' => $taskData['title']],
                [
                    'created_by' => $leader->id,
                    'assignee_id' => $taskData['assignee_id'],
                    'description' => 'Tugas demo untuk menunjukkan alur KontribusiKu.',
                    'completion_criteria' => 'Kriteria penyelesaian sesuai kebutuhan modul demo.',
                    'priority' => $taskData['priority'],
                    'status' => $taskData['status'],
                    'start_date' => now()->subDays(15 - $index)->toDateString(),
                    'due_date' => now()->addDays(10 + $index)->toDateString(),
                ]
            );

            if ($task->status === 'approved' || $task->status === 'waiting_review' || $task->status === 'needs_revision') {
                $evidence = WorkEvidence::firstOrCreate(
                    ['task_id' => $task->id, 'title' => 'Bukti '.$task->title],
                    [
                        'user_id' => $task->assignee_id,
                        'description' => 'Bukti kerja yang dikirim untuk review.',
                        'evidence_type' => 'document',
                        'version' => 1,
                        'status' => $task->status === 'approved' ? 'approved' : 'submitted',
                    ]
                );

                if ($task->status === 'approved') {
                    EvidenceReview::firstOrCreate(
                        ['evidence_id' => $evidence->id, 'reviewer_id' => $leader->id],
                        ['decision' => 'approved', 'comment' => 'Hasil pekerjaan sesuai kebutuhan.', 'reviewed_at' => now()]
                    );
                    $evidence->update(['status' => 'approved']);
                }
            }
        }

        ActivityLog::record('project_created', $leader, 'Proyek demo disiapkan untuk KontribusiKu', $project, ['code' => $project->code]);
    }
}
