{{-- Leverancier Details (Wireframe-03) --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Leverancier Details') }}
            </h2>
            <div class="flex items-center space-x-3">
                <a href="{{ route('wijzigen-leveranciers.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none transition">
                    &larr; {{ __('Terug') }}
                </a>
                <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-gray-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-600 active:bg-gray-800 focus:outline-none transition">
                    {{ __('Home') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg dark:bg-green-950/40 dark:border-green-700 dark:text-green-300">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Wireframe-03: Leverancier Details Card -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 border border-gray-200 dark:border-gray-700">
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                        <tr>
                            <td class="px-6 py-3 font-semibold text-gray-700 dark:text-gray-300 w-1/3 bg-gray-50 dark:bg-gray-700/50">
                                Naam
                            </td>
                            <td class="px-6 py-3 text-gray-900 dark:text-gray-100 font-medium">
                                {{ $leverancier->Naam }}
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-3 font-semibold text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-700/50">
                                Contactpersoon
                            </td>
                            <td class="px-6 py-3 text-gray-900 dark:text-gray-100">
                                {{ $leverancier->ContactPersoon }}
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-3 font-semibold text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-700/50">
                                Leveranciernummer
                            </td>
                            <td class="px-6 py-3 text-gray-900 dark:text-gray-100 font-mono">
                                {{ $leverancier->LeverancierNummer }}
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-3 font-semibold text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-700/50">
                                Mobiel
                            </td>
                            <td class="px-6 py-3 text-gray-900 dark:text-gray-100">
                                {{ $leverancier->Mobiel }}
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-3 font-semibold text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-700/50">
                                Straatnaam
                            </td>
                            <td class="px-6 py-3 text-gray-900 dark:text-gray-100">
                                {{ $leverancier->Straat ?? '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-3 font-semibold text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-700/50">
                                Huisnummer
                            </td>
                            <td class="px-6 py-3 text-gray-900 dark:text-gray-100">
                                {{ $leverancier->Huisnummer ?? '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-3 font-semibold text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-700/50">
                                Postcode
                            </td>
                            <td class="px-6 py-3 text-gray-900 dark:text-gray-100">
                                {{ $leverancier->Postcode ?? '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-3 font-semibold text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-700/50">
                                Stad
                            </td>
                            <td class="px-6 py-3 text-gray-900 dark:text-gray-100">
                                {{ $leverancier->Stad ?? '-' }}
                            </td>
                        </tr>
                    </tbody>
                </table>

                <!-- Actieknoppen (Wireframe-03: Wijzig, Terug, Home) -->
                <div class="flex items-center justify-between pt-6 border-t border-gray-200 dark:border-gray-700 mt-6">
                    <a href="{{ route('wijzigen-leveranciers.edit', $leverancier->LeverancierId) }}" 
                       class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none transition">
                        {{ __('Wijzig') }}
                    </a>

                    <div class="flex items-center space-x-3">
                        <a href="{{ route('wijzigen-leveranciers.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none transition">
                            {{ __('Terug') }}
                        </a>
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-gray-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-600 active:bg-gray-800 focus:outline-none transition">
                            {{ __('Home') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
