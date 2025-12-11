@extends('layouts.app')

@section('title', 'Hasil Pencarian: "' . $query . '"')

@section('content')
    <div class="bg-white p-6 rounded-lg shadow-lg">
        <p class="text-xl mb-6 font-semibold text-gray-700">
            Menampilkan {{ count($results) }} hasil untuk kata kunci: <span class="text-blue-600">"{{ $query }}"</span>
        </p>

        @if (count($results) > 0)
            <div class="space-y-6">
                @foreach ($results as $result)
                    <div class="border-b pb-4">
                        <h2 class="text-2xl font-bold text-blue-600 hover:text-blue-800 transition duration-150">
                            <a href="{{ $result['url'] }}">{{ $result['title'] }}</a>
                        </h2>
                        
                        <p class="text-gray-600 mt-1">{{ $result['excerpt'] }}</p>
                        
                        <p class="text-sm text-gray-500 mt-2">
                           Match Type: <span class="font-medium text-green-700">{{ $result['debug_type'] }}</span> | 
                           URL: <span class="text-blue-500">{{ $result['url'] }}</span>
                        </p>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-10 text-gray-500">
                <p class="text-lg">😢 Maaf, tidak ditemukan hasil yang cocok dengan kata kunci Anda.</p>
                <p class="mt-2">Coba kata kunci lain atau periksa ejaan Anda.</p>
            </div>
        @endif
    </div>
@endsection