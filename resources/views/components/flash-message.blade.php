<div class="space-y-3">

    @if (session('success'))

        <div role="status"
             class="flex items-start gap-3 rounded-lg
                    border border-emerald-200
                    bg-emerald-50 p-4 text-sm
                    text-emerald-800">

            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-5 w-5 shrink-0"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 aria-hidden="true">

                <circle cx="12" cy="12" r="9"/>
                <path d="m8 12 3 3 5-6"/>

            </svg>

            <span>{{ session('success') }}</span>

        </div>

    @endif

    @if (session('error'))

        <div role="alert"
             class="flex items-start gap-3 rounded-lg
                    border border-red-200
                    bg-red-50 p-4 text-sm
                    text-red-800">

            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-5 w-5 shrink-0"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 aria-hidden="true">

                <circle cx="12" cy="12" r="9"/>
                <path d="M12 8v4"/>
                <path d="M12 16h.01"/>

            </svg>

            <span>{{ session('error') }}</span>

        </div>

    @endif

    @if (session('warning'))

        <div role="alert"
             class="rounded-lg border border-amber-200
                    bg-amber-50 p-4 text-sm
                    text-amber-800">

            {{ session('warning') }}

        </div>

    @endif

</div>