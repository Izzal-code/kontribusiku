<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class KontribusikuWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_login(): void
    {
        $response = $this->post('/register', [
            'name' => 'Mahasiswa Baru',
            'email' => 'mahasiswa@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertDatabaseHas('users', ['email' => 'mahasiswa@example.com']);
        $this->assertAuthenticated();
    }

    public function test_project_members_can_view_but_not_edit_non_owned_project(): void
    {
        $leader = User::factory()->create(['role' => User::ROLE_PROJECT_LEADER]);
        $member = User::factory()->create(['role' => User::ROLE_MEMBER]);

        $project = Project::factory()->create(['leader_id' => $leader->id, 'status' => 'active']);
        $project->members()->attach($member->id, ['role_in_project' => 'member', 'joined_at' => now()]);

        $this->actingAs($member)->get('/projects/'.$project->id)->assertOk();
        $this->actingAs($member)->get('/projects/'.$project->id.'/edit')->assertForbidden();
        $this->actingAs($member)->get('/projects/create')->assertForbidden();
        $this->actingAs($member)->get('/tasks/create')->assertForbidden();
        $this->actingAs($member)->get('/members/create')->assertForbidden();

        $this->actingAs($leader)->post('/members', [
            'name' => 'Administrator Palsu',
            'email' => 'admin.palsu@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => User::ROLE_ADMINISTRATOR,
            'project_id' => $project->id,
        ])->assertForbidden();
        $this->assertDatabaseMissing('users', ['email' => 'admin.palsu@example.com']);
    }

    public function test_leader_can_create_member_account_and_attach_to_project_from_website(): void
    {
        $leader = User::factory()->create(['role' => User::ROLE_PROJECT_LEADER]);
        $project = Project::factory()->create(['leader_id' => $leader->id, 'status' => 'active']);

        $response = $this->actingAs($leader)->post('/members', [
            'name' => 'Anggota Baru',
            'email' => 'anggota.baru@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => User::ROLE_MEMBER,
            'project_id' => $project->id,
        ]);

        $response->assertRedirect('/members');
        $this->assertDatabaseHas('users', ['email' => 'anggota.baru@example.com']);
        $this->assertDatabaseHas('project_members', [
            'project_id' => $project->id,
            'user_id' => User::where('email', 'anggota.baru@example.com')->value('id'),
        ]);
    }

    public function test_all_primary_navigation_pages_render_for_an_authenticated_user(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMINISTRATOR]);
        $project = Project::factory()->create([
            'leader_id' => $admin->id,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(10)->toDateString(),
        ]);
        $task = Task::factory()->create([
            'project_id' => $project->id,
            'created_by' => $admin->id,
            'assignee_id' => $admin->id,
            'label' => 'Bug',
            'start_date' => now()->toDateString(),
            'due_date' => now()->addDays(5)->toDateString(),
        ]);
        Task::factory()->create([
            'project_id' => $project->id,
            'created_by' => $admin->id,
            'assignee_id' => $admin->id,
            'title' => 'Separate issue to filter',
            'label' => 'Feature',
        ]);

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertOk();
        $this->get('/tasks')
            ->assertOk()
            ->assertSee('Issue board')
            ->assertSee('In Review')
            ->assertSee('In Progress')
            ->assertSee('Todo')
            ->assertSee('Done');
        $this->get('/tasks?label=Bug&search='.$task->id)
            ->assertOk()
            ->assertSee($task->title)
            ->assertDontSee('Separate issue to filter');
        $this->get('/activities')->assertOk()->assertSee('Recent history');
        $this->get('/projects')->assertOk();
        $this->get('/members')->assertOk();
        $this->get('/tasks')->assertOk();
        $this->get('/reports')->assertOk();
        $this->get('/profile')->assertOk();
        $this->get('/projects/'.$project->id)->assertOk();
        $this->get('/tasks/'.$task->id)->assertOk();
    }

    public function test_dashboard_shows_real_statistics_for_projects_the_member_can_access(): void
    {
        $leader = User::factory()->create(['role' => User::ROLE_PROJECT_LEADER]);
        $member = User::factory()->create(['role' => User::ROLE_MEMBER]);
        $otherLeader = User::factory()->create(['role' => User::ROLE_PROJECT_LEADER]);
        $visibleProject = Project::factory()->create(['leader_id' => $leader->id, 'status' => 'active']);
        $visibleProject->members()->attach($member->id, ['role_in_project' => 'member', 'joined_at' => now()]);
        $hiddenProject = Project::factory()->create(['leader_id' => $otherLeader->id, 'status' => 'active']);
        ActivityLog::record('project_updated', $leader, 'Project activity available to the user', $visibleProject);
        ActivityLog::record('project_updated', $otherLeader, 'Private project activity', $hiddenProject);

        Task::factory()->create([
            'project_id' => $visibleProject->id,
            'created_by' => $leader->id,
            'assignee_id' => $member->id,
            'status' => 'approved',
            'due_date' => now()->addDays(2)->toDateString(),
        ]);
        Task::factory()->create([
            'project_id' => $visibleProject->id,
            'created_by' => $leader->id,
            'assignee_id' => $leader->id,
            'status' => 'waiting_review',
            'due_date' => now()->addDays(1)->toDateString(),
        ]);
        Task::factory()->create([
            'project_id' => $hiddenProject->id,
            'created_by' => $otherLeader->id,
            'assignee_id' => $otherLeader->id,
            'status' => 'approved',
            'due_date' => now()->addDay()->toDateString(),
        ]);

        $this->actingAs($member)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Welcome back, '.$member->name)
            ->assertSee($visibleProject->name)
            ->assertDontSee($hiddenProject->name)
            ->assertSee('1 of 2 issues approved')
            ->assertSee('Upcoming deadlines')
            ->assertSee('Team contributions');

        $this->get('/activities')
            ->assertOk()
            ->assertSee('Project activity available to the user')
            ->assertDontSee('Private project activity');
    }

    public function test_issue_status_endpoint_authorizes_and_enforces_review_before_done(): void
    {
        $leader = User::factory()->create(['role' => User::ROLE_PROJECT_LEADER]);
        $member = User::factory()->create(['role' => User::ROLE_MEMBER]);
        $outsider = User::factory()->create(['role' => User::ROLE_MEMBER]);
        $project = Project::factory()->create(['leader_id' => $leader->id, 'status' => 'active']);
        $project->members()->attach($member->id, ['role_in_project' => 'member', 'joined_at' => now()]);
        $task = Task::factory()->create([
            'project_id' => $project->id,
            'created_by' => $leader->id,
            'assignee_id' => $member->id,
            'status' => 'not_started',
        ]);

        $this->actingAs($outsider)
            ->patchJson('/tasks/'.$task->id.'/status', ['status' => 'in_progress'])
            ->assertForbidden();
        $this->actingAs($member)
            ->patchJson('/tasks/'.$task->id.'/status', ['status' => 'approved'])
            ->assertUnprocessable()
            ->assertJsonPath('message', 'This issue can only be marked Done after its evidence is approved.');
        $this->patchJson('/tasks/'.$task->id.'/status', ['status' => 'waiting_review'])
            ->assertUnprocessable()
            ->assertJsonPath('message', 'Submit work evidence before moving this issue to In Review.');
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'status' => 'not_started']);

        $this->patchJson('/tasks/'.$task->id.'/status', ['status' => 'in_progress'])
            ->assertOk()
            ->assertJsonPath('status', 'in_progress');
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'status' => 'in_progress']);
        $this->get('/tasks?view=list&search='.$task->id)
            ->assertOk()
            ->assertSee($task->title)
            ->assertSee('In Progress');
        $this->assertDatabaseHas('activity_logs', [
            'activity_type' => 'task_status_changed',
            'subject_id' => $task->id,
            'summary' => 'Issue status changed to In Progress: '.$task->title,
        ]);
    }

    public function test_user_can_submit_evidence_and_leader_can_approve_it(): void
    {
        $leader = User::factory()->create(['role' => User::ROLE_PROJECT_LEADER]);
        $member = User::factory()->create(['role' => User::ROLE_MEMBER]);

        $project = Project::factory()->create(['leader_id' => $leader->id, 'status' => 'active']);
        $project->members()->attach($member->id, ['role_in_project' => 'member', 'joined_at' => now()]);

        $task = Task::factory()->create([
            'project_id' => $project->id,
            'created_by' => $leader->id,
            'assignee_id' => $member->id,
            'status' => 'in_progress',
        ]);

        $this->actingAs($member)->post('/tasks/'.$task->id.'/evidence', [
            'title' => 'Bukti pengerjaan halaman utama',
            'description' => 'Halaman utama sudah selesai dibuat.',
            'evidence_type' => 'document',
            'external_url' => 'https://example.com/demo',
        ])->assertRedirect('/tasks/'.$task->id);

        $evidence = $task->fresh()->evidences()->first();
        $this->assertNotNull($evidence);

        $this->actingAs($leader)->get('/tasks/'.$task->id)->assertOk()->assertSee('Review this submission');

        $this->actingAs($leader)->post('/evidences/'.$evidence->id.'/review', [
            'decision' => 'approved',
            'comment' => 'Bukti sesuai dengan kriteria penyelesaian.',
        ])->assertRedirect('/tasks/'.$task->id);

        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'status' => 'approved']);
        $this->assertDatabaseHas('work_evidence', ['id' => $evidence->id, 'status' => 'approved']);
    }
}
