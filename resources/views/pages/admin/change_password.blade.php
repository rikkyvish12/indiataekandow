@extends('layouts.admin.admin')

@section('content')
@php
    $backUrl = url('/admin/dashboard');
    if (Auth::user()->role === 'event') {
        $backUrl = url('/event_admin/event_list');
    } elseif (Auth::user()->role === 'association') {
        $backUrl = url('/assoc_admin/association_list');
    }

    $displayName = trim($user->name ?? 'User');
    $parts = preg_split('/\s+/', $displayName);
    $initials = strtoupper(substr($parts[0] ?? 'U', 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : substr($parts[0] ?? '', 1, 1)));
@endphp

<div class="adm-pwd-wrap">
    <div class="adm-pwd-card">
        <div class="adm-pwd-head">
            <div class="adm-pwd-head-left">
                <span class="adm-pwd-icon" aria-hidden="true"><i class="fas fa-shield-alt"></i></span>
                <div>
                    <h2 class="adm-pwd-title">Change Password</h2>
                    <p class="adm-pwd-sub">Keep your India Taekwondo console account secure with a strong password.</p>
                </div>
            </div>
            <a href="{{ $backUrl }}" class="adm-pwd-back">
                <i class="fas fa-arrow-left"></i>
                <span>Back</span>
            </a>
        </div>

        <div class="adm-pwd-account">
            <span class="adm-user-avatar" aria-hidden="true">{{ $initials }}</span>
            <div class="adm-pwd-account-info">
                <div class="adm-pwd-account-name">{{ $user->name }}</div>
                <div class="adm-pwd-account-meta">{{ $user->email }} &middot; <span class="text-capitalize">{{ $user->role }}</span></div>
            </div>
        </div>

        @if (session('password_status'))
            <div class="adm-pwd-alert is-success" role="alert">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('password_status') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="adm-pwd-alert is-error" role="alert">
                <i class="fas fa-exclamation-circle"></i>
                <div>
                    <strong>Please fix the following:</strong>
                    <ul class="mb-0 mt-1 pl-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('account.password.update') }}" class="adm-pwd-form" id="changePasswordForm" novalidate>
            @csrf

            <div class="adm-pwd-field">
                <label for="current_password">Current Password <span class="text-danger">*</span></label>
                <div class="adm-pwd-input-wrap">
                    <i class="fas fa-lock adm-pwd-lead-icon" aria-hidden="true"></i>
                    <input type="password"
                           id="current_password"
                           name="current_password"
                           class="form-control @error('current_password') is-invalid @enderror"
                           placeholder="Enter your current password"
                           autocomplete="current-password"
                           required>
                    <button type="button" class="adm-pwd-eye" data-toggle-pwd="current_password" aria-label="Show or hide current password">
                        <i class="far fa-eye"></i>
                    </button>
                </div>
                @error('current_password')
                    <div class="adm-pwd-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="adm-pwd-field">
                <label for="new_password">New Password <span class="text-danger">*</span></label>
                <div class="adm-pwd-input-wrap">
                    <i class="fas fa-key adm-pwd-lead-icon" aria-hidden="true"></i>
                    <input type="password"
                           id="new_password"
                           name="new_password"
                           class="form-control @error('new_password') is-invalid @enderror"
                           placeholder="Create a new password (min. 8 characters)"
                           autocomplete="new-password"
                           minlength="8"
                           required>
                    <button type="button" class="adm-pwd-eye" data-toggle-pwd="new_password" aria-label="Show or hide new password">
                        <i class="far fa-eye"></i>
                    </button>
                </div>
                @error('new_password')
                    <div class="adm-pwd-error">{{ $message }}</div>
                @enderror

                <div class="adm-pwd-strength" id="pwdStrengthBox">
                    <div class="adm-pwd-strength-bars">
                        <span></span><span></span><span></span><span></span>
                    </div>
                    <span class="adm-pwd-strength-text" id="pwdStrengthText">Password strength</span>
                </div>

                <ul class="adm-pwd-rules" id="pwdRules">
                    <li data-rule="len"><i class="far fa-circle"></i> At least 8 characters</li>
                    <li data-rule="case"><i class="far fa-circle"></i> Upper &amp; lowercase letters</li>
                    <li data-rule="num"><i class="far fa-circle"></i> At least one number</li>
                    <li data-rule="sym"><i class="far fa-circle"></i> Special character (recommended)</li>
                </ul>
            </div>

            <div class="adm-pwd-field">
                <label for="new_password_confirmation">Confirm New Password <span class="text-danger">*</span></label>
                <div class="adm-pwd-input-wrap">
                    <i class="fas fa-check-double adm-pwd-lead-icon" aria-hidden="true"></i>
                    <input type="password"
                           id="new_password_confirmation"
                           name="new_password_confirmation"
                           class="form-control"
                           placeholder="Re-enter your new password"
                           autocomplete="new-password"
                           minlength="8"
                           required>
                    <button type="button" class="adm-pwd-eye" data-toggle-pwd="new_password_confirmation" aria-label="Show or hide password confirmation">
                        <i class="far fa-eye"></i>
                    </button>
                </div>
                <div class="adm-pwd-match" id="pwdMatchMsg" aria-live="polite"></div>
            </div>

            <div class="adm-pwd-actions">
                <a href="{{ $backUrl }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary adm-pwd-submit">
                    <i class="fas fa-save mr-1"></i> Update Password
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('script')
<script>
(function () {
    // Show / Hide password toggles
    document.querySelectorAll('[data-toggle-pwd]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var id = btn.getAttribute('data-toggle-pwd');
            var input = document.getElementById(id);
            if (!input) return;
            var icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                if (icon) { icon.className = 'far fa-eye-slash'; }
            } else {
                input.type = 'password';
                if (icon) { icon.className = 'far fa-eye'; }
            }
        });
    });

    var newPwd = document.getElementById('new_password');
    var confirmPwd = document.getElementById('new_password_confirmation');
    var strengthBox = document.getElementById('pwdStrengthBox');
    var strengthText = document.getElementById('pwdStrengthText');
    var matchMsg = document.getElementById('pwdMatchMsg');

    function setRule(key, passed) {
        var li = document.querySelector('#pwdRules li[data-rule="' + key + '"]');
        if (!li) return;
        li.classList.toggle('passed', passed);
        var ic = li.querySelector('i');
        if (ic) {
            ic.className = passed ? 'fas fa-check-circle' : 'far fa-circle';
        }
    }

    function evaluateStrength() {
        if (!newPwd) return;
        var val = newPwd.value || '';
        var hasLen = val.length >= 8;
        var hasCase = /[a-z]/.test(val) && /[A-Z]/.test(val);
        var hasNum = /\d/.test(val);
        var hasSym = /[^A-Za-z0-9]/.test(val);

        setRule('len', hasLen);
        setRule('case', hasCase);
        setRule('num', hasNum);
        setRule('sym', hasSym);

        var score = (hasLen ? 1 : 0) + (hasCase ? 1 : 0) + (hasNum ? 1 : 0) + (hasSym ? 1 : 0);
        if (!val.length) score = 0;

        if (strengthBox) {
            strengthBox.setAttribute('data-score', String(score));
        }
        if (strengthText) {
            var labels = ['Password strength', 'Weak', 'Fair', 'Good', 'Strong'];
            strengthText.textContent = labels[score] || 'Password strength';
        }
        evaluateMatch();
    }

    function evaluateMatch() {
        if (!confirmPwd || !newPwd || !matchMsg) return;
        var a = newPwd.value || '';
        var b = confirmPwd.value || '';
        if (!b.length) {
            matchMsg.textContent = '';
            matchMsg.className = 'adm-pwd-match';
            return;
        }
        if (a === b) {
            matchMsg.textContent = 'Passwords match';
            matchMsg.className = 'adm-pwd-match is-ok';
        } else {
            matchMsg.textContent = 'Passwords do not match';
            matchMsg.className = 'adm-pwd-match is-bad';
        }
    }

    if (newPwd) newPwd.addEventListener('input', evaluateStrength);
    if (confirmPwd) confirmPwd.addEventListener('input', evaluateMatch);
})();
</script>
@endsection
