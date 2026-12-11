<x-app-layout>
    <x-slot name="header">
        @if (session('success'))
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-4">
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    {{ session('success') }}
                </div>
            </div>
        @endif
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white p-6 rounded-lg shadow-sm mb-6 flex items-center border border-gray-100">
                <div class="h-16 w-16 bg-green-100 rounded-full flex items-center justify-center text-xl font-bold text-green-700">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div class="ml-6">
                    <h1 class="text-xl font-bold text-gray-900">{{ Auth::user()->name }}</h1>
                    <p class="text-xs text-gray-500 uppercase tracking-widest">Member since {{ Auth::user()->created_at->format('M Y') }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
                
                <div class="md:col-span-2 space-y-6">
                    
                    <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border border-gray-100">
                        <h3 class="font-bold text-lg mb-6 text-gray-800">Fitness Information</h3>
                        <form action="{{ route('dashboard.update') }}" method="POST">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Height (cm)</label>
                                    <input type="number" name="tinggi" value="{{ Auth::user()->tinggi }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Weight (kg)</label>
                                    <input type="number" name="berat" value="{{ Auth::user()->berat }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">
                                </div>
                            </div>
                            <button type="submit" class="mt-6 bg-green-700 text-white px-4 py-2 rounded-md text-sm font-bold hover:bg-green-800 transition uppercase tracking-widest">
                                Save Body Metrics
                            </button>
                        </form>
                    </div>

                    <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border border-gray-100">
                        <p class="text-xs font-bold text-green-600 uppercase tracking-widest">Wellness Metrics</p>
                        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
                            <div>
                                <h2 class="text-4xl font-black text-gray-800">{{ $bmi ?? '0' }}</h2>
                                <p class="text-sm text-gray-500 mt-1">Your current BMI Score</p>
                            </div>
                            <div class="w-full bg-gray-100 h-3 rounded-full overflow-hidden">
                                <div class="bg-green-500 h-full" style="width: {{ (($bmi ?? 0) / 40) * 100 }}%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border border-gray-100">
                        <div class="max-w-xl">
                            @include('profile.partials.update-profile-information-form')
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border border-gray-100">
                        <div class="max-w-xl text-sm">
                            @include('profile.partials.update-password-form')
                        </div>
                    </div>

                    <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border border-red-100">
                        <div class="max-w-xl">
                            @include('profile.partials.delete-user-form')
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>