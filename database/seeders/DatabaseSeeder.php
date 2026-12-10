<?php
namespace Database\Seeders;
use App\Models\{Attendance, ImprovementPlan, LearningProgress, Reflection, User};
use App\Support\Tempo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $people = [['Sarah Wijaya', 'karyawan@tempo.test', 'Marketing', 'TMP-001'], ['Andi Pratama', 'andi@tempo.test', 'Operasional', 'TMP-002'], ['Nadia Putri', 'nadia@tempo.test', 'Keuangan', 'TMP-003'], ['Bima Saputra', 'bima@tempo.test', 'Teknologi', 'TMP-004'], ['Dewi Lestari', 'dewi@tempo.test', 'Marketing', 'TMP-005']];
        foreach ($people as $index => [$name, $email, $department, $id]) {
            $user = User::firstOrCreate(['email' => $email], ['name' => $name, 'password' => Hash::make('Tempo123!'), 'department' => $department]);
            $user->forceFill(['role' => 'employee', 'employee_id' => $id])->save();
            $day = today()->subDays(35); $sequence = 0;
            while ($day->lte(today())) {
                if ($day->isWeekday()) {
                    $late = ($sequence + $index * 2) % 7 === 3;
                    $absent = $index === 3 && $sequence % 11 === 2;
                    Attendance::firstOrCreate(['user_id' => $user->id, 'date' => $day->toDateString()], ['arrival_time' => $absent ? null : ($late ? '07:'.(50 + $index).':00' : '07:'.(30 + ($sequence + $index) % 15).':00'), 'target_time' => '07:45:00', 'status' => $absent ? 'absent' : ($late ? 'late' : 'on_time')]);
                    $sequence++;
                }
                $day->addDay();
            }
            foreach ([1, 2] as $lesson) LearningProgress::firstOrCreate(['user_id' => $user->id, 'lesson' => $lesson]);
            Reflection::firstOrCreate(['user_id' => $user->id, 'week_start' => today()->subWeek()->startOfWeek()->toDateString()], ['reason' => 'Transportasi', 'notes' => 'Sudah lebih konsisten menyiapkan perlengkapan malam hari. Perlu menambah cadangan waktu perjalanan.', 'effort' => 4]);
            ImprovementPlan::firstOrCreate(['user_id' => $user->id, 'week_start' => today()->subWeek()->startOfWeek()->toDateString()], ['actions' => [Tempo::ACTIONS[0], Tempo::ACTIONS[2]], 'notes' => 'Mulai persiapan lebih awal dan cek kondisi jalan sebelum berangkat.']);
        }
        $supervisor = User::firstOrCreate(['email' => 'supervisor@tempo.test'], ['name' => 'Raka Aditya', 'password' => Hash::make('Tempo123!'), 'department' => 'Human Resources']);
        $supervisor->forceFill(['role' => 'supervisor', 'employee_id' => 'TMP-SPV'])->save();
    }
}
