<?php

namespace App\Http\Controllers;

use App\Models\Professional;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class ProfessionalController extends Controller
{
    private function business()
    {
        return Auth::user()->businesses()->firstOrFail();
    }

    public function index()
    {
        $business = $this->business();

        $professionals = Professional::where('business_id', $business->id)
            ->latest()
            ->paginate(10);

        return view('professionals.index', compact('professionals'));
    }

    public function create()
    {
        $this->business();

        return view('professionals.create');
    }

    public function store(Request $request)
    {
        $business = $this->business();

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:30',
            'specialty' => 'nullable|string|max:255',
        ]);

        $data['business_id'] = $business->id;
        $data['active'] = true;

        Professional::create($data);

        return redirect()->route('professionals.index')
            ->with('success', 'Profissional cadastrado com sucesso!');
    }

    public function edit(Professional $professional)
    {
        abort_unless(
            $professional->business_id === $this->business()->id,
            404
        );

        return view('professionals.edit', compact('professional'));
    }

    public function update(Request $request, Professional $professional)
    {
        abort_unless(
            $professional->business_id === $this->business()->id,
            404
        );

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:30',
            'specialty' => 'nullable|string|max:255',
        ]);

        $professional->update($data);

        return redirect()->route('professionals.index')
            ->with('success', 'Profissional atualizado com sucesso!');
    }

    public function destroy(Professional $professional)
    {
        abort_unless(
            $professional->business_id === $this->business()->id,
            404
        );

        $professional->delete();

        return redirect()->route('professionals.index')
            ->with('success', 'Profissional excluído com sucesso!');
    }
}
