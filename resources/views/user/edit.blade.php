@extends('template.main')
@section('title', "User Edit")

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

<body class = "registerForm">
    
    <h1 style = color:red;> Edit: {{ $studentId }} </h1> 
    <h1> Name: {{ $name }} </h1> 

    <div class="mb-3">
        <label for="exampleFormControlInput1" class="form-label">Email address</label>
        <input type="email" style=color:blue!important class="form-control" id="emailAddr" placeholder="name@example.com">
    </div>
    <div class="mb-3">
        <label for="exampleFormControlTextarea1" class="form-label">Example textarea</label>
        <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
    </div>

</body>

@endsection