<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title', 'Student Portal')</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                * {
                    margin: 0;
                    padding: 0;
                    box-sizing: border-box;
                }

                html, body {
                    font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
                    line-height: 1.5;
                }

                body {
                    background-color: #FDFDFC;
                    color: #1b1b18;
                }

                @media (prefers-color-scheme: dark) {
                    body {
                        background-color: #0a0a0a;
                        color: #EDEDEC;
                    }
                }

                header {
                    background-color: #1b1b18;
                    color: white;
                    padding: 1.5rem 0;
                    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
                    position: sticky;
                    top: 0;
                    z-index: 100;
                }

                @media (prefers-color-scheme: dark) {
                    header {
                        background-color: #0a0a0a;
                        border-bottom: 1px solid #3E3E3A;
                    }
                }

                .header-container {
                    max-width: 56rem;
                    margin: 0 auto;
                    padding: 0 1.5rem;
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                }

                .portal-title {
                    font-size: 1.5rem;
                    font-weight: 600;
                    text-decoration: none;
                    color: white;
                    transition: opacity 0.15s ease-out;
                }

                .portal-title:hover {
                    opacity: 0.8;
                }

                nav {
                    display: flex;
                    gap: 2rem;
                    list-style: none;
                }

                nav a {
                    color: white;
                    text-decoration: none;
                    font-size: 0.875rem;
                    padding: 0.5rem 0;
                    border-bottom: 2px solid transparent;
                    transition: all 0.15s ease-out;
                }

                nav a:hover {
                    border-bottom-color: white;
                    opacity: 0.8;
                }

                nav a.active {
                    border-bottom-color: #F53003;
                    font-weight: 500;
                }

                .container {
                    max-width: 56rem;
                    margin: 0 auto;
                    padding: 2rem 1.5rem;
                }

                main {
                    min-height: calc(100vh - 200px);
                }

                footer {
                    background-color: #f0f0f0;
                    color: #706f6c;
                    text-align: center;
                    padding: 2rem;
                    margin-top: 3rem;
                    font-size: 0.875rem;
                }

                @media (prefers-color-scheme: dark) {
                    footer {
                        background-color: #161615;
                        color: #A1A09A;
                    }
                }

                @media (max-width: 640px) {
                    nav {
                        gap: 1rem;
                        flex-direction: column;
                    }

                    .header-container {
                        flex-direction: column;
                        gap: 1rem;
                    }
                }
            </style>
        @endif
    </head>
    <body>
        <header>
            <div class="header-container">
                <a href="{{ route('home') }}" class="portal-title">Student Portal</a>
                <nav>
                    <a href="{{ route('home') }}" class="@if(Route::currentRouteName() === 'home') active @endif">Home</a>
                    <a href="{{ route('students.index') }}" class="@if(Route::currentRouteName() === 'students.index') active @endif">Students</a>
                    <a href="{{ route('students.create') }}" class="@if(Route::currentRouteName() === 'students.create') active @endif">Add Student</a>
                </nav>
            </div>
        </header>

        <main>
            <div class="container">
                @yield('content')
            </div>
        </main>

        <footer>
            <p>&copy; {{ date('Y') }} Student Portal. All rights reserved.</p>
        </footer>
    </body>
</html>
