@extends('template.main')
@section('title', "Login Form - Assignment")

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-sm-12 col-md-5 col-lg-4">
            <div class="border boarder-dark p-4 shadow-sm">
                <form>
                    <div class="row mb-3 align-items-center">
                        <label for="email" class="col-4 col-form-label text-end">Email</label>
                        <div class="col-8">
                            <input type="text" class="form-control" placeholder="@gmail.com" aria-label="Example text with button addon" aria-describedby="button-addon1">
                        </div>
                    </div>
                    
                    <div class="row mb-3 align-items-center">
                        <label for="password" class="col-4 col-form-label text-end">Password</label>
                        <div class="col-8">
                            <input type="password" class="form-control" placeholder="password" aria-describedby="button-addon1">
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-center align-items-center gab-3 offset-2">
                        <button type="submit" class="btn btn-primary">Login</button>
                        <a href="/login" class="ForgotPassword"> Forgot Password</a>
                    </div>
                </form>   
            </div>
        </div>

        <section class="col-sm-12 col-md-7 col-lg-8 text-center main-header">
            <h1>Pricing</h1>
            <p class="intro text-muted medium mx-auto mb-4">
                Lorem ipsum dolor, sit amet consectetur adipisicing elit. Officia repellendus ipsum corporis tempora. Laudantium veritatis ipsam modi expedita soluta perferendis amet fugit ullam provident quod? Placeat minus numquam illum tempora?
            </p>

            <div class="row g-3 mb-5 box-grid">
                <div class="col-4">
                    <div class="ration ratio-1x1 border border-dark crossed-box">
                        <img src="https://i.pinimg.com/736x/f2/7c/f1/f27cf16356840cfeee1ee09a6b0e35c7.jpg" class="w-100 h-100 object-fit-cover" alt="Picture 1">
                    </div>
                </div>

                <div class="col-4">
                    <div class="ration ratio-1x1 border border-dark crossed-box">
                        <img src="https://static.vecteezy.com/system/resources/thumbnails/021/059/825/small/chatgpt-logo-chat-gpt-icon-on-green-background-free-vector.jpg" class="w-100 h-100 object-fit-cover" alt="Picture 2">
                    </div> 
                </div>

                <div class="col-4">
                    <div class="ration ratio-1x1 border border-dark crossed-box">
                        <img src="https://i.pinimg.com/736x/23/07/42/230742182b2195e7d3f2efb8d004cc7e.jpg" class="h-100 w-100 object-fit-cover" alt="Picture 3">
                    </div> 
                </div>

                <div class="col-4">
                    <div class="ration ratio-1x1 border border-dark crossed-box">
                        <img src="https://play-lh.googleusercontent.com/k8x8lIEyPvswXa4asac76oM6ULDY8GeZhboSxgy9Rkv3wJzFJddrkRfll_c98C1qCXAPo6Z8oQVOWGySoQ-mCg=w240-h480-rw" class="h-100 w-100 object-fit-cover" alt="Picture 4">
                    </div> 
                </div>

                <div class="col-4">
                    <div class="ration ratio-1x1 border border-dark crossed-box">
                        <img src="https://i.pinimg.com/736x/8d/dd/5d/8ddd5d34a6c2327e0d283f78e3b1d91f.jpg" class="h1-100 w-100 object-fit-cover" alt="Picture 5">
                    </div> 
                </div>

                <div class="col-4">
                    <div class="ration ratio-1x1 border border-dark crossed-box">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRCOIeEMh-umdhvBa_rNkWzpqY1lfWnD0v5p65QePxy7g&s=10" class="h-100 w-100 object-fit-cover" alt="Picture 6">
                    </div> 
                </div>
            </div>

            <div class="w-100">
                <h1 class="fw-bold mb-3">Compare Plans</h1>
                <table class="table table-hover align-middle">
                    <thead>
                        <tr class="border-bottom border-dark">
                        <th scope="col" class="text-start w-50"></th>
                        <th scope="col">Free</th>
                        <th scope="col">Pro</th>
                        <th scope="col">Enterprise</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th scope="row">Public</th>
                            <td>&#10003;</td>
                            <td>&#10003;</td>
                            <td>&#10003;</td>
                        </tr>
                        <tr>
                            <th scope="row">Private</th>
                            <td>&#10003;</td>
                            <td>&#10003;</td>
                            <td>-</td>
                        </tr>
                        <tr>
                            <th scope="row">Permission</th>
                            <td>-</td>
                            <td>&#10003;</td>
                            <td>&#10003;</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
        
    </div>
</div>

@endsection