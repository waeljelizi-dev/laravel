{{-- resources/views/partials/footer.blade.php --}}

<footer class="border-t border-gray-200 bg-white mt-16">
    <div class="max-w-6xl mx-auto px-4 py-8">
        <div class="flex flex-col md:flex-row items-center justify-between gap-4">

            {{-- Brand --}}
            <a href="{{ route('home') }}"
               class="text-sm font-semibold text-gray-900">
                {{ config('app.name') }}
            </a>

            {{-- Links --}}
            <div class="flex items-center gap-6">
                <a href="{{ route('posts.index') }}"
                   class="text-sm text-gray-500 hover:text-gray-700 transition-colors">
                    Blog
                </a>
                <a href="#"
                   class="text-sm text-gray-500 hover:text-gray-700 transition-colors">
                    About
                </a>
                <a href="#"
                   class="text-sm text-gray-500 hover:text-gray-700 transition-colors">
                    Privacy
                </a>
            </div>

            {{-- Copyright --}}
            <p class="text-xs text-gray-400">
                &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </p>

        </div>
    </div>
</footer>