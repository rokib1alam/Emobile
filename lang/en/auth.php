<?php

// লগইন/রেজিস্টার/পাসওয়ার্ডের লেখা — সোশ্যাল লগইনের মেসেজসহ।
// অ্যাকাউন্ট না থাকলে নতুন অ্যাকাউন্ট বানানো হয় না, এই মেসেজটাই দেখায়।

return [
    'social' => [
        'or_continue_with' => 'Or continue with',
        'google' => 'Continue with Google',
        'facebook' => 'Continue with Facebook',
        'account_not_found' => 'No account was found with this name. Please register first or contact the shop.',
        'email_not_provided' => 'We could not get an email address from your account, so login is not possible. Please login with email and password.',
        'login_failed' => 'Login failed. Please try again.',
    ],
    'login' => [
        'title' => 'Login',
        'welcome' => 'Welcome!',
        'to_our' => 'To Our',
        'email' => 'Email',
        'password' => 'Password',
        'remember_me' => 'Remember me',
        'forgot_password' => 'Forgot password?',
        'login_button' => 'Login',
        'no_account' => 'Don\'t have an account?',
        'register_here' => 'Register here!',
    ],
    'register' => [
        'title' => 'Register',
        'join_us' => 'Join Us!',
        'create_account' => 'Create Your Account',
        'full_name' => 'Full Name',
        'email' => 'Email',
        'password' => 'Password',
        'confirm_password' => 'Confirm Password',
        'register_button' => 'Register',
        'have_account' => 'Already have an account?',
        'login_here' => 'Login here!',
        'password_rules' => 'Password must be at least 8 characters long, include a capital letter, a number, and a special character.',
        'passwords_mismatch' => 'Passwords do not match.',
    ],
    'forgot' => [
        'reset_link_info' => 'We\'ll send a reset link to your email.',
        'no_worries' => 'No Worries!',
        'title' => 'Forgot Password?',
        'email' => 'Enter your email',
        'send_link' => 'Send Reset Link',
        'back_login' => 'Go back to Login',
        'remember_password' => 'Remember your password?',
    ],
    'reset' => [
        'create_new' => 'Please create a new password to regain access to your account.',
        'title' => 'Reset Password',
        'email' => 'Enter your email',
        'new_password' => 'New Password',
        'confirm_password' => 'Confirm Password',
        'reset_button' => 'Reset Password',
        'back_login' => 'Go back to Login',
        'remember_password' => 'Remember your password?',
    ],
];
