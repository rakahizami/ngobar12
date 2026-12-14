<?php

namespace App\Http\Controllers;

use App\Models\Rayon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RayonController extends Controller
{
    public function index(): View
    {
        return view('rayon.index', [
            'rayons' => Rayon::query()->latest('id')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('rayon.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Rayon::create($this->validatedData($request));

        return redirect()->route('rayon.index')->with('status', 'Data rayon berhasil ditambahkan.');
    }

    public function edit(Rayon $rayon): View
    {
        return view('rayon.edit', compact('rayon'));
    }

    public function update(Request $request, Rayon $rayon): RedirectResponse
    {
        $rayon->update($this->validatedData($request));

        return redirect()->route('rayon.index')->with('status', 'Data rayon berhasil diperbarui.');
    }

    public function destroy(Rayon $rayon): RedirectResponse
    {
        $rayon->delete();

        return redirect()->route('rayon.index')->with('status', 'Data rayon berhasil dihapus.');
    }

    /**
     * @return array{rayon: string, ps: string, no_ps: string, jumlah_murid_rayon: int}
     */
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'rayon' => ['required', 'string', 'max:255'],
            'ps' => ['required', 'string', 'max:255'],
            'no_ps' => ['required', 'string', 'max:255'],
            'jumlah_murid_rayon' => ['required', 'integer', 'min:0'],
        ]);
    }
}
