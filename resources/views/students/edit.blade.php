@extends('layout')

@section('title', 'Edit Student - Student Portal')

@section('content')
    <div style="margin-bottom: 2rem;">
        <a href="{{ route('students.index') }}" style="
            display: inline-block;
            padding: 0.5rem 1rem;
            background-color: transparent;
            color: #1b1b18;
            text-decoration: none;
            border: 1px solid #e3e3e0;
            border-radius: 0.375rem;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.15s ease-out;
        " onmouseover="this.style.borderColor='#1b1b18'; this.style.backgroundColor='#f9f9f9'" onmouseout="this.style.borderColor='#e3e3e0'; this.style.backgroundColor='transparent'">
            ← Back to Student List
        </a>
    </div>

    <style>
        @media (prefers-color-scheme: dark) {
            .form-card {
                background-color: #161615 !important;
                border-color: #3E3E3A !important;
            }
            
            .form-card h1 {
                color: #EDEDEC !important;
            }
            
            .form-group label {
                color: #EDEDEC !important;
            }
            
            .form-group input,
            .form-group select {
                background-color: #0a0a0a !important;
                border-color: #3E3E3A !important;
                color: #EDEDEC !important;
            }
            
            .form-group input:focus,
            .form-group select:focus {
                border-color: #62605b !important;
                outline: none;
            }
        }
    </style>

    <div class="form-card" style="
        background-color: white;
        border: 1px solid #e3e3e0;
        border-radius: 0.5rem;
        padding: 2rem;
        max-width: 600px;
        margin: 0 auto;
    ">
        <h1 style="
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 2rem;
            color: #1b1b18;
        ">Edit Student</h1>

        <!-- Pre-filled Sample Data Based on ID -->
        @php
            $students = [
                1 => [
                    'name' => 'John Doe',
                    'email' => 'john.doe@university.edu',
                    'course' => 'Bachelor of Science in Information Technology',
                    'year_level' => '3rd Year'
                ],
                2 => [
                    'name' => 'Jane Smith',
                    'email' => 'jane.smith@university.edu',
                    'course' => 'Bachelor of Science in Computer Science',
                    'year_level' => '2nd Year'
                ],
                3 => [
                    'name' => 'Michael Johnson',
                    'email' => 'michael.johnson@university.edu',
                    'course' => 'Bachelor of Science in Information Systems',
                    'year_level' => '4th Year'
                ],
                4 => [
                    'name' => 'Sarah Williams',
                    'email' => 'sarah.williams@university.edu',
                    'course' => 'Bachelor of Engineering in Software',
                    'year_level' => '1st Year'
                ],
                5 => [
                    'name' => 'Emily Brown',
                    'email' => 'emily.brown@university.edu',
                    'course' => 'Bachelor of Science in Data Science',
                    'year_level' => '3rd Year'
                ]
            ];
            $student = $students[$id] ?? $students[1];
        @endphp

        <form action="{{ route('students.update', $id) }}" method="POST" style="display: grid; gap: 1.5rem;">
            @csrf
            @method('PUT')

            <!-- Name Field -->
            <div class="form-group">
                <label for="name" style="
                    display: block;
                    font-size: 0.875rem;
                    font-weight: 500;
                    color: #1b1b18;
                    margin-bottom: 0.5rem;
                ">Name *</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ $student['name'] }}"
                    required
                    style="
                        width: 100%;
                        padding: 0.75rem;
                        border: 1px solid #e3e3e0;
                        border-radius: 0.375rem;
                        font-size: 1rem;
                        font-family: inherit;
                        transition: all 0.15s ease-out;
                    "
                    onmouseover="this.style.borderColor='#1b1b18'"
                    onmouseout="this.style.borderColor='#e3e3e0'"
                >
            </div>

            <!-- Email Field -->
            <div class="form-group">
                <label for="email" style="
                    display: block;
                    font-size: 0.875rem;
                    font-weight: 500;
                    color: #1b1b18;
                    margin-bottom: 0.5rem;
                ">Email *</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ $student['email'] }}"
                    required
                    style="
                        width: 100%;
                        padding: 0.75rem;
                        border: 1px solid #e3e3e0;
                        border-radius: 0.375rem;
                        font-size: 1rem;
                        font-family: inherit;
                        transition: all 0.15s ease-out;
                    "
                    onmouseover="this.style.borderColor='#1b1b18'"
                    onmouseout="this.style.borderColor='#e3e3e0'"
                >
            </div>

            <!-- Course Field -->
            <div class="form-group">
                <label for="course" style="
                    display: block;
                    font-size: 0.875rem;
                    font-weight: 500;
                    color: #1b1b18;
                    margin-bottom: 0.5rem;
                ">Course *</label>
                <input
                    type="text"
                    id="course"
                    name="course"
                    value="{{ $student['course'] }}"
                    required
                    style="
                        width: 100%;
                        padding: 0.75rem;
                        border: 1px solid #e3e3e0;
                        border-radius: 0.375rem;
                        font-size: 1rem;
                        font-family: inherit;
                        transition: all 0.15s ease-out;
                    "
                    onmouseover="this.style.borderColor='#1b1b18'"
                    onmouseout="this.style.borderColor='#e3e3e0'"
                >
            </div>

            <!-- Year Level Field -->
            <div class="form-group">
                <label for="year_level" style="
                    display: block;
                    font-size: 0.875rem;
                    font-weight: 500;
                    color: #1b1b18;
                    margin-bottom: 0.5rem;
                ">Year Level *</label>
                <select
                    id="year_level"
                    name="year_level"
                    required
                    style="
                        width: 100%;
                        padding: 0.75rem;
                        border: 1px solid #e3e3e0;
                        border-radius: 0.375rem;
                        font-size: 1rem;
                        font-family: inherit;
                        transition: all 0.15s ease-out;
                        cursor: pointer;
                    "
                    onmouseover="this.style.borderColor='#1b1b18'"
                    onmouseout="this.style.borderColor='#e3e3e0'"
                >
                    <option value="">Select year level</option>
                    <option value="1st Year" @if($student['year_level'] === '1st Year') selected @endif>1st Year</option>
                    <option value="2nd Year" @if($student['year_level'] === '2nd Year') selected @endif>2nd Year</option>
                    <option value="3rd Year" @if($student['year_level'] === '3rd Year') selected @endif>3rd Year</option>
                    <option value="4th Year" @if($student['year_level'] === '4th Year') selected @endif>4th Year</option>
                </select>
            </div>

            <!-- Action Buttons -->
            <div style="
                display: flex;
                gap: 1rem;
                margin-top: 2rem;
                padding-top: 2rem;
                border-top: 1px solid #e3e3e0;
            ">
                <button
                    type="submit"
                    style="
                        display: inline-block;
                        padding: 0.75rem 1.5rem;
                        background-color: #1b1b18;
                        color: white;
                        border: none;
                        border-radius: 0.375rem;
                        font-weight: 500;
                        transition: all 0.15s ease-out;
                        cursor: pointer;
                        flex: 1;
                        font-size: 1rem;
                        font-family: inherit;
                    "
                    onmouseover="this.style.backgroundColor='#000'"
                    onmouseout="this.style.backgroundColor='#1b1b18'"
                >
                    Update Student
                </button>
                <a href="{{ route('students.index') }}" style="
                    display: inline-block;
                    padding: 0.75rem 1.5rem;
                    background-color: transparent;
                    color: #1b1b18;
                    text-decoration: none;
                    border: 1px solid #e3e3e0;
                    border-radius: 0.375rem;
                    font-weight: 500;
                    transition: all 0.15s ease-out;
                    flex: 1;
                    text-align: center;
                    font-size: 1rem;
                "
                    onmouseover="this.style.borderColor='#1b1b18'; this.style.backgroundColor='#f9f9f9'"
                    onmouseout="this.style.borderColor='#e3e3e0'; this.style.backgroundColor='transparent'"
                >
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
