@extends('layouts.app')

@section('title', 'Manage Schedule - Admin')

@section('content')
<div class="max-w-7xl mx-auto px-4">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Manage Jadwal MC</h1>
    
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Booking</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Max Slot</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($schedules as $schedule)
                    <tr>
                        <td class="px-6 py-4 font-medium">{{ \Carbon\Carbon::parse($schedule->date)->format('d F Y') }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded text-xs
                                @if($schedule->status == 'available') bg-blue-100 text-blue-800
                                @elseif($schedule->status == 'booked') bg-green-100 text-green-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ ucfirst($schedule->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">{{ $schedule->current_bookings }} / {{ $schedule->max_bookings }}</td>
                        <td class="px-6 py-4">
                            <form action="{{ route('admin.schedule.update', $schedule) }}" method="POST" class="inline">
                                @csrf
                                @method('PUT')
                                <input type="number" name="max_bookings" value="{{ $schedule->max_bookings }}" 
                                       class="w-20 border rounded px-2 py-1 text-sm" min="1" max="10">
                        </td>
                        <td class="px-6 py-4">
                                <select name="status" class="px-2 py-1 rounded text-sm border">
                                    <option value="available" {{ $schedule->status == 'available' ? 'selected' : '' }}>Tersedia</option>
                                    <option value="booked" {{ $schedule->status == 'booked' ? 'selected' : '' }}>Booking</option>
                                    <option value="full" {{ $schedule->status == 'full' ? 'selected' : '' }}>Penuh</option>
                                </select>
                                <button type="submit" class="bg-indigo-500 text-white px-3 py-1 rounded text-sm ml-2 hover:bg-indigo-600">
                                    Update
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4">
            {{ $schedules->links() }}
        </div>
    </div>
</div>
@endsection