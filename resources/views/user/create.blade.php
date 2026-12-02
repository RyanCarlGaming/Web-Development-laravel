@extends('template.main')
@section('title', "Create")

@push('styles')
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <!--<link rel="stylesheet" href="{{asset('resources/css/custom.css')}}"/>-->  
@endpush

@section('content')
<div class = "container-sm">
    <h1>Create Page</h1>

    <!--<div class="container-lg">
        <div class="row">
            <div class="col-xl-4 col-lg-3 col-md-6 col-xxl-3"><p>Box 1</p></div>
            <div class="col-xl-4 col-lg-3 col-md-6 col-xxl-3"><p>Box 2</p></div>
            <div class="col-xl-4 col-lg-3 col-md-6 col-xxl-3"><p>Box 3</p></div>
            <div class="col-xl-4 col-lg-3 col-md-6 col-xxl-3"><p>Box 4</p></div>
        </div>
    </div>-->



    <!--<div class="input-group mb-3">
        <button class="btn btn-outline-secondary" type="button" id="button-addon1" style="color:blue"><i class="bi bi-discord"></i> Button</button>
        <input type="text" class="form-control" placeholder="" aria-label="Example text with button addon" aria-describedby="button-addon1">
    </div>

    <div class="input-group mb-3">
        <input type="text" class="form-control" placeholder="Recipient’s username" aria-label="Recipient’s username" aria-describedby="button-addon2">
        <button class="btn btn-outline-secondary" type="button" id="button-addon2" style="color:blue">Button</button>
    </div>

    <div class="input-group mb-3">
        <button class="btn btn-outline-secondary" type="button" style="color:green">Button</button>
        <button class="btn btn-outline-secondary" type="button" style="color:red">Button</button>
        <input type="text" class="form-control" placeholder="" aria-label="Example text with two button addons">
    </div>

    <div class="input-group">
        <input type="text" class="form-control" placeholder="Recipient’s username" aria-label="Recipient’s username with two button addons">
        <button class="btn btn-outline-secondary" type="button" style="color:cyan">Button</button>
        <button class="btn btn-outline-secondary" type="button" style="color:darkred">Button</button>
    </div>
    
    <br> -->


    <div class="row">
        <div class="bg-primary col-md-4 col-lg-6 col-sm-1">
            <form method="POST" action="{{ route('user.submit') }}">
                @csrf
                <h1>Email</h1>
                <input type="text" name="email" class="form-control" placeholder="">
                
                <h1>First Name</h1>
                <input type="text" name="first_name" class="form-control" placeholder="">

                <h1>Last Name</h1>
                <input type="text" name="last_name" class="form-control" placeholder="">

                <h1>Middle Name</h1>
                <input type="text" name="middle_name" class="form-control" placeholder="">

                <h1>Birth Date</h1>
                <input type="date" name="birth_date" class="form-control" placeholder="">

                <br>

                <div class="dropdown">
                    <Label for="exampleStatus">
                        Status 
                    </Label>
                    <select class="form-select" name="status" aria-label="Default select example">
                        <option selected></option>
                        @foreach($statuses as $status)
                            <option value="{{$status -> id}}">{{$status -> display_name}}</option>


                        @endforeach
                    </select>
                </div>

                <br>

                <button class="btn btn-outline-secondary" type="submit" id="button-addon1" style="color:blue"><i class="bi bi-discord"></i> Submit</button>

            </form>
        </div>



<!---        <div class="bg-danger col-md-4 col-lg-6 col-sm-1">
            div2
        </div>

        <div class="bg-warning col-md-4 col-lg-6 col-sm-1">
            div3
        </div>

        <div class="bg-primary col-md-4 col-lg-6 col-sm-1">
            div4
        </div> 
--->
    </div>

</div>

@endsection