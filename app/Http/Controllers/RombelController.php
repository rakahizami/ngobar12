<?php

namespace App\Http\Controllers;

use App\Models\Rombel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RombelController extends Controller
{
    public function index(): View
    {
        return view('rombel.index', [
            'rombels' => Rombel::query()->latest('id')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('rombel.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Rombel::create($this->validatedData($request));

        return redirect()->route('rombel.index')->with('status', 'Data rombel berhasil ditambahkan.');
    }

    public function edit(Rombel $rombel): View
    {
        return view('rombel.edit', compact('rombel'));
    }

    public function update(Request $request, Rombel $rombel): RedirectResponse
    {
        $rombel->update($this->validatedData($request));

        return redirect()->route('rombel.index')->with('status', 'Data rombel berhasil diperbarui.');
    }

    public function destroy(Rombel $rombel): RedirectResponse
    {
        $rombel->delete();

        return redirect()->route('rombel.index')->with('status', 'Data rombel berhasil dihapus.');
    }

    /**
     * @return array{rombel: string, jumlah_murid_rombel: int}
     */
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'rombel' => ['required', 'string', 'max:255'],
            'jumlah_murid_rombel' => ['required', 'integer', 'min:0'],
        ]);
    }
}
