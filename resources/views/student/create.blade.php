<x-layout>
    <form action="{{ route('student.store')}}" method="POST" class="form-container">
        @csrf
        <h2>Create new Student</h2>

        <div class="form-group">
            <label for="name">Student Name:</label>
            <input 
            type="text" 
            id="name" 
            name="name" 
            value="{{ old('name') }}" required>
        </div>

        <div class="form-group">
            <label for="grade">Student Grade (0-100):</label>
            <input 
            type="number" 
            id="grade" 
            name="grade"
            value = "{{ old ('grade')}}" required>
        </div>

        <div class="form-group">
            <label for="info">Student Information:</label>
            <textarea 
            rows="5" 
            id="info" 
            name="info"
            required>{{ old('info')}}</textarea>
        </div>

        <div class="form-group">
            <label for="school_id">School:</label>
            <select id="school_id" name="school_id" required>
                <option value="" disabled selected>Select School</option>
                @foreach($school as $schools)
                <option value="{{ $schools->id }}" {{ $schools->id == old('school_id') ? 'selected' : ''}}>
                    {{ $schools->name }}
                </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn">Create Student</button>

        @if ($errors->any())
        <ul class= ".px-4 py-2 bg-red-100">
            @foreach($errors->all() as $error)
            <li class="my-2 text-red-500"> {{ $error }}</li>
            @endforeach
        </ul>
        @endif
    </form>
</x-layout>