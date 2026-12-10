<?php
namespace App\Http\Controllers;
use App\Models\{DailyChecklist, ImprovementPlan, LearningProgress, Reflection};
use App\Support\Tempo;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class EmployeeController extends Controller
{
    public function home(Request $request)
    {
        $user = $request->user();
        return view('employee.home', ['stats' => Tempo::stats($user), 'completed' => LearningProgress::where('user_id', $user->id)->pluck('lesson')->all(), 'checklist' => DailyChecklist::where('user_id', $user->id)->whereDate('date', today())->first(), 'reflection' => Reflection::where('user_id', $user->id)->whereDate('week_start', today()->startOfWeek())->first(), 'plan' => ImprovementPlan::where('user_id', $user->id)->whereDate('week_start', today()->startOfWeek())->first()]);
    }
    public function education(Request $request)
    {
        return view('employee.education', ['lessons' => Tempo::lessons(), 'completed' => LearningProgress::where('user_id', $request->user()->id)->pluck('lesson')->all()]);
    }
    public function lesson(Request $request, int $lesson)
    {
        abort_unless(isset(Tempo::lessons()[$lesson]), 404);
        return view('employee.lesson', ['lesson' => Tempo::lessons()[$lesson], 'number' => $lesson, 'completed' => LearningProgress::where('user_id', $request->user()->id)->pluck('lesson')->all()]);
    }
    public function completeLesson(Request $request, int $lesson)
    {
        abort_unless(isset(Tempo::lessons()[$lesson]), 404);
        LearningProgress::firstOrCreate(['user_id' => $request->user()->id, 'lesson' => $lesson]);
        return $lesson < 5 ? redirect('/edukasi/'.($lesson + 1)) : redirect('/edukasi')->with('success', 'Materi selesai dibaca! Lanjutkan perjalananmu dengan evaluasi diri.');
    }
    public function target() { return view('employee.target'); }
    public function saveTarget(Request $request)
    {
        $data = $request->validate(['target_time' => ['required', Rule::in(Tempo::TARGETS)], 'preparation_minutes' => 'required|integer|min:5|max:180']);
        $data['reminder_enabled'] = $request->boolean('reminder_enabled');
        $request->user()->update($data);
        return back()->with('success', 'Target dan pengingat berhasil disimpan. Target baru berlaku untuk rencana berikutnya; riwayat kehadiran tetap menggunakan target pada tanggal tersebut.');
    }
    public function reminder(Request $request)
    {
        return view('employee.reminder', ['checklist' => DailyChecklist::where('user_id', $request->user()->id)->whereDate('date', today())->first()]);
    }
    public function saveChecklist(Request $request)
    {
        $data = $request->validate(['items' => 'nullable|array|max:4', 'items.*' => ['integer', Rule::in(range(0, 3))]]);
        $checklist = DailyChecklist::where('user_id', $request->user()->id)->whereDate('date', today())->first()
            ?? new DailyChecklist(['user_id' => $request->user()->id, 'date' => today()->toDateString()]);
        $checklist->items = array_values(array_unique($data['items'] ?? []));
        $checklist->save();
        return back()->with('success', 'Checklist hari ini tersimpan. Semangat memulai harimu!');
    }
    public function progress(Request $request)
    {
        $period = $request->query('periode') === 'bulan' ? 'month' : 'week';
        return view('employee.progress', ['stats' => Tempo::stats($request->user(), $period), 'period' => $period]);
    }
    public function reflection(Request $request)
    {
        return view('employee.reflection', ['stats' => Tempo::stats($request->user()), 'reflection' => Reflection::where('user_id', $request->user()->id)->whereDate('week_start', today()->startOfWeek())->first(), 'history' => Reflection::where('user_id', $request->user()->id)->orderByDesc('week_start')->limit(5)->get()]);
    }
    public function saveReflection(Request $request)
    {
        $data = $request->validate(['reason' => ['required', Rule::in(Tempo::REASONS)], 'notes' => 'nullable|string|max:2000', 'effort' => 'required|integer|min:1|max:5']);
        $reflection = Reflection::where('user_id', $request->user()->id)->whereDate('week_start', today()->startOfWeek())->first()
            ?? new Reflection(['user_id' => $request->user()->id, 'week_start' => today()->startOfWeek()->toDateString()]);
        $reflection->fill($data)->save();
        return redirect('/rencana')->with('success', 'Evaluasi diri tersimpan. Sekarang tentukan langkah kecil untuk minggu berikutnya.');
    }
    public function plan(Request $request)
    {
        return view('employee.plan', ['plan' => ImprovementPlan::where('user_id', $request->user()->id)->whereDate('week_start', today()->startOfWeek())->first()]);
    }
    public function savePlan(Request $request)
    {
        $data = $request->validate(['actions' => 'required|array|min:1|max:4', 'actions.*' => ['required', Rule::in(Tempo::ACTIONS)], 'notes' => 'nullable|string|max:2000']);
        $data['actions'] = array_values(array_unique($data['actions']));
        $plan = ImprovementPlan::where('user_id', $request->user()->id)->whereDate('week_start', today()->startOfWeek())->first()
            ?? new ImprovementPlan(['user_id' => $request->user()->id, 'week_start' => today()->startOfWeek()->toDateString()]);
        $plan->fill($data)->save();
        return back()->with('success', 'Rencana perbaikan tersimpan. Satu langkah kecil hari ini, kebiasaan baik esok hari.');
    }
    public function profile() { return view('employee.profile'); }
    public function saveProfile(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:100']);
        $request->user()->update($data);
        return back()->with('success', 'Nama profil berhasil diperbarui.');
    }
}
