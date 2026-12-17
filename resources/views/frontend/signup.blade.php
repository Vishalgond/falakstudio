@include('frontend.layout.header')
<section class="ti_padding_top_60">
    <div class="container">
      <div class="row">
        <div class="col-lg-3"></div>
        <div class="col-lg-6 login p-5">
          @if(Session::has('success'))
          <h6 class="text-success" id="success">{{ Session::get('success') }}</h6>
          @endif
          <h2 class="widget-title text-center">Sign Up</h2>
          <form method="post" action="{{route('signup')}}">
            @csrf
            <div class="mb-3">
              <label for="InputEmail1" class="form-label">Full Name</label>
              <input type="text" class="form-control" name="name" id="InputEmail1" onclick="hideError(this)" aria-describedby="emailHelp">
              @if($errors->has('name'))
              <div class="text-danger" id="name">{{ $errors->first('name') }}</div>
              @endif
            </div>
            <div class="mb-3">
              <label for="InputEmail1" class="form-label">Email</label>
              <input type="text" class="form-control" name="email" id="InputEmail1" onclick="hideError(this)" aria-describedby="emailHelp">
              @if($errors->has('email'))
              <div class="text-danger" id="email">{{ $errors->first('email') }}</div>
              @endif
            </div>
            <div class="mb-3">
                <label for="InputPhone" class="form-label">Phone No.</label>
                <input type="text" class="form-control" name="phone" id="InpuEmail" onclick="hideError(this)" aria-describedby="emailHelp">
                @if($errors->has('phone'))
                <div class="text-danger" id="phone">{{ $errors->first('phone') }}</div>
                @endif
            </div>
            <label for="password1" class="form-label">Password</label>
            <div class="input-group mb-3">            
              <input type="password" class="form-control" name="password" id="password1" onclick="hideError(this)">
              <span class="input-group-text"><i class="far fa-eye-slash eye1" id="togglePassword"></i></span>
              @if($errors->has('password'))
              <div class="text-danger" id="password">{{ $errors->first('password') }}</div>
              @endif
            </div>
            <label for="password2" class="form-label">Conform Password</label>
            <div class="input-group mb-3">           
              <input type="password" class="form-control" name="confirm_password" id="password2" onclick="hideError(this)"/>
             <span class="input-group-text"><i class="far fa-eye-slash eye2" id="togglePassword"></i></span>
              @if($errors->has('confirm_password'))
              <div class="text-danger" id="confirm_password">{{ $errors->first('confirm_password') }}</div>
              @endif
            </div>
            <button type="submit" class="btn-submit">Sign Up</button>
          </form>
          <span>Already have an account ?</span><span><a href="{{route('login')}}">Login</a></span>
        </div>
        <div class="col-lg-3"></div>
      </div>
    </div>
  </section>
  @include('frontend.layout.footer')