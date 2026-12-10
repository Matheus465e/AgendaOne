<?php
namespace App\Http\Controllers;

use App\Models\Professional;
use App\Models\WorkingHour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class WorkingHourController extends Controller
{
    private function business()
    {
        return Auth::user()->businesses()->firstOrFail();
    }

    public function index()
    {
        $business = $this->business();

        $professionals = Professional::where(
            'business_id',
            $business->id
        )
            ->orderBy('name')
            ->get();

        return view('working-hours.index', compact('professionals'));
    }

    public function edit(Professional $professional)
    {
        $business = $this->business();

        abort_unless(
            $professional->business_id === $business->id,
            404
        );

        $hours = $professional->workingHours()
            ->get()
            ->keyBy('day_of_week');

        return view('working-hours.edit', compact(
            'professional',
            'hours'
        ));
    }

    public function update(Request $request, Professional $professional)
    {
        $business = $this->business();

        abort_unless(
            $professional->business_id === $business->id,
            404
        );

        $data = $request->validate([
            'days' => ['nullable', 'array'],
            'days.*' => ['array'],
            'days.*.active' => ['nullable', 'boolean'],
            'days.*.start_time' => [
                'nullable',
                'date_format:H:i',
            ],
            'days.*.end_time' => [
                'nullable',
                'date_format:H:i',
            ],
        ]);

        DB::transaction(function () use ($professional, $data) {
            for ($day = 0; $day <= 6; $day++) {
                $item = $data['days'][$day] ?? [];

                $active = isset($item['active']);

                if ($active) {
                    if (
                        empty($item['start_time']) ||
                        empty($item['end_time']) ||
                        $item['end_time'] <= $item['start_time']
                    ) {
                        throw ValidationException::withMessages([
                            "days.$day.end_time" =>
                                'O horário de fechamento deve ser posterior ao de abertura.',
                        ]);
                    }
                }

                WorkingHour::updateOrCreate(
                    [
                        'professional_id' => $professional->id,
                        'day_of_week' => $day,
                    ],
                    [
                        'start_time' => $item['start_time'] ?? '08:00',
                        'end_time' => $item['end_time'] ?? '17:00',
                        'active' => $active,
                    ]
                );
            }
        });

        return redirect()
            ->route('working-hours.index')
            ->with('success', 'Horários atualizados com sucesso!');
    }
}
