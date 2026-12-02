@extends('template.main')
@section('title', "List")

@push('styles')
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <!--<link rel="stylesheet" href="{{asset('resources/css/custom.css')}}"/>-->  
@endpush

@section('content')

    <table class="table">
        <thead>
            <tr>
                <th scope="col">First Name</th>
                <th scope="col">Last Name</th>
                <th scope="col">Middle Name</th>
                <th scope="col">Email</th>
                <th scope="col">AGE</th>
                <th scope="col">STATUS</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
                <tr>
                    <td>{{$user -> first_name}}</td>
                    <td>{{$user -> last_name}}</td>
                    <td>{{$user -> middle_name}}</td>
                    <td>{{$user -> email_addr}}</td>
                    <td>{{$user -> last_name . ', ' . $user -> first_name . ' ' . $user -> middle_name}} </td>
                    <!--<td>{{$user -> last_name}}, {{$user -> first_name}} {{$user -> middle_name}}</td>-->
                    <td>{{$user -> status -> display_name}}</td>
                </tr>
            @empty
            @endforelse
        </tbody>
    </table>
    <button type="button" class="btn btn-primary" onclick="window.history.back()">Back</button>


@endsection