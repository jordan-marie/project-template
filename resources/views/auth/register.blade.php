<x-guest-layout>
    <h3 class="card-title text-left mb-3">Register</h3>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="form-group">
            <label>Username</label>
            <input type="text" name="name" class="form-control p_input" value="{{ old('name') }}" required autofocus autocomplete="name">
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control p_input" value="{{ old('email') }}" required autocomplete="username">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control p_input" required autocomplete="new-password">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>
        <div class="form-group">
            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control p_input" required autocomplete="new-password">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>
        <div class="text-center">
            <button type="submit" class="btn btn-primary btn-block enter-btn">Register</button>
        </div>
        <div class="d-flex">
            <button class="btn btn-facebook col mr-2">
                <i class="mdi mdi-facebook"></i> Facebook </button>
            <button class="btn btn-google col">
                <i class="mdi mdi-google-plus"></i> Google plus </button>
        </div>
        <p class="sign-up text-center">Already have an Account?<a href="{{ route('login') }}"> Sign In</a></p>
        <p class="terms">By creating an account you are accepting our<a href="#"> Terms & Conditions</a></p>
    </form>
</x-guest-layout>
