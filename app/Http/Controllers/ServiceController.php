<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class ServiceController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'price' => 'required|integer|min:0',
            'duration' => 'nullable|string|max:50',
        ]);
        Service::create($data);
        return back()->with('success', 'Layanan ditambahkan.');
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'price' => 'required|integer|min:0',
            'duration' => 'nullable|string|max:50',
        ]);
        $service->update($data);
        return back()->with('success', 'Layanan diupdate.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();
        return back()->with('success', 'Layanan dihapus.');
    }
}
