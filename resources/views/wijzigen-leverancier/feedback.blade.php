{{-- Feedback scherm na opslaan (Scenario 01 & Scenario 02 met 3 seconden redirect) --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Wijzig Leveranciergegevens') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-8 text-center">
                @if ($isSuccess)
                    {{-- Scenario 01: Succesmelding --}}
                    <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 dark:bg-green-900/40 mb-4">
                        <svg class="h-10 w-10 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-2">
                        {{ $message }}
                    </h3>
                @else
                    {{-- Scenario 02: Technische storing melding --}}
                    <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-100 dark:bg-red-900/40 mb-4">
                        <svg class="h-10 w-10 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-red-700 dark:text-red-400 mb-2">
                        {{ $message }}
                    </h3>
                @endif

                <p class="text-sm text-gray-600 dark:text-gray-400 mt-4">
                    U wordt over <span id="countdown" class="font-bold text-blue-600 dark:text-blue-400">3</span> seconden doorgestuurd naar de pagina Leverancier Details...
                </p>

                <div class="mt-6">
                    <a href="{{ $targetUrl }}" class="text-sm text-blue-600 hover:underline dark:text-blue-400">
                        Klik hier als u niet automatisch wordt doorgestuurd
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- 3 seconden countdown en redirect --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            let seconds = 3;
            const countdownEl = document.getElementById('countdown');
            const targetUrl = @json($targetUrl);

            const interval = setInterval(function () {
                seconds--;
                if (countdownEl) {
                    countdownEl.textContent = seconds;
                }
                if (seconds <= 0) {
                    clearInterval(interval);
                    window.location.href = targetUrl;
                }
            }, 1000);
        });
    </script>
</x-app-layout>
