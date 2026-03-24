@extends('layouts.app')
@section('title', 'Register')

@push('styles')
<style>
.auth-section {
  min-height: 100vh; display: flex; align-items: center; justify-content: center;
  background: linear-gradient(135deg, #fde8e8, #fdf6ee); padding: 60px 20px;
}
.auth-card {
  background: #fff; border-radius: 24px; padding: 48px;
  box-shadow: 0 20px 60px rgba(74,44,20,0.12); width: 100%; max-width: 520px;
}
.auth-logo { font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 700; color: var(--brown-dark); text-align: center; margin-bottom: 8px; }
.auth-logo span { color: var(--accent); font-style: italic; }
</style>
@endpush

@section('content')
<section class="auth-section">
  <div class="auth-card">
    <div class="auth-logo">GH <span>Delights</span></div>
    <p style="text-align:center;color:var(--text-soft);margin-bottom:32px">Create your account</p>

    @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
      @csrf
      <div class="row g-3">
        <div class="col-12">
          <label class="form-label-gh">Full Name *</label>
          <input type="text" name="name" class="form-control-gh" value="{{ old('name') }}" required/>
        </div>
        <div class="col-12">
          <label class="form-label-gh">Email Address *</label>
          <input type="email" name="email" class="form-control-gh" value="{{ old('email') }}" required/>
        </div>
        <div class="col-md-6">
          <label class="form-label-gh">Password *</label>
          <input type="password" name="password" class="form-control-gh" required/>
        </div>
        <div class="col-md-6">
          <label class="form-label-gh">Confirm Password *</label>
          <input type="password" name="password_confirmation" class="form-control-gh" required/>
        </div>
        <div class="col-md-6">
          <label class="form-label-gh">Phone</label>
          <input type="tel" name="phone" class="form-control-gh" value="{{ old('phone') }}"/>
        </div>
        <div class="col-md-6">
          <label class="form-label-gh">Profile Photo</label>
          <input type="file" name="photo" class="form-control" accept="image/*"/>
        </div>
        <div class="col-12">
          <label class="form-label-gh">Address</label>
          <textarea name="address" class="form-control-gh" rows="2">{{ old('address') }}</textarea>
        </div>
        <div class="col-12">
          <button type="submit" class="btn-primary-gh w-100" style="margin-top:8px">Create Account</button>
        </div>
      </div>
    </form>

    <p style="text-align:center;margin-top:24px;font-size:0.9rem;color:var(--text-soft)">
      Already have an account? <a href="{{ route('login') }}" style="color:var(--accent);font-weight:700">Sign in</a>
    </p>
  </div>
</section>
@endsection
