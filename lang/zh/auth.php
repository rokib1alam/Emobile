<?php

// লগইন/রেজিস্টার/পাসওয়ার্ডের লেখা — সোশ্যাল লগইনের মেসেজসহ।
// অ্যাকাউন্ট না থাকলে নতুন অ্যাকাউন্ট বানানো হয় না, এই মেসেজটাই দেখায়।

return [
    'social' => [
        'or_continue_with' => '或继续使用',
        'google' => '使用 Google 继续',
        'facebook' => '使用 Facebook 继续',
        'account_not_found' => '没有找到使用此名称的账户。请先注册或联系商店。',
        'email_not_provided' => '无法从您的账户获取电子邮箱地址，因此无法登录。请使用邮箱和密码登录。',
        'login_failed' => '登录失败。请重试。',
    ],
    'login' => [
        'title' => '登录',
        'welcome' => '欢迎！',
        'to_our' => '来到',
        'email' => '邮箱',
        'password' => '密码',
        'remember_me' => '记住我',
        'forgot_password' => '忘记密码？',
        'login_button' => '登录',
        'no_account' => '还没有账户？',
        'register_here' => '在此注册！',
    ],
    'register' => [
        'title' => '注册',
        'join_us' => '加入我们！',
        'create_account' => '创建您的账户',
        'full_name' => '全名',
        'email' => '邮箱',
        'password' => '密码',
        'confirm_password' => '确认密码',
        'register_button' => '注册',
        'have_account' => '已有账户？',
        'login_here' => '在此登录！',
        'password_rules' => '密码至少需要 8 个字符，包括一个大写字母、一个数字和一个特殊字符。',
        'passwords_mismatch' => '两次输入的密码不一致。',
    ],
    'forgot' => [
        'reset_link_info' => '我们会向您的邮箱发送重置链接。',
        'no_worries' => '别担心！',
        'title' => '忘记密码？',
        'email' => '请输入您的邮箱',
        'send_link' => '发送重置链接',
        'back_login' => '返回登录',
        'remember_password' => '还记得密码吗？',
    ],
    'reset' => [
        'create_new' => '请创建新密码以重新访问您的账户。',
        'title' => '重置密码',
        'email' => '请输入您的邮箱',
        'new_password' => '新密码',
        'confirm_password' => '确认密码',
        'reset_button' => '重置密码',
        'back_login' => '返回登录',
        'remember_password' => '还记得密码吗？',
    ],
];
