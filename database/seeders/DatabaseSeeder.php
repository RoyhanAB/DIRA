<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\Position;
use App\Models\Shift;
use App\Models\User;
use App\Models\WorkLocation;
use Carbon\CarbonPeriod;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $departments = collect([
            ['name' => 'Operasional', 'description' => 'Tim toko, kasir, dan layanan harian.'],
            ['name' => 'Administrasi', 'description' => 'Tim administrasi, keuangan, dan back office.'],
        ])->map(fn ($data) => Department::create($data));

        $positions = collect([
            ['name' => 'Kasir', 'description' => 'Frontline transaksi dan pelayanan pelanggan.'],
            ['name' => 'Supervisor', 'description' => 'Koordinator operasional harian.'],
            ['name' => 'Staff Admin', 'description' => 'Administrasi dan pelaporan.'],
        ])->map(fn ($data) => Position::create($data));

        $shifts = collect([
            ['name' => 'Shift Pagi', 'start_time' => '08:00', 'end_time' => '16:00', 'late_tolerance_minutes' => 15, 'checkout_tolerance_minutes' => 0, 'is_active' => true],
            ['name' => 'Shift Siang', 'start_time' => '12:00', 'end_time' => '20:00', 'late_tolerance_minutes' => 15, 'checkout_tolerance_minutes' => 0, 'is_active' => true],
            ['name' => 'Shift Malam', 'start_time' => '20:00', 'end_time' => '04:00', 'late_tolerance_minutes' => 20, 'checkout_tolerance_minutes' => 0, 'is_active' => true],
        ])->map(fn ($data) => Shift::create($data));

        $location = WorkLocation::create([
            'name' => 'Kantor Utama DIRA',
            'address' => 'Jl. Sudirman, Jakarta Pusat',
            'latitude' => -6.2000000,
            'longitude' => 106.8166660,
            'radius' => 150,
            'is_active' => true,
        ]);

        User::create(['name' => 'Owner DIRA', 'email' => 'owner@hadirin.test', 'role' => 'owner', 'password' => Hash::make('password')]);
        User::create(['name' => 'Admin DIRA', 'email' => 'admin@hadirin.test', 'role' => 'admin', 'password' => Hash::make('password')]);

        $employeeUsers = collect([
            ['name' => 'Employee Demo', 'email' => 'employee@hadirin.test'],
            ['name' => 'Ayu Lestari', 'email' => 'ayu@hadirin.test'],
            ['name' => 'Bima Pratama', 'email' => 'bima@hadirin.test'],
            ['name' => 'Citra Wulandari', 'email' => 'citra@hadirin.test'],
            ['name' => 'Dimas Saputra', 'email' => 'dimas@hadirin.test'],
        ])->map(fn ($data, $index) => tap(User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => 'employee',
            'password' => Hash::make('password'),
        ]), function (User $user) use ($departments, $positions, $shifts, $index): void {
            Employee::create([
                'user_id' => $user->id,
                'employee_code' => 'EMP'.str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT),
                'phone' => '0812'.random_int(10000000, 99999999),
                'department_id' => $departments[$index % $departments->count()]->id,
                'position_id' => $positions[$index % $positions->count()]->id,
                'shift_id' => $shifts[$index % 2]->id,
                'join_date' => now()->subMonths($index + 2)->toDateString(),
                'address' => 'Alamat demo karyawan '.($index + 1),
                'gender' => $index % 2 === 0 ? 'female' : 'male',
                'birth_date' => now()->subYears(23 + $index)->toDateString(),
                'status' => 'active',
            ]);
        }));

        foreach (CarbonPeriod::create(now()->subDays(8), now()->subDay()) as $date) {
            foreach ($employeeUsers->take(4) as $index => $user) {
                $shift = $user->employee->shift;
                $late = $index === 1 && $date->isWeekday();
                $checkIn = $date->copy()->setTimeFromTimeString($shift->start_time->format('H:i'))->addMinutes($late ? 24 : random_int(0, 8));
                $checkOut = $date->copy()->setTimeFromTimeString($shift->end_time->format('H:i'))->addHours($shift->end_time->lessThan($shift->start_time) ? 24 : 0);

                Attendance::create([
                    'user_id' => $user->id,
                    'work_location_id' => $location->id,
                    'shift_id' => $shift->id,
                    'attendance_date' => $date->toDateString(),
                    'check_in_time' => $checkIn->format('H:i:s'),
                    'check_in_latitude' => -6.2001000,
                    'check_in_longitude' => 106.8167000,
                    'check_in_distance' => random_int(8, 60),
                    'check_out_time' => $checkOut->format('H:i:s'),
                    'check_out_latitude' => -6.2000500,
                    'check_out_longitude' => 106.8166500,
                    'check_out_distance' => random_int(8, 65),
                    'total_work_minutes' => $checkIn->diffInMinutes($checkOut),
                    'status' => $late ? 'late' : 'present',
                    'location_status' => 'valid',
                ]);
            }
        }

        LeaveRequest::create([
            'user_id' => $employeeUsers[2]->id,
            'type' => 'sick',
            'start_date' => now()->toDateString(),
            'end_date' => now()->toDateString(),
            'reason' => 'Demam dan perlu istirahat.',
            'status' => 'pending',
        ]);

        LeaveRequest::create([
            'user_id' => $employeeUsers[3]->id,
            'type' => 'leave',
            'start_date' => now()->addDays(3)->toDateString(),
            'end_date' => now()->addDays(4)->toDateString(),
            'reason' => 'Keperluan keluarga.',
            'status' => 'approved',
            'reviewed_by' => User::where('role', 'admin')->first()->id,
            'reviewed_at' => now(),
        ]);
    }
}
