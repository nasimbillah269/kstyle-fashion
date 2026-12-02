@extends(general()->theme.'.layouts.app') @section('title')
<title>Create Account | {{general()->title}}</title>
@endsection @section('SEO')
<meta name="description" content="{!!general()->meta_description!!}" />
<meta name="keywords" content="{{general()->meta_keyword}}" />
<meta property="og:title" content="{{general()->meta_title}}" />
<meta property="og:description" content="{!!general()->meta_description!!}" />
<meta property="og:image" content="{!!general()->meta_description!!}" />
<meta property="og:url" content="{{route('register')}}" />
@endsection

@section('contents')
<div class="kauth">
    <div class="kauth-head">
        <h1>My Account</h1>
        <ul class="kauth-crumb">
            <li><a href="{{ route('index') }}">Home</a></li>
            <li>Sign-Up</li>
        </ul>
    </div>

    <div class="container">
        <div class="kauth-card">
            <div class="kauth-card-top">
                <span class="kauth-badge"><i class="fa fa-user-plus"></i></span>
                <h2>Create your account</h2>
                <p>Join {{ general()->title }} for faster checkout and easy order tracking.</p>
            </div>

            @include(App\Models\General::first()->theme.'.alerts')

            <form action="{{ route('register') }}" method="post">
                @csrf
                <div class="kauth-field">
                    <label class="kauth-label" for="kauth-name">Username <span class="req">*</span></label>
                    <div class="kauth-input {{ $errors->has('name') ? 'is-invalid' : '' }}">
                        <i class="fa fa-user-o kauth-ico"></i>
                        <input type="text" id="kauth-name" name="name" value="{{ old('name') }}" class="form-control" placeholder="Your name" autocomplete="name" required />
                    </div>
                    @if($errors->has('name'))<span class="kauth-err">{{ $errors->first('name') }}</span>@endif
                </div>

                <div class="kauth-field">
                    <label class="kauth-label" for="kauth-email">Email address <span class="req">*</span></label>
                    <div class="kauth-input {{ $errors->has('email') ? 'is-invalid' : '' }}">
                        <i class="fa fa-envelope kauth-ico"></i>
                        <input type="email" id="kauth-email" name="email" value="{{ old('email') }}" class="form-control" placeholder="you@example.com" autocomplete="email" required />
                    </div>
                    @if($errors->has('email'))<span class="kauth-err">{{ $errors->first('email') }}</span>@endif
                </div>

                <div class="kauth-field">
                    <label class="kauth-label" for="kauth-password">Password <span class="req">*</span></label>
                    <div class="kauth-input {{ $errors->has('password') ? 'is-invalid' : '' }}">
                        <i class="fa fa-lock kauth-ico"></i>
                        <input type="password" id="kauth-password" name="password" class="form-control" placeholder="Create a password" autocomplete="new-password" required />
                        <button type="button" class="kauth-eye" data-target="kauth-password" aria-label="Show password"><i class="fa fa-eye"></i></button>
                    </div>
                    @if($errors->has('password'))
                    <span class="kauth-err">{{ $errors->first('password') }}</span>
                    @endif
                </div>

                <p class="kauth-note">
                    Your personal data will be used to support your experience throughout this website, to manage access to your account, and for other purposes described in our
                    <a href="{{ route('pageView', 'privacy-policy') }}" target="_blank">Privacy Policy</a>.
                </p>

                <button type="submit" class="kauth-submit">Create Account <i class="fa fa-arrow-right"></i></button>
            </form>

            <div class="kauth-divider">or</div>
            <p class="kauth-switch">Already have an account?<a href="{{ route('login') }}">Log in</a></p>
        </div>

        <div class="kauth-trust">
            <span><i class="fa fa-lock"></i> Your data is safe</span>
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
