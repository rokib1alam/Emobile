@extends('layouts.admin')

@section('admin_content')

<div class="pc-container">
    <div class="pc-content">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center justify-content-between">
                    <div class="col-sm-auto">
                        <div class="page-header-title">
                            <h5 class="mb-0">Admin Dashboard</h5>
                        </div>
                    </div>
                    <div class="col-sm-auto">
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="ph-duotone ph-house"></i></a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item" aria-current="page">bKash Payment</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">bKash Payment Setting</h5>
                    </div>
                    <div class="card-body">
                        <form role="form" action="{{ route('bkash.update', $data->id) }}" method="post">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Mode</label>
                                        <div class="input-group">
                                            <select name="sandbox" class="form-control">
                                                <option value="1" {{ $data->sandbox ? 'selected' : '' }}>Sandbox (Test)</option>
                                                <option value="0" {{ !$data->sandbox ? 'selected' : '' }}>Live</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">App Key</label>
                                        <div class="input-group">
                                            <input id="app_key" type="text" name="app_key" value="{{ $data->app_key }}" class="form-control" placeholder="bKash App Key">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">App Secret</label>
                                        <div class="input-group">
                                            <input id="app_secret" type="password" name="app_secret" class="form-control" placeholder="পরিবর্তন না করলে খালি রাখুন">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Username</label>
                                        <div class="input-group">
                                            <input id="username" type="text" name="username" value="{{ $data->username }}" class="form-control" placeholder="bKash Username">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Password</label>
                                        <div class="input-group">
                                            <input id="password" type="password" name="password" class="form-control" placeholder="পরিবর্তন না করলে খালি রাখুন">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="alert alert-info mb-3">
                                        Sandbox-এ টেস্ট করার জন্য bKash-এর টেস্ট credential .env ফাইলে দেওয়া আছে (BKASH_* লেখা দেখুন)।
                                        Live পেমেন্ট চালু করতে হলে ক্লায়েন্টের নিজের bKash PGW credential (App Key, App Secret, Username, Password) এখানে বসাতে হবে, তারপর Mode Live করতে হবে।
                                    </div>
                                </div>

                                <div class="col-md-12 text-end">
                                    <button class="btn btn-primary">Update</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
