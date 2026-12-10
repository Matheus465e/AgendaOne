<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServiceController extends Controller
{
    private function business()
    {
        $business = Auth::user()->businesses()->first();

        if (!$business) {
            abort(403, 'Nenhuma empresa cadastrada.');
        }

        return $business;
    }

    public function index()
    {
        $business = $this->business();

        $services = Service::where('business_id', $business->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('services.index', compact('services'));
    }

  public function create()
{
    $this->business();

    return view('services.create');
}

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'duration' => ['required', 'integer', 'min:1'],
        ]);

        $data['business_id'] = $this->business()->id;
        $data['active'] = $request->boolean('active', true);

        Service::create($data);

        return redirect()
            ->route('services.index')
            ->with('success', 'Serviço cadastrado com sucesso!');
    }

    public function edit(string $id)
    {
        $business = $this->business();

        $service = Service::where('business_id', $business->id)
            ->findOrFail($id);

        return view('services.edit', compact('service'));
    }

    public function update(Request $request, string $id)
    {
        $business = $this->business();

        $service = Service::where('business_id', $business->id)
            ->findOrFail($id);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'duration' => ['required', 'integer', 'min:1'],
        ]);

        $data['active'] = $request->boolean('active');

        $service->update($data);

        return redirect()
            ->route('services.index')
            ->with('success', 'Serviço atualizado com sucesso!');
    }

    public function destroy(string $id)
    {
        $business = $this->business();

        $service = Service::where('business_id', $business->id)
            ->findOrFail($id);

        $service->delete();

        return redirect()
            ->route('services.index')
            ->with('success', 'Serviço excluído com sucesso!');
    }
}