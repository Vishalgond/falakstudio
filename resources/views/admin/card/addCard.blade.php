@extends('layout.admin')
@section('admindata')
<main class="main-content  mt-0">
    <section>
        <div class="page-header min-vh-75">
            <div class="container">
                <div class="row">
                    <div class="col-xl-6 col-lg-8 col-md-12 d-flex flex-column mx-auto">
                        <div class="card-header pb-0 mt-8">
                            <div class="">
                                @if(Session::has('success'))
                                    <h6 class="text-success" id="success">{{ Session::get('success') }}</h6>
                                @endif
                                <h6>Id Card</h6>
                            </div>
                            <div class="card-body">
                                <form role="form" method="post" action="{{route('addCard')}}" enctype="multipart/form-data">
                                    @csrf
                                    <label>Card  Language</label>
                                    <div class="mb-3">
                                        <select class="form-control" name="cardlang">
                                            <option value="">Select Language</option>
                                            <option value="en">English</option>
                                            <option value="hi">Hindi</option>
                                        </select>
                                        @if($errors->has('cardlang'))
                                            <div class="text-danger" id="cardlang">{{ $errors->first('cardlang') }}</div>
                                        @endif
                                    </div>
                                    <label>Card  No.</label>
                                    <div class="mb-3">
                                        <input type="text" class="form-control" placeholder="Card No."  name="cardno" onclick="hideError(this)" aria-label="Name" aria-describedby="email-addon">
                                        @if($errors->has('cardno'))
                                            <div class="text-danger" id="cardno">{{ $errors->first('cardno') }}</div>
                                        @endif
                                    </div>
                                    <label>Name</label>
                                    <div class="mb-3">
                                        <input type="text" class="form-control" placeholder="Name"  name="name" onclick="hideError(this)" aria-label="Name" aria-describedby="email-addon">
                                        @if($errors->has('name'))
                                            <div class="text-danger" id="name">{{ $errors->first('name') }}</div>
                                        @endif
                                    </div>
                                    <label>Father Name</label>
                                    <div class="mb-3">
                                        <input type="text" class="form-control" placeholder="Father Name" name="fathername" onclick="hideError(this)" aria-label="Name" aria-describedby="email-addon">
                                        @if($errors->has('fathername'))
                                            <div class="text-danger" id="fathername">{{ $errors->first('fathername') }}</div>
                                        @endif
                                    </div>
                                    <label>Mother Name</label>
                                    <div class="mb-3">
                                        <input type="text" class="form-control" placeholder="Mother Name" name="mothername" onclick="hideError(this)" aria-label="Name" aria-describedby="email-addon">
                                        @if($errors->has('mothername'))
                                            <div class="text-danger" id="mothername">{{ $errors->first('mothername') }}</div>
                                        @endif
                                    </div>
                                    <label>Class</label>
                                    <div class="mb-3">
                                        <input type="text" class="form-control" placeholder="Class" name="class" onclick="hideError(this)" aria-label="Name" aria-describedby="email-addon">
                                        @if($errors->has('class'))
                                            <div class="text-danger" id="class">{{ $errors->first('class') }}</div>
                                        @endif
                                    </div>
                                    <label>DOB</label>
                                    <div class="mb-3">
                                        <input type="text" class="form-control" placeholder="DOB" name="dob" onclick="hideError(this)" aria-label="Name" aria-describedby="email-addon">
                                        @if($errors->has('dob'))
                                            <div class="text-danger" id="dob">{{ $errors->first('dob') }}</div>
                                        @endif
                                    </div>
                                    <label>Email</label>
                                    <div class="mb-3">
                                        <input type="text" class="form-control" placeholder="Email" name="email" onclick="hideError(this)" aria-label="Name" aria-describedby="email-addon">
                                        @if($errors->has('email'))
                                            <div class="text-danger" id="email">{{ $errors->first('email') }}</div>
                                        @endif
                                    </div>
                                    <label>Phone</label>
                                    <div class="mb-3">
                                        <input type="text" class="form-control" placeholder="Phone" name="phone" onclick="hideError(this)" aria-label="Name" aria-describedby="email-addon">
                                        @if($errors->has('phone'))
                                            <div class="text-danger" id="phone">{{ $errors->first('phone') }}</div>
                                        @endif
                                    </div>
                                    <label>Card Type</label>
                                    <div class="mb-3">
                                        <select class="form-control" name="cardtype">
                                            <option value="">Select Card</option>
                                            <option value="health">Health</option>
                                            <option value="student">Student</option>
                                            <option value="police">Police</option>
                                            <option value="homegaurd">Homegaurd</option>
                                            <option value="traffic">Traffic Police</option>
                                        </select>
                                        @if($errors->has('cardtype'))
                                            <div class="text-danger" id="cardtype">{{ $errors->first('cardtype') }}</div>
                                        @endif
                                    </div>
                                    <label>Photo</label>
                                    <div class="mb-3">
                                        <input type="file" class="form-control" name="photo" onclick="hideError(this)" aria-label="File" aria-describedby="password-addon">
                                        @if($errors->has('photo'))
                                            <div class="text-danger" id="photo">{{ $errors->first('photo') }}</div>
                                        @endif
                                    </div>
                                    <label>College</label>
                                    <div class="mb-3">
                                        <input type="text" class="form-control" name="college" onclick="hideError(this)" aria-label="File" aria-describedby="password-addon">
                                        @if($errors->has('college'))
                                            <div class="text-danger" id="college">{{ $errors->first('college') }}</div>
                                        @endif
                                    </div>
                                    <label>Post</label>
                                    <div class="mb-3">
                                        <input type="text" class="form-control" name="post" onclick="hideError(this)" aria-label="File" aria-describedby="password-addon">
                                        @if($errors->has('post'))
                                            <div class="text-danger" id="post">{{ $errors->first('post') }}</div>
                                        @endif
                                    </div>
                                    <div class="mb-3">
                                        <label for="FormControlTextarea1" class="form-label">Address</label>
                                        <textarea class="form-control" name="address" onclick="hideError(this)" id="FormControlTextarea1" rows="3"></textarea>
                                        @if($errors->has('address'))
                                            <div class="text-danger" id="address">{{ $errors->first('address') }}</div>
                                        @endif
                                    </div>
                                    <label>Adhar No.</label>
                                    <div class="mb-3">
                                        <input type="text" class="form-control" name="adhar" onclick="hideError(this)" aria-label="File" aria-describedby="password-addon">
                                        @if($errors->has('adhar'))
                                            <div class="text-danger" id="adhar">{{ $errors->first('adhar') }}</div>
                                        @endif
                                    </div>
                                    <div class="text-center">
                                        <button type="submit" class="btn bg-gradient-info w-100 mt-4 mb-0">Submit</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection