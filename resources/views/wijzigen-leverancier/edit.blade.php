{{-- Wijzig Leveranciergegevens (Wireframe-04) --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Wijzig Leveranciergegevens') }}
            </h2>
            <div class="flex items-center space-x-3">
                <a href="{{ route('wijzigen-leveranciers.show', $leverancier->LeverancierId) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none transition">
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
            <!-- Wireframe-04: Formulier Card -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('wijzigen-leveranciers.update', $leverancier->LeverancierId) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <!-- Naam -->
                    <div>
                        <x-input-label for="Naam" :value="__('Naam:')" class="font-semibold text-gray-700 dark:text-gray-300" />
                        <x-text-input id="Naam" 
                                      name="Naam" 
                                      type="text" 
                                      class="mt-1 block w-full" 
                                      :value="old('Naam', $leverancier->Naam)" 
                                      required 
                                      maxlength="50" />
                        <x-input-error class="mt-2" :messages="$errors->get('Naam')" />
                    </div>

                    <!-- Contactpersoon -->
                    <div>
                        <x-input-label for="ContactPersoon" :value="__('Contactpersoon:')" class="font-semibold text-gray-700 dark:text-gray-300" />
                        <x-text-input id="ContactPersoon" 
                                      name="ContactPersoon" 
                                      type="text" 
                                      class="mt-1 block w-full" 
                                      :value="old('ContactPersoon', $leverancier->ContactPersoon)" 
                                      required 
                                      maxlength="50" />
                        <x-input-error class="mt-2" :messages="$errors->get('ContactPersoon')" />
                    </div>

                    <!-- Leveranciernummer -->
                    <div>
                        <x-input-label for="LeverancierNummer" :value="__('Leveranciernummer:')" class="font-semibold text-gray-700 dark:text-gray-300" />
                        <x-text-input id="LeverancierNummer" 
                                      name="LeverancierNummer" 
                                      type="text" 
                                      class="mt-1 block w-full font-mono" 
                                      :value="old('LeverancierNummer', $leverancier->LeverancierNummer)" 
                                      required 
                                      maxlength="20" />
                        <x-input-error class="mt-2" :messages="$errors->get('LeverancierNummer')" />
                    </div>

                    <!-- Mobiel -->
                    <div>
                        <x-input-label for="Mobiel" :value="__('Mobiel:')" class="font-semibold text-gray-700 dark:text-gray-300" />
                        <x-text-input id="Mobiel" 
                                      name="Mobiel" 
                                      type="text" 
                                      class="mt-1 block w-full" 
                                      :value="old('Mobiel', $leverancier->Mobiel)" 
                                      required 
                                      maxlength="15" />
                        <x-input-error class="mt-2" :messages="$errors->get('Mobiel')" />
                    </div>

                    <!-- Straatnaam -->
                    <div>
                        <x-input-label for="Straatnaam" :value="__('Straatnaam:')" class="font-semibold text-gray-700 dark:text-gray-300" />
                        <x-text-input id="Straatnaam" 
                                      name="Straatnaam" 
                                      type="text" 
                                      class="mt-1 block w-full" 
                                      :value="old('Straatnaam', $leverancier->Straat)" 
                                      required 
                                      maxlength="60" />
                        <x-input-error class="mt-2" :messages="$errors->get('Straatnaam')" />
                    </div>

                    <!-- Huisnummer -->
                    <div>
                        <x-input-label for="Huisnummer" :value="__('Huisnummer:')" class="font-semibold text-gray-700 dark:text-gray-300" />
                        <x-text-input id="Huisnummer" 
                                      name="Huisnummer" 
                                      type="number" 
                                      min="1" 
                                      class="mt-1 block w-full" 
                                      :value="old('Huisnummer', $leverancier->Huisnummer)" 
                                      required />
                        <x-input-error class="mt-2" :messages="$errors->get('Huisnummer')" />
                    </div>

                    <!-- Postcode -->
                    <div>
                        <x-input-label for="Postcode" :value="__('Postcode:')" class="font-semibold text-gray-700 dark:text-gray-300" />
                        <x-text-input id="Postcode" 
                                      name="Postcode" 
                                      type="text" 
                                      class="mt-1 block w-full uppercase" 
                                      :value="old('Postcode', $leverancier->Postcode)" 
                                      required 
                                      maxlength="10" />
                        <x-input-error class="mt-2" :messages="$errors->get('Postcode')" />
                    </div>

                    <!-- Stad -->
                    <div>
                        <x-input-label for="Stad" :value="__('Stad:')" class="font-semibold text-gray-700 dark:text-gray-300" />
                        <x-text-input id="Stad" 
                                      name="Stad" 
                                      type="text" 
                                      class="mt-1 block w-full" 
                                      :value="old('Stad', $leverancier->Stad)" 
                                      required 
                                      maxlength="60" />
                        <x-input-error class="mt-2" :messages="$errors->get('Stad')" />
                    </div>

                    <!-- Actieknoppen (Wireframe-04: Sla Op, Terug, Home) -->
                    <div class="flex items-center justify-between pt-6 border-t border-gray-200 dark:border-gray-700">
                        <x-primary-button>
                            {{ __('Sla op') }}
                        </x-primary-button>

                        <div class="flex items-center space-x-3">
                            <a href="{{ route('wijzigen-leveranciers.show', $leverancier->LeverancierId) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none transition">
                                {{ __('Terug') }}
                            </a>
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-gray-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-600 active:bg-gray-800 focus:outline-none transition">
                                {{ __('Home') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
