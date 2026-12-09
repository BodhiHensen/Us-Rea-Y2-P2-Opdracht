<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <p class="text-lg font-medium mb-4">{{ __("Welkom bij het Jamin Magazijnbeheersysteem!") }}</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        <a href="{{ route('magazijn.index') }}" class="block p-5 bg-blue-50 dark:bg-blue-950/40 border border-blue-200 dark:border-blue-800 rounded-lg hover:bg-blue-100 dark:hover:bg-blue-900/40 transition">
                            <h3 class="text-base font-bold text-blue-900 dark:text-blue-200 mb-1 flex items-center">
                                <svg class="w-5 h-5 me-2 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                                Overzicht Magazijn
                            </h3>
                            <p class="text-sm text-blue-700 dark:text-blue-300">Bekijk de voorraad, allergenen en leveringsinformatie van producten.</p>
                        </a>
                        <a href="{{ route('leverancier.index') }}" class="block p-5 bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800 rounded-lg hover:bg-amber-100 dark:hover:bg-amber-900/40 transition">
                            <h3 class="text-base font-bold text-amber-900 dark:text-amber-200 mb-1 flex items-center">
                                <svg class="w-5 h-5 me-2 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.25V3.75a1.125 1.125 0 00-1.125-1.125h-9A1.125 1.125 0 002.25 3.75v13.5c0 .621.504 1.125 1.125 1.125" />
                                </svg>
                                Overzicht Leveranciers
                            </h3>
                            <p class="text-sm text-amber-700 dark:text-amber-300">Bekijk leveranciers, geleverde producten en voeg nieuwe leveringen toe.</p>
                        </a>
                        <a href="{{ route('wijzigen-leveranciers.index') }}" class="block p-5 bg-purple-50 dark:bg-purple-950/40 border border-purple-200 dark:border-purple-800 rounded-lg hover:bg-purple-100 dark:hover:bg-purple-900/40 transition">
                            <h3 class="text-base font-bold text-purple-900 dark:text-purple-200 mb-1 flex items-center">
                                <svg class="w-5 h-5 me-2 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
                                </svg>
                                Wijzigen Leveranciers
                            </h3>
                            <p class="text-sm text-purple-700 dark:text-purple-300">Bekijk leverancierdetails en werk contactgegevens en adresgegevens bij.</p>
                        </a>
                        <a href="{{ route('overzicht-allergenen.index') }}" class="block p-5 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 rounded-lg hover:bg-emerald-100 dark:hover:bg-emerald-900/40 transition">
                            <h3 class="text-base font-bold text-emerald-900 dark:text-emerald-200 mb-1 flex items-center">
                                <svg class="w-5 h-5 me-2 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                </svg>
                                Overzicht Allergenen
                            </h3>
                            <p class="text-sm text-emerald-700 dark:text-emerald-300">Bekijk producten met allergenen en bijbehorende leveranciergegevens.</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
