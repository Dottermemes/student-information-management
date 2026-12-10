<x-layout>
<h1> Students Available </h1>

    <ul>
        @foreach ($students as $student)
        <li>
            <x-card href="{{route ('student.display', $student->id) }}" :highlight="$student['grade'] > 75">
                <div>
                <h3><strong>{{ $student->name}}</strong></h3>
                <p> {{ $student->school->name }}</p>
                </div>
            </x-card>
        </li>
        @endforeach
    </ul>

    {{ $students->links()}}
</x-layout>