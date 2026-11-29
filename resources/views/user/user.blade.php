@extends('template.main')
@section('title', "User Guest")

@push('styles')
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <style>
        body {
            background-color: #f4f4f4;
            font-family: Arial, sans-serif;
        }

        h1 {
            color: black;
            font-style: italic;
            font-family: sans-serif;
        }

        p {
            color: #666666;
            line-height: 1.6;
        }

        #emailAddr {
            color: green;
            font-size: 40px;
        }

        .registerForm {
            background-color: cyan;
            color: red;
        }
    </style>   
@endpush

@section('content')

<h1> @ryancarl Account </h1>

@endsection