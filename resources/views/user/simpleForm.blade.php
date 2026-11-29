@extends('template.main')
@section('title', "Simple Form")

@push('styles')
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{asset('resources/css/custom.css')}}"/>    
@endpush

@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body p-4">
                    <h4 class="card-title text-center mb-4 text-primary">Simple Form</h4>
                    
                    <form action="{{ route('compute.Submit') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="first_number" class="form-label fw-semibold">First Number</label>
                            <input type="number" step="any" class="form-control" id="first_num" name="first_number" placeholder="Enter a Number" required >
                        </div>

                        <div class="mb-4">
                            <label for="second_number" class="form-label fw-semibold">Second Number</label>
                            <input type="number" step="any" class="form-control" id="second_num" name="second_number" placeholder="Enter a Number" required >
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary py-2 fw-semibold">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection