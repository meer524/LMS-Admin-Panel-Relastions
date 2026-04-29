@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    <div class="row">
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Total Teachers</h5>
                    <h2>{{ $teachers }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Total Students</h5>
                    <h2>{{ $students }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Total Courses</h5>
                    <h2>{{ $courses }}</h2>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title">Total Subjects</h5>
                    <h2>{{ $subjects }}</h2>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
            <div class="card text-white bg-secondary">
                <div class="card-body">
                    <h5 class="card-title">Total Departments</h5>
                    <h2>{{ $departments }}</h2>
                </div>
            </div>
        </div>

    <center><h3 class="mt-5">{{'Relations'}}</h3></center>
    <table class="table table-striped table-bordered table-hover">
        <thead class="table-light">
            <tr >
                <th style="background: gray;color:white;">Many-To-Many</th>
                <th style="background: gray;color:white;">One-To-Many</th>
                <th style="background: gray;color:white;">#</th>
            </tr>
            <tr>
                <td >Teachers And Subjects, Show subjects in teacher, and add multiple records</td>
                <td>Teachers And Subjects</td>
            </tr>
            <tr>
                <td>#</td>
                <td>Teachers And Department</td>
            </tr>
            <tr>
                <td>Courses And Subjects</td>
                <td>Courses And Subjects</td>
            </tr>
            <tr>
                <td>#</td>
                <td>Students And Courses</td>
            </tr>
        </thead>
    </table>
    @endsection