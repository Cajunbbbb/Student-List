@extends('layout')

@section('title', 'Student Profile - Student Portal')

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
            .profile-card {
                background-color: #161615 !important;
                border-color: #3E3E3A !important;
            }
            
            .profile-card h1 {
                color: #EDEDEC !important;
            }
            
            .profile-field-label {
                color: #A1A09A !important;
            }
            
            .profile-field-value {
                color: #EDEDEC !important;
            }
        }
    </style>

    <div class="profile-card" style="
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
        ">Student Profile</h1>

        <!-- Sample Student Data Based on ID -->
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

        <div style="display: grid; gap: 1.5rem;">
            <!-- Name Field -->
            <div>
                <label class="profile-field-label" style="
                    display: block;
                    font-size: 0.875rem;
                    font-weight: 500;
                    color: #706f6c;
                    margin-bottom: 0.5rem;
                ">Name</label>
                <p class="profile-field-value" style="
                    font-size: 1.125rem;
                    color: #1b1b18;
                ">{{ $student['name'] }}</p>
            </div>

            <!-- Email Field -->
            <div>
                <label class="profile-field-label" style="
                    display: block;
                    font-size: 0.875rem;
                    font-weight: 500;
                    color: #706f6c;
                    margin-bottom: 0.5rem;
                ">Email</label>
                <p class="profile-field-value" style="
                    font-size: 1.125rem;
                    color: #1b1b18;
                ">{{ $student['email'] }}</p>
            </div>

            <!-- Course Field -->
            <div>
                <label class="profile-field-label" style="
                    display: block;
                    font-size: 0.875rem;
                    font-weight: 500;
                    color: #706f6c;
                    margin-bottom: 0.5rem;
                ">Course</label>
                <p class="profile-field-value" style="
                    font-size: 1.125rem;
                    color: #1b1b18;
                ">{{ $student['course'] }}</p>
            </div>

            <!-- Year Level Field -->
            <div>
                <label class="profile-field-label" style="
                    display: block;
                    font-size: 0.875rem;
                    font-weight: 500;
                    color: #706f6c;
                    margin-bottom: 0.5rem;
                ">Year Level</label>
                <p class="profile-field-value" style="
                    font-size: 1.125rem;
                    color: #1b1b18;
                ">{{ $student['year_level'] }}</p>
            </div>
        </div>

        <!-- Action Buttons -->
        <div style="
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #e3e3e0;
        ">
            <a href="{{ route('students.edit', $id) }}" style="
                display: inline-block;
                padding: 0.75rem 1.5rem;
                background-color: #1b1b18;
                color: white;
                text-decoration: none;
                border-radius: 0.375rem;
                font-weight: 500;
                transition: all 0.15s ease-out;
                border: 1px solid transparent;
                flex: 1;
                text-align: center;
            " onmouseover="this.style.backgroundColor='#000'" onmouseout="this.style.backgroundColor='#1b1b18'">
                Edit Student
            </a>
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
            " onmouseover="this.style.borderColor='#1b1b18'; this.style.backgroundColor='#f9f9f9'" onmouseout="this.style.borderColor='#e3e3e0'; this.style.backgroundColor='transparent'">
                Cancel
            </a>
        </div>
    </div>
@endsection
