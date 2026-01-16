@extends('layouts.app')

@section('title', 'Upload Results')
@section('page-title', 'Upload Academic Results')

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-lg shadow p-6">
    <form action="{{ route('admin.results.store') }}" method="POST">
        @csrf

        <div class="grid grid-cols-3 gap-4 mb-6">
            <div>
                <label class="block font-medium mb-2">Term *</label>
                <select name="term_id" class="w-full border rounded px-3 py-2" id="termSelect" required>
                    <option value="">Select Term</option>
                    @foreach($terms as $term)
                    <option value="{{ $term->id }}">{{ $term->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-medium mb-2">Subject *</label>
                <select name="subject_id" class="w-full border rounded px-3 py-2" id="subjectSelect" required>
                    <option value="">Select Subject</option>
                    @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-medium mb-2">Teacher *</label>
                <select name="teacher_id" class="w-full border rounded px-3 py-2" required>
                    <option value="">Select Teacher</option>
                    @foreach(\App\Models\Teacher::all() as $teacher)
                    <option value="{{ $teacher->id }}">{{ $teacher->user->full_name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mb-6">
            <label class="block font-medium mb-2">Class *</label>
            <select id="classSelect" class="w-full border rounded px-3 py-2" required>
                <option value="">Select Class</option>
                @foreach($classes as $class)
                <option value="{{ $class->id }}">{{ $class->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="border rounded p-4 mb-6 max-h-96 overflow-y-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left">Student Name</th>
                        <th class="px-4 py-2 text-left">Marks (0-100)</th>
                        <th class="px-4 py-2 text-left">Comment</th>
                    </tr>
                </thead>
                <tbody id="studentList">
                    <tr><td colspan="3" class="px-4 py-2 text-center text-gray-500">Select class to load students</td></tr>
                </tbody>
            </table>
        </div>

        <div class="flex gap-4">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded">Upload Results</button>
            <a href="{{ route('admin.results.index') }}" class="border px-6 py-2 rounded">Cancel</a>
        </div>
    </form>
</div>

<script>
document.getElementById('classSelect').addEventListener('change', function() {
    const classId = this.value;
    if (!classId) {
        document.getElementById('studentList').innerHTML = '<tr><td colspan="3" class="px-4 py-2 text-center text-gray-500">Select class to load students</td></tr>';
        return;
    }

    // Load students for selected class
    const tbody = document.getElementById('studentList');
    tbody.innerHTML = '';
    
    // This would normally fetch from server
    // For now, showing placeholder
    tbody.innerHTML = '<tr><td colspan="3" class="px-4 py-2 text-center text-gray-500">Load students dynamically</td></tr>';
});
</script>
@endsection
