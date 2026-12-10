<?php
namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Carbon\Carbon;
class AppointmentController extends Controller
{
    private function business()
    {
        return auth()->user()->businesses()->firstOrFail();
    }

    public function index(Request $request)
    {
        $business = $this->business();

        $data = $request->validate([
            'date' => ['nullable', 'date'],
            'professional_id' => ['nullable', 'integer'],
        ]);

        $date = $data['date'] ?? now()->format('Y-m-d');

        $professionalId = $data['professional_id'] ?? null;

        $selectedProfessional = null;

        if ($professionalId) {
            $selectedProfessional = $business->professionals()
                ->with('workingHours')
                ->findOrFail($professionalId);
        }

        $professionals = $business->professionals()
            ->orderBy('name')
            ->get();

        $startOfWeek = Carbon::parse($date)->startOfWeek(Carbon::MONDAY);

        $endOfWeek = $startOfWeek->copy()->endOfWeek(Carbon::SUNDAY);

        $appointments = $business->appointments()
            ->with(['client', 'professional', 'service'])
            ->whereBetween('date', [
                $startOfWeek->format('Y-m-d'),
                $endOfWeek->format('Y-m-d'),
            ])
            ->when($professionalId, function ($query) use ($professionalId) {
                $query->where('professional_id', $professionalId);
            })
            ->orderBy('date')
            ->orderBy('start_time')
            ->get();

        $appointmentsByDate = $appointments->groupBy(function ($appointment) {
            return Carbon::parse($appointment->date)->format('Y-m-d');
        });

        $weekDays = [];

        for ($i = 0; $i < 7; $i++) {
            $day = $startOfWeek->copy()->addDays($i);

            $workingHour = $selectedProfessional
                ? $selectedProfessional->workingHours
                    ->firstWhere('day_of_week', $day->dayOfWeek)
                : null;

            $weekDays[] = [
                'date' => $day,
                'workingHour' => $workingHour,
                'appointments' => $appointmentsByDate->get(
                    $day->format('Y-m-d'),
                    collect()
                ),
            ];
        }

        return view('appointments.index', compact(
            'business',
            'professionals',
            'appointments',
            'appointmentsByDate',
            'weekDays',
            'date',
            'professionalId',
            'selectedProfessional',
            'startOfWeek',
            'endOfWeek'
        ));
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        $business = $this->business();

        // Impede alterações em agendamentos de outras empresas
        $appointment = $business->appointments()
            ->findOrFail($appointment->id);

        $data = $request->validate([
            'status' => [
                'required',
                'in:pending,confirmed,completed,cancelled',
            ],
        ]);

        $appointment->update([
            'status' => $data['status'],
        ]);

        return redirect()
            ->route('appointments.index')
            ->with('success', 'Agendamento atualizado com sucesso!');
    }
}
