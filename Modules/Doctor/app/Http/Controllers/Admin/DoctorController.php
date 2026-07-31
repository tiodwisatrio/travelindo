<?php

namespace Modules\Doctor\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Doctor\Http\Requests\StoreDoctorRequest;
use Modules\Doctor\Http\Requests\UpdateDoctorRequest;
use Modules\Doctor\Models\Doctor;
use Modules\Doctor\Services\DoctorService;

class DoctorController extends Controller implements HasMiddleware
{
    public function __construct(private DoctorService $service) {}

    public static function middleware(): array
    {
        return [
            new Middleware('permission:doctor.view', only: ['index', 'show']),
            new Middleware('permission:doctor.create', only: ['create', 'store']),
            new Middleware('permission:doctor.edit', only: ['edit', 'update']),
            new Middleware('permission:doctor.delete', only: ['destroy']),
        ];
    }

    public function index()
    {
        $doctors = Doctor::when(request('search'), fn ($q, $search) => $q->where('nama_dokter', 'like', "%{$search}%"))
            ->orderBy('urutan')->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view('doctor::admin.index', compact('doctors'));
    }

    public function create()
    {
        return view('doctor::admin.create');
    }

    public function store(StoreDoctorRequest $request)
    {
        $this->service->store(
            $request->safe()->except(['image_dokter']),
            [
                'image_dokter' => $request->file('image_dokter'),
            ]
        );

        return redirect()->route('admin.doctors.index')
            ->with('success', 'Doctor berhasil ditambahkan.');
    }

    public function edit(Doctor $doctor)
    {
        return view('doctor::admin.edit', compact('doctor'));
    }

    public function update(UpdateDoctorRequest $request, Doctor $doctor)
    {
        $this->service->update(
            $doctor,
            $request->safe()->except(['image_dokter']),
            [
                'image_dokter' => $request->file('image_dokter'),
            ]
        );

        return redirect()->route('admin.doctors.index')
            ->with('success', 'Doctor berhasil diperbarui.');
    }

    public function destroy(Doctor $doctor)
    {
        $this->service->destroy($doctor);

        return redirect()->route('admin.doctors.index')
            ->with('success', 'Doctor berhasil dihapus.');
    }
}
