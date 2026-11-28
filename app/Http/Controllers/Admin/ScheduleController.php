<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Schedule;
use App\Models\Jamaah;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $query = Schedule::with('package');

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();

            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('airline', 'like', "%{$search}%");
            });
        }

        if (
            $request->filled('type') &&
            in_array($request->type, ['umrah', 'tour'], true)
        ) {
            $query->where('type', $request->type);
        }

        if (
            $request->filled('status') &&
            in_array($request->status, ['draft', 'published'], true)
        ) {
            $query->where('status', $request->status);
        }

        $schedules = $query
            ->orderBy('sort_order')
            ->orderBy('departure_date')
            ->paginate(10)
            ->withQueryString();

        $totalSchedules = Schedule::count();

        $publishedSchedules = Schedule::where('status', 'published')
            ->where('is_visible', true)
            ->count();

        $upcomingSchedules = Schedule::where('status', 'published')
            ->where('is_visible', true)
            ->whereDate('departure_date', '>=', today())
            ->count();

        return view('admin.schedules.index', compact(
            'schedules',
            'totalSchedules',
            'publishedSchedules',
            'upcomingSchedules'
        ));
    }

    public function create()
    {
        $nextSortOrder = ((int) Schedule::max('sort_order')) + 1;

        $packages = $this->availablePackages();

        return view('admin.schedules.create', compact(
            'nextSortOrder',
            'packages'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            $this->rules(),
            $this->messages()
        );

        $package = Package::findOrFail($validated['package_id']);

        $departureDate = Carbon::parse($package->departure_date);

        // Durasi paket dihitung termasuk hari keberangkatan.
        $returnDate = $departureDate->copy()
            ->addDays((int) $package->duration_days - 1);

        Schedule::create([
            'package_id' => $package->id,
            'name' => $package->name,
            'type' => $validated['type'],
            'departure_date' => $departureDate->toDateString(),
            'return_date' => $returnDate->toDateString(),
            'airline' => $package->airline,
            'total_seats' => $validated['total_seats'],
            'booked_seats' => 0,
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order']
                ?? ((int) Schedule::max('sort_order') + 1),
            'is_visible' => $request->boolean('is_visible'),
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal keberangkatan berhasil ditambahkan.');
    }

    public function edit(Schedule $schedule)
    {
        $packages = $this->availablePackages($schedule);

        return view('admin.schedules.edit', compact(
            'schedule',
            'packages'
        ));
    }

    public function update(Request $request, Schedule $schedule)
    {
        $validated = $request->validate(
            $this->rules($schedule),
            $this->messages()
        );

        $package = Package::findOrFail($validated['package_id']);

        $departureDate = Carbon::parse($package->departure_date);

        $returnDate = $departureDate->copy()
            ->addDays((int) $package->duration_days - 1);

        $schedule->update([
            'package_id' => $package->id,
            'name' => $package->name,
            'type' => $validated['type'],
            'departure_date' => $departureDate->toDateString(),
            'return_date' => $returnDate->toDateString(),
            'airline' => $package->airline,
            'total_seats' => $validated['total_seats'],
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order']
                ?? $schedule->sort_order,
            'is_visible' => $request->boolean('is_visible'),
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal keberangkatan berhasil diperbarui.');
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->delete();

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal keberangkatan berhasil dihapus.');
    }

    private function availablePackages(?Schedule $schedule = null)
    {
        return Package::query()
            ->whereNotNull('departure_date')
            ->where('duration_days', '>', 0)
            ->where(function ($query) use ($schedule) {
                $query->whereDoesntHave('schedule');

                if ($schedule && $schedule->package_id) {
                    $query->orWhere('id', $schedule->package_id);
                }
            })
            ->orderBy('departure_date')
            ->get();
    }

    private function rules(?Schedule $schedule = null): array
    {
        $packageUniqueRule = Rule::unique('schedules', 'package_id');

        if ($schedule) {
            $packageUniqueRule->ignore($schedule->id);
        }

        return [
            'package_id' => [
                'required',
                'integer',
                'exists:packages,id',
                $packageUniqueRule,
            ],

            'total_seats' => [
                'required',
                'integer',
                'min:1',
                'max:100000',
            ],

            'description' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'status' => [
                'required',
                Rule::in(['draft', 'published']),
            ],

            'is_visible' => [
                'nullable',
                'boolean',
            ],

            'type' => [
                'required',
                Rule::in(['umrah', 'tour']),
            ],
        ];
    }

    private function messages(): array
    {
        return [
            'package_id.required' =>
                'Silakan pilih paket umroh terlebih dahulu.',

            'package_id.unique' =>
                'Paket ini sudah memiliki jadwal keberangkatan.',

            'total_seats.required' =>
                'Total kursi wajib diisi.',

            'total_seats.min' =>
                'Total kursi minimal 1.',

            'status.required' =>
                'Status publikasi wajib dipilih.',
        ];
    }
}
