<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Welcome to the Student Portal</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                /*! tailwindcss v4.0.7 | MIT License | https://tailwindcss.com */
                @layer theme {
                    :root, :host {
                        --font-sans: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
                    }
                }
                
                @layer base {
                    * {
                        margin: 0;
                        padding: 0;
                        box-sizing: border-box;
                    }
                    
                    html, body {
                        font-family: var(--font-sans);
                    }
                    
                    body {
                        background-color: #FDFDFC;
                        color: #1b1b18;
                        line-height: 1.5;
                    }
                    
                    @media (prefers-color-scheme: dark) {
                        body {
                            background-color: #0a0a0a;
                            color: #EDEDEC;
                        }
                    }
                }
                
                @layer components {
                    .btn-primary {
                        display: inline-block;
                        padding: 0.75rem 1.5rem;
                        background-color: #1b1b18;
                        color: white;
                        text-decoration: none;
                        border-radius: 0.375rem;
                        font-weight: 500;
                        transition: all 0.15s ease-out;
                        border: 1px solid transparent;
                    }
                    
                    .btn-primary:hover {
                        background-color: #000;
                        border-color: #1b1b18;
                    }
                    
                    @media (prefers-color-scheme: dark) {
                        .btn-primary {
                            background-color: #EDEDEC;
                            color: #1b1b18;
                        }
                        
                        .btn-primary:hover {
                            background-color: #fff;
                        }
                    }
                    
                    .container {
                        max-width: 56rem;
                        margin: 0 auto;
                        padding: 0 1.5rem;
                    }
                    
                    .page-header {
                        text-align: center;
                        margin-bottom: 3rem;
                    }
                    
                    .page-title {
                        font-size: 2.25rem;
                        font-weight: 600;
                        margin-bottom: 1rem;
                        line-height: 1.2;
                    }
                    
                    .page-description {
                        font-size: 1.125rem;
                        color: #706f6c;
                        max-width: 28rem;
                        margin: 0 auto 2rem;
                        line-height: 1.625;
                    }
                    
                    @media (prefers-color-scheme: dark) {
                        .page-description {
                            color: #A1A09A;
                        }
                    }
                    
                    .cta-section {
                        display: flex;
                        flex-direction: column;
                        align-items: center;
                        gap: 1rem;
                    }
                    
                    .nav-links {
                        position: absolute;
                        top: 1.5rem;
                        right: 1.5rem;
                        display: flex;
                        gap: 1rem;
                    }
                    
                    .nav-link {
                        padding: 0.375rem 1.25rem;
                        border: 1px solid #19140035;
                        color: #1b1b18;
                        text-decoration: none;
                        border-radius: 0.25rem;
                        font-size: 0.875rem;
                        transition: all 0.15s ease-out;
                    }
                    
                    .nav-link:hover {
                        border-color: #1915014a;
                    }
                    
                    @media (prefers-color-scheme: dark) {
                        .nav-link {
                            color: #EDEDEC;
                            border-color: #3E3E3A;
                        }
                        
                        .nav-link:hover {
                            border-color: #62605b;
                        }
                    }
                }
            </style>
        @endif
    </head>
    <body>
        <div class="nav-links">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="nav-link">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="nav-link">Log in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="nav-link">Register</a>
                    @endif
                @endauth
            @endif
        </div>

        <div class="container" style="display: flex; align-items: center; justify-content: center; min-height: 100vh;">
            <div style="width: 100%;">
                <div class="page-header">
                    <h1 class="page-title">Welcome to the Student Portal</h1>
                    <p class="page-description">
                        Manage and track student information, grades, and academic progress all in one place.
                        Our comprehensive student portal provides tools for efficient educational management.
                    </p>
                </div>

                <div class="cta-section">
                    <a href="{{ route('students.index') }}" class="btn-primary">
                        View Student List
                    </a>
                </div>
            </div>
        </div>
    </body>
</html>
