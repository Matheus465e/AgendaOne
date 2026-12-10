<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\Service;
use App\Models\Professional;
use App\Models\Client;
use App\Models\Appointment;
use App\Models\WorkingHour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class PublicBookingController extends Controller
{
    public function index(Business $business)
    {
        abort_unless($business->active, 404);

        $services = $business->services()
            ->where('active', true)
            ->get();

        $professionals = $business->professionals()
            ->where('active', true)
            ->get();

        return view('booking.index', compact(
            'business',
            'services',
            'professionals'
        ));
    }

    public function create(Business $business, Service $service)
    {
        abort_unless($business->active, 404);

        abort_unless(
            $service->business_id == $business->id && $service->active,
            404
        );

        $professionals = $business->professionals()
            ->where('active', true)
            ->get();

        return view('booking.create', compact(
            'business',
            'service',
            'professionals'
        ));
    }

    public function store(
        Request $request,
        Business $business,
        Service $service
    ) {
        abort_unless($business->active, 404);

        abort_unless(
            $service->business_id == $business->id && $service->active,
            404
        );

        $data = $request->validate([
            'professional_id' => [
                'required',
                'integer',
                'exists:professionals,id',
            ],
            'date' => [
                'required',
                'date',
                'after_or_equal:today',
            ],
            'start_time' => [
                'required',
                'date_format:H:i',
            ],
            'client_name' => [
                'required',
                'string',
                'max:255',
            ],
            'client_phone' => [
                'required',
                'string',
                'max:30',
            ],
        ]);

        if (!$service->duration || $service->duration < 1) {
            throw ValidationException::withMessages([
                'start_time' => 'A duração deste serviço está inválida. Entre em contato com a empresa.',
            ]);
        }

        $appointmentDate = Carbon::parse($data['date']);

        $start = Carbon::createFromFormat(
            'Y-m-d H:i',
            $data['date'] . ' ' . $data['start_time']
        );

        $end = $start->copy()->addMinutes((int) $service->duration);

        DB::transaction(function () use (
            $business,
            $service,
            $data,
            $appointmentDate,
            $start,
            $end
        ) {
            // Bloqueia o profissional durante a operação
            $professional = Professional::where(
                'business_id',
                $business->id
            )
                ->where('active', true)
                ->whereKey($data['professional_id'])
                ->lockForUpdate()
                ->first();

            if (!$professional) {
                throw ValidationException::withMessages([
                    'professional_id' => 'O profissional selecionado não está disponível.',
                ]);
            }

            // Impede atendimentos que ultrapassem o dia selecionado
            if ($end->format('Y-m-d') !== $appointmentDate->format('Y-m-d')) {
                throw ValidationException::withMessages([
                    'start_time' => 'Esse horário ultrapassa o horário permitido de atendimento.',
                ]);
            }

            // Verifica o expediente do profissional
            $workingHour = WorkingHour::where(
                'professional_id',
                $professional->id
            )
                ->where(
                    'day_of_week',
                    $appointmentDate->dayOfWeek
                )
                ->where('active', true)
                ->first();

            if (!$workingHour) {
                throw ValidationException::withMessages([
                    'start_time' => 'O profissional não atende nesse dia.',
                ]);
            }

            $startTime = $start->format('H:i:s');
            $endTime = $end->format('H:i:s');

            if (
                $startTime < $workingHour->start_time ||
                $endTime > $workingHour->end_time
            ) {
                throw ValidationException::withMessages([
                    'start_time' => 'O horário escolhido está fora do expediente do profissional.',
                ]);
            }

            // Verifica conflitos com outros agendamentos
            $conflict = Appointment::where(
                'business_id',
                $business->id
            )
                ->where('professional_id', $professional->id)
                ->whereDate('date', $data['date'])
                ->where('status', '!=', 'cancelled')
                ->where('start_time', '<', $endTime)
                ->where('end_time', '>', $startTime)
                ->exists();

            if ($conflict) {
                throw ValidationException::withMessages([
                    'start_time' => 'Esse horário já está ocupado. Escolha outro horário.',
                ]);
            }

            // Localiza ou cadastra o cliente
            $client = Client::firstOrCreate(
                [
                    'business_id' => $business->id,
                    'phone' => $data['client_phone'],
                ],
                [
                    'name' => $data['client_name'],
                ]
            );

            $client->update([
                'name' => $data['client_name'],
            ]);

            // Cria o agendamento
            Appointment::create([
                'business_id' => $business->id,
                'client_id' => $client->id,
                'professional_id' => $professional->id,
                'service_id' => $service->id,
                'date' => $data['date'],
                'start_time' => $startTime,
                'end_time' => $endTime,
                'price' => $service->price,
                'status' => 'pending',
            ]);
        });

        return redirect()
            ->route('booking.index', $business->id)
            ->with('success', 'Agendamento solicitado com sucesso!');
    }
}
