<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Perpustakaan Digital</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-100">
        <div class="min-h-screen">
            <div class="bg-white shadow-sm">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between h-16">
                        <div class="flex items-center">
                            <a href="/" class="flex-shrink-0 flex items-center">
                                <svg class="h-8 w-auto text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10.496 2.132a.75.75 0 01.992 0l7.25 6.25a.75.75 0 01.17 1.01l-.096.113a.75.75 0 01-1.01.17L10 4.31 2.24 9.675a.75.75 0 01-1.226-.883l.096-.113L8.36 2.308a2.25 2.25 0 012.136-.176zM18 9.75v6.75a2.25 2.25 0 01-2.25 2.25h-2.25a.75.75 0 010-1.5h2.25a.75.75 0 00.75-.75v-6.75a.75.75 0 011.5 0zM7.5 16.5a.75.75 0 00-.75.75v1.5a.75.75 0 01-1.5 0v-1.5a.75.75 0 00-.75-.75H3.75a.75.75 0 00-.75.75v1.5a.75.75 0 01-1.5 0v-1.5A2.25 2.25 0 013.75 15h3a.75.75 0 01.75.75z" clip-rule="evenodd" />
                                </svg>
                                <span class="ml-2 font-bold text-xl text-gray-800">PerpusApp</span>
                            </a>
                        </div>

                        <div class="flex items-center">
                            @if (Route::has('login'))
                                <nav class="flex-1 -my-2 flex justify-end">
                                    @auth
                                        @if(Auth::user()->role === 'member')
                                            <a
                                                href="{{ url('/dashboard') }}"
                                                class="rounded-md px-3 py-2 text-sm font-medium text-gray-700 ring-1 ring-transparent transition hover:text-gray-900 focus:outline-none focus-visible:ring-indigo-500"
                                            >
                                                Dashboard
                                            </a>
                                        @else
                                            <a
                                                href="{{ url('/admin/dashboard') }}"
                                                class="rounded-md px-3 py-2 text-sm font-medium text-gray-700 ring-1 ring-transparent transition hover:text-gray-900 focus:outline-none focus-visible:ring-indigo-500"
                                            >
                                                Admin Dashboard
                                            </a>
                                        @endif
                                    @else
                                        <a
                                            href="{{ route('login') }}"
                                            class="rounded-md px-3 py-2 text-sm font-medium text-gray-700 ring-1 ring-transparent transition hover:text-gray-900 focus:outline-none focus-visible:ring-indigo-500"
                                        >
                                            Log in
                                        </a>

                                        @if (Route::has('register'))
                                            <a
                                                href="{{ route('register') }}"
                                                class="rounded-md px-3 py-2 ml-2 text-sm font-medium text-gray-700 ring-1 ring-transparent transition hover:text-gray-900 focus:outline-none focus-visible:ring-indigo-500"
                                            >
                                                Register
                                            </a>
                                        @endif
                                    @endauth
                                </nav>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <main class="py-12">
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <h1 class="text-3xl font-bold text-gray-900 mb-8 px-4 sm:px-0">
                        Katalog Buku
                    </h1>

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                        @forelse ($books as $book)
                            <div class="bg-white rounded-lg shadow-md overflow-hidden transition-all duration-300 hover:shadow-xl">
                                <div class="h-48 w-full bg-gray-200 flex items-center justify-center">
                                    <span class="text-gray-500">Cover Buku</span>
                                    </div>

                                <div class="p-6">
                                    <span class="inline-block bg-indigo-100 text-indigo-800 text-xs font-semibold px-2.5 py-0.5 rounded-full mb-2">
                                        {{ $book->category->name }}
                                    </span>

                                    <h2 class="text-xl font-bold text-gray-900 mb-2 truncate" title="{{ $book->title }}">
                                        {{ $book->title }}
                                    </h2>

                                    <p class="text-sm text-gray-600 mb-4">
                                        oleh {{ $book->author }}
                                    </p>

                                    <a href="#" class="inline-block w-full text-center bg-indigo-600 text-white font-medium py-2 px-4 rounded-lg hover:bg-indigo-700 transition-colors">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-1 sm:col-span-2 md:col-span-3">
                                <p class="text-center text-gray-500 text-lg">
                                    Belum ada buku di katalog.
                                p>
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-12">
                        {{ $books->links() }}
                    </div>
                </div>
            </main>

        </div>
    </body>
</html>