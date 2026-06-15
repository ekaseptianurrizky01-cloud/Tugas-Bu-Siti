<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('type')->orderBy('name')->paginate(12);
        return view('admin.services.index', compact('services'));
    }
    
    public function create()
    {
        return view('admin.services.create');
    }
    
    public function store(Request $request)
    {
        // Validasi
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:MC,Parcel,Bucket',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,jpg,png|max:2048'
        ]);
        
        // Siapkan data
        $data = [
            'name' => $request->name,
            'type' => $request->type,
            'description' => $request->description,
            'price' => $request->price,
            'is_active' => true,
        ];
        
        // Upload gambar jika ada
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            if ($file->isValid()) {
                $path = $file->store('services', 'public');
                $data['image'] = $path;
            }
        }
        
        // Simpan ke database
        $service = Service::create($data);
        
        return redirect()->route('admin.services.index')
            ->with('success', '✅ Layanan "' . $service->name . '" berhasil ditambahkan!');
    }
    
    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }
    
    public function update(Request $request, Service $service)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:MC,Parcel,Bucket',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,jpg,png|max:2048'
        ]);
        
        $data = [
            'name' => $request->name,
            'type' => $request->type,
            'description' => $request->description,
            'price' => $request->price,
        ];
        
        if ($request->hasFile('image')) {
            // Hapus gambar lama
            if ($service->image) {
                Storage::disk('public')->delete($service->image);
            }
            // Upload gambar baru
            $path = $request->file('image')->store('services', 'public');
            $data['image'] = $path;
        }
        
        $service->update($data);
        
        return redirect()->route('admin.services.index')
            ->with('success', '✅ Layanan "' . $service->name . '" berhasil diupdate!');
    }
    
    public function destroy(Service $service)
    {
        $name = $service->name;
        
        // Hapus gambar jika ada
        if ($service->image) {
            Storage::disk('public')->delete($service->image);
        }
        
        $service->delete();
        
        return back()->with('success', '🗑️ Layanan "' . $name . '" berhasil dihapus!');
    }
    
    public function toggleStatus(Service $service)
    {
        $service->update(['is_active' => !$service->is_active]);
        $status = $service->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', '📦 Layanan "' . $service->name . '" berhasil ' . $status . '!');
    }
}