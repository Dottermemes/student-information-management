<x-layout>
    <h1>{{ $students->name }}</h1>
    <div class="bg-gray-200 p-4 rounded">
        <p><strong>Grades: </strong> {{ $students->grade }}</p>
        <p><strong>Student Information: </strong></p>
        <p>{{ $students->info }}</p>
    </div>

    <div class="border-2 border-dashed bg-gray-100 px-3 pb-4 my-4 rounded">
        <h3>School Description</h3>
        <p><strong>School Name: </strong></p>{{$students->school->name}}
        <p><strong>Location: </strong></p>{{$students->school->location}}
        <p><strong>About School: </strong></p>
        <p>{{$students->school->desc}}</p>
    </div>

    <form action="{{ route('student.destroy', $students->id)}}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit"class="btn my-4"> Delete Student </button>
    </form>
</x-layout>