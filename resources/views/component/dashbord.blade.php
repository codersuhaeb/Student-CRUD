@extends('app')
@section('title','Dashbord')
@section('content')
{{-- regirstation comptele message  --}}
@if(session('message'))
    <div id="session-alert" class="alert alert-success text-center">
        {{ session('message') }}
    </div>

    <script>
        setTimeout(function() {
            var alert = document.getElementById('session-alert');
            if (alert) {
                alert.classList.add('fade');
                alert.classList.remove('show'); 
                alert.style.display = 'none'; 
            }
        }, 3000);
    </script>
@endif

<table class="table table-success table-striped">
    <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">Name</th>
            <th scope="col">Email</th>
            <th scope="col">Phone</th>
            <th scope="col">Depertment</th>
            <th scope="col">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($students as $student)
        <tr>
            <th scope="row">{{ $student->id }}</th>
            <td>{{ $student->name }}</td>
            <td>{{ $student->email }}</td>
            <td>{{ $student->phone }}</td>
            <td>{{ $student->department }}</td>
            <td><a href="{{ route('edit', $student->id) }}" class="btn btn-primary">Edit</a>
                <a href="{{ route('delete', $student->id) }}" class="btn btn-danger">Delete</a></td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection