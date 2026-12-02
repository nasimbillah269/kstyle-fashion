@extends(general()->theme.'.layouts.app') @section('title')
<title>Login | {{general()->title}}</title>
@endsection @section('SEO')
<meta name="description" content="{!!general()->meta_description!!}" />
<meta name="keywords" content="{{general()->meta_keyword}}" />
<meta property="og:title" content="{{general()->meta_title}}" />
<meta property="og:description" content="{!!general()->meta_description!!}" />
<meta property="og:image" content="{!!general()->meta_description!!}" />
<meta property="og:url" content="{{route('login')}}" />
@endsection

@section('contents')
<div class="kauth">
    <div class="kauth-head">
        <h1>My Account</h1>
        <ul class="kauth-crumb">
            <li><a href="{{ route('index') }}">Home</a></li>
            <li>Log-In</li>
        </ul>
    </div>

    <div class="container">
        <div class="kauth-card">
            <div class="kauth-card-top">
                <span class="kauth-badge"><i class="fa fa-user"></i></span>
                <h2>Welcome back</h2>
                <p>Log in to track orders and check out faster.</p>
            </div>

            @if($errors->has('username') || $errors->has('password') || session('loginfail') || session('loginfailP'))
            <div class="kauth-alert">
                <i class="fa fa-exclamation-circle"></i>
                <div>
                    @if($errors->has('username'))<span>{{ $errors->first('username') }}</span>@endif
                    @if($errors->has('password'))<span>{{ $errors->first('password') }}</span>@endif
                    @if(session('loginfail'))<span>{{ session('loginfail') }}</span>@endif
                    @if(session('loginfailP'))<span>{{ session('loginfailP') }}</span>@endif
                </div>
            </div>
            @endif

            <form action="{{ route('login') }}" method="post">
                @csrf
                <div class="kauth-field">
                    <label class="kauth-label" for="kauth-username">Username or email address <span class="req">*</span></label>
                    <div class="kauth-input {{ $errors->has('username') || session('loginfail') ? 'is-invalid' : '' }}">
                        <i class="fa fa-envelope kauth-ico"></i>
                        <input type="text" id="kauth-username" name="username" value="{{ old('username') }}" class="form-control" placeholder="you@example.com" autocomplete="username" required />
                    </div>
                </div>

                <div class="kauth-field">
                    <label class="kauth-label" for="kauth-password">Password <span class="req">*</span></label>
                    <div class="kauth-input {{ $errors->has('password') || session('loginfailP') ? 'is-invalid' : '' }}">
                        <i class="fa fa-lock kauth-ico"></i>
                        <input type="password" id="kauth-password" name="password" class="form-control" placeholder="Enter your password" autocomplete="current-password" required />
                        <button type="button" class="kauth-eye" data-target="kauth-password" aria-label="Show password"><i class="fa fa-eye"></i></button>
                    </div>
                </div>

                <div class="kauth-row">
                    <a href="{{ route('forgotPassword') }}">Lost your password?</a>
                </div>

                <button type="submit" class="kauth-submit">Log In <i class="fa fa-arrow-right"></i></button>
            </form>

            <div class="kauth-divider">or</div>
            <p class="kauth-switch">New to {{ general()->title }}?<a href="{{ route('register') }}">Create an account</a></p>
        </div>

        <div class="kauth-trust">
            <span><i class="fa fa-lock"></i> Secure login</span>
            <span><i class="fa fa-truck"></i> Track your orders</span>
            <span><i class="fa fa-check-circle"></i> Faster checkout</span>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
    $(document).on('click', '.kauth-eye', function () {
        var input = document.getElementById($(this).data('target'));
        var show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        $(this).attr('aria-label', show ? 'Hide password' : 'Show password')
            .find('i').toggleClass('fa-eye', !show).toggleClass('fa-eye-slash', show);
    });
</script>
@endpush
