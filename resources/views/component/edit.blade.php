@extends('app')
@section('title','Dashbord')
@section('content')
<!-- Registration Form -->
                        <div class="col-md-12 d-flex align-items-center justify-content-center mb-4">
                            <div class="col-lg-6">
                            <div class="card shadow mb-4">
                                <!-- Card Header - Dropdown -->
                                <div
                                    class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary text-center">Update Student</h6>
                                    
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">
                                    <form action="{{ route('edit', $student->id) }}" method="post">
                                        @csrf
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Name</label>
                                            <input type="text" name="name" value="{{ $student->name }}" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter name">      
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Email</label>
                                            <input type="email" name="email" value="{{ $student->email }}" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter email">
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Phone</label>
                                            <input type="text" name="phone" value="{{ $student->phone }}" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter phone">
                                            </div>
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Depertment</label>
                                            <input type="text" name="department" value="{{ $student->department }}" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter depertment">
                                        </div>
                                        <div class="text-center">
                                            <button type="submit" class="btn btn-primary w-75">Submit</button>
                                        </div>
                                </div>
                            </div>
                        </div>
                        </div>
@endsection