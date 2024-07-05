<div>
    <div class="flex items-center justify-center min-h-screen bg-gray-100">
        <div class="w-full max-w-sm p-4 bg-white rounded-lg shadow-md">
            <div class="text-center">
                <img class="mx-auto mb-4" src="{{ URL('images/TaskFlow.svg') }}" alt="Logo">
                <h1 class="mb-3 text-2xl font-normal text-black">Inloggen</h1>
                @if ($errors->has('error'))
                    <div class="mb-4 text-red-600">
                        {{ $errors->first('error') }}
                    </div>
                @endif
                <a class="inline-flex items-center px-4 py-2 text-white bg-black rounded" href="/authenticate/google/redirect">
                    <img class="mr-2" src="https://img.icons8.com/color/16/000000/google-logo.png" alt="Google logo">
                    Inloggen met Google
                </a>
            </div>
            <p class="mt-5 mb-3 text-center text-gray-500">&copy; {{ \Carbon\Carbon::now()->format('Y') }} Stichting Liox</p>
        </div>
    </div>
</div>
