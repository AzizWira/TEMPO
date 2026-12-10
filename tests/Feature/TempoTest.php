<?php
namespace Tests\Feature;

use App\Models\{Attendance, DailyChecklist, ImprovementPlan, LearningProgress, Reflection, User};
use App\Support\Tempo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TempoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(\Carbon\Carbon::parse('2026-12-08 09:00:00'));
    }
    private function employee(): User { return User::factory()->create(); }
    private function supervisor(): User
    {
        $user = $this->employee();
        $user->forceFill(['role' => 'supervisor'])->save();
        return $user;
    }
    public function test_login_validates_credentials_and_redirects_to_the_correct_role(): void
    {
        $user = $this->employee();
        $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/beranda');
        $this->assertAuthenticatedAs($user);
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
        $supervisor = $this->supervisor();
        $this->post('/login', ['email' => $supervisor->email, 'password' => 'password'])->assertRedirect('/supervisor');
    }
    public function test_all_employee_pages_and_five_lessons_render(): void
    {
        $this->actingAs($this->employee());
        foreach (['beranda','edukasi','target','pengingat','progres','progres?periode=bulan','evaluasi','rencana','profil'] as $url) $this->get('/'.$url)->assertOk();
        foreach (range(1,5) as $lesson) $this->get('/edukasi/'.$lesson)->assertOk()->assertSee(Tempo::lessons()[$lesson]['title']);
        $this->get('/edukasi/6')->assertNotFound();
    }
    public function test_roles_are_enforced_and_supervisor_cannot_write_employee_data(): void
    {
        $employee = $this->employee();
        $this->get('/beranda')->assertRedirect('/login');
        $this->actingAs($employee)->get('/supervisor')->assertForbidden();
        $this->get('/supervisor/karyawan/'.$employee->id)->assertForbidden();
        $this->actingAs($this->supervisor())->get('/supervisor')->assertOk();
        $this->get('/supervisor/karyawan/'.$employee->id)->assertOk();
        foreach (['beranda','evaluasi','rencana'] as $url) $this->get('/'.$url)->assertForbidden();
        foreach (['target','pengingat','evaluasi','rencana','edukasi/1','profil'] as $url) $this->post('/'.$url, [])->assertForbidden();
    }
    public function test_target_changes_are_validated_and_do_not_rewrite_attendance_history(): void
    {
        $user = $this->employee();
        Attendance::create(['user_id'=>$user->id,'date'=>today(),'target_time'=>'07:45','arrival_time'=>'07:50','status'=>'late']);
        $this->actingAs($user)->post('/target', ['target_time'=>'09:00','preparation_minutes'=>30])->assertSessionHasErrors('target_time');
        $this->post('/target', ['target_time'=>'07:30','preparation_minutes'=>60,'reminder_enabled'=>'1'])->assertSessionHasNoErrors();
        $this->assertSame('07:30', substr($user->fresh()->target_time,0,5));
        $this->assertSame('06:30', Tempo::reminderTime($user->fresh()));
        $this->assertDatabaseHas('attendances',['user_id'=>$user->id,'status'=>'late']);
        $this->assertSame('07:45',substr(Attendance::first()->target_time,0,5));
    }
    public function test_forms_save_only_for_authenticated_employee_and_escape_notes(): void
    {
        $owner = $this->employee(); $other = $this->employee();
        $this->actingAs($owner)->post('/evaluasi',['reason'=>'Transportasi','effort'=>4,'notes'=>'<script>alert(1)</script>','user_id'=>$other->id])->assertRedirect('/rencana');
        $this->assertDatabaseHas('reflections',['user_id'=>$owner->id,'effort'=>4]);
        $this->assertDatabaseMissing('reflections',['user_id'=>$other->id]);
        $this->get('/evaluasi')->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;',false)->assertDontSee('<script>alert(1)</script>',false);
        $this->post('/rencana',['actions'=>[Tempo::ACTIONS[0]],'notes'=>'Berangkat 07.00'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('improvement_plans',['user_id'=>$owner->id]);
        $this->post('/rencana',['actions'=>['invalid']])->assertSessionHasErrors('actions.0');
        $this->actingAs($other)->get('/evaluasi')->assertDontSee('&lt;script&gt;alert(1)&lt;/script&gt;',false);
        $this->actingAs($this->supervisor())->get('/supervisor/karyawan/'.$owner->id)->assertSee('Berangkat 07.00');
    }
    public function test_checklist_persists_per_day_and_can_be_cleared(): void
    {
        $user = $this->employee();
        $this->actingAs($user)->post('/pengingat',['items'=>['0','2']])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertCount(2,DailyChecklist::first()->items);
        $this->post('/pengingat',[])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame([],DailyChecklist::first()->items);
        $this->post('/pengingat',['items'=>[9]])->assertSessionHasErrors('items.0');
        $this->assertDatabaseCount('daily_checklists',1);
    }
    public function test_weekly_reflection_and_plan_can_be_updated_without_duplicates(): void
    {
        $this->actingAs($this->employee());
        foreach (['Catatan pertama', 'Catatan diperbarui'] as $notes) {
            $this->post('/evaluasi', ['reason'=>'Transportasi','effort'=>4,'notes'=>$notes])->assertRedirect('/rencana')->assertSessionHasNoErrors();
            $this->post('/rencana', ['actions'=>[Tempo::ACTIONS[0]],'notes'=>$notes])->assertRedirect()->assertSessionHasNoErrors();
        }
        $this->assertDatabaseCount('reflections',1);
        $this->assertDatabaseCount('improvement_plans',1);
        $this->assertDatabaseHas('reflections',['notes'=>'Catatan diperbarui']);
        $this->assertDatabaseHas('improvement_plans',['notes'=>'Catatan diperbarui']);
    }
    public function test_lesson_completion_is_idempotent_and_invalid_lessons_are_rejected(): void
    {
        $this->actingAs($this->employee());
        $this->post('/edukasi/1')->assertRedirect('/edukasi/2');
        $this->post('/edukasi/1')->assertRedirect('/edukasi/2');
        $this->assertDatabaseCount('learning_progress',1);
        $this->post('/edukasi/5')->assertRedirect('/edukasi');
        $this->post('/edukasi/99')->assertNotFound();
    }
    public function test_statistics_use_actual_rows_and_handle_empty_data(): void
    {
        $user = $this->employee();
        $this->assertSame(0,Tempo::stats($user)['percent']);
        Attendance::create(['user_id'=>$user->id,'date'=>today()->subDay(),'arrival_time'=>'07:40','status'=>'on_time']);
        Attendance::create(['user_id'=>$user->id,'date'=>today(),'arrival_time'=>'07:50','status'=>'late']);
        $stats = Tempo::stats($user);
        $this->assertSame(50,$stats['percent']);
        $this->assertSame(1,$stats['late']);
        $this->assertSame(2,$stats['total']);
    }
}
