<?php
namespace App\Http\Controllers;
use App\Models\{Attendance, ImprovementPlan, LearningProgress, Reflection, User};
use App\Support\Tempo;
use Illuminate\Http\Request;
class SupervisorController extends Controller
{
    public function index(Request $request)
    {
        $search = mb_substr(trim((string) $request->query('cari', '')), 0, 100);
        $employees = User::where('role', 'employee')->when($search !== '', fn ($q) => $q->where(fn ($q) => $q->where('name', 'like', '%'.$search.'%')->orWhere('employee_id', 'like', '%'.$search.'%')))->orderBy('name')->get();
        $rows = Attendance::whereHas('user', fn ($q) => $q->where('role', 'employee'))->whereDate('date', '>=', today()->startOfWeek())->whereDate('date', '<=', today())->get();
        $percent = $rows->count() ? (int) round($rows->where('status', 'on_time')->count() / $rows->count() * 100) : 0;
        $chart = $rows->groupBy(fn ($row) => $row->date->format('Y-m-d'))->map(fn ($day) => ['date' => $day->first()->date, 'percent' => (int) round($day->where('status', 'on_time')->count() / $day->count() * 100)]);
        $employeeStats = $employees->mapWithKeys(fn ($employee) => [$employee->id => Tempo::stats($employee)]);
        return view('supervisor.index', compact('employees', 'rows', 'percent', 'chart', 'search', 'employeeStats') + ['totalEmployees' => User::where('role', 'employee')->count(), 'reflectionCount' => Reflection::whereDate('week_start', today()->startOfWeek())->count()]);
    }
    public function show(User $user)
    {
        abort_unless($user->role === 'employee', 404);
        return view('supervisor.show', ['employee' => $user, 'stats' => Tempo::stats($user, 'month'), 'reflections' => Reflection::where('user_id', $user->id)->orderByDesc('week_start')->get(), 'plans' => ImprovementPlan::where('user_id', $user->id)->orderByDesc('week_start')->get(), 'completed' => LearningProgress::where('user_id', $user->id)->count()]);
    }
}
