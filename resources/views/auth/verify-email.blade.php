@extends('layouts.app')
@section('title', 'Verify Email')

@push('styles')
<style>
.auth-section { min-height: 100vh; display:flex; align-items:center; justify-content:center; background: linear-gradient(135deg, #fde8e8, #fdf6ee); padding: 60px 20px; }
.auth-card { background:#fff; border-radius:24px; padding:48px; box-shadow: 0 20px 60px rgba(74,44,20,0.12); width:100%; max-width:480px; text-align:center; }
</style>
@endpush

@section('content')
<section class="auth-section">
  <div class="auth-card">
    <div style="font-size:4rem;margin-bottom:16px">📧</div>
    <h2 style="font-family:'Playfair Display',serif;color:var(--brown-dark);margin-bottom:12px">Check Your Email</h2>
    <p style="color:var(--text-soft);margin-bottom:28px;line-height:1.7">
      We've sent a verification link to your email address. Please click the link to verify your account before logging in.
    </p>

    @if (session('success'))
      <div class="alert-gh success" style="margin-bottom:20px">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}">
      @csrf
      <button type="submit" class="btn-primary-gh">Resend Verification Email</button>
    </form>

    <form method="POST" action="{{ route('logout') }}" style="margin-top:16px">
      @csrf
      <button type="submit" class="btn-outline-gh" style="font-size:0.85rem;padding:10px 24px">Logout</button>
    </form>
  </div>
</section>
@endsection
