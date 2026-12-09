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
                            <li class="breadcrumb-item" aria-current="page">Steadfast</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Steadfast Setting</h5>
                    </div>
                    <div class="card-body">
                        <form role="form" action="{{ route('steadfast.update', $data->id) }}" method="post">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Mode</label>
                                        <div class="input-group">
                                            <select name="is_testing" class="form-control">
                                                <option value="1" {{ $data->is_testing ? 'selected' : '' }}>Test Mode</option>
                                                <option value="0" {{ !$data->is_testing ? 'selected' : '' }}>Live Mode</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">API Key</label>
                                        <div class="input-group">
                                            <input id="api_key" type="text" name="api_key" value="{{ $data->api_key }}" class="form-control" placeholder="Steadfast API Key">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Secret Key</label>
                                        <div class="input-group">
                                            <input id="secret_key" type="password" name="secret_key" class="form-control" placeholder="পরিবর্তন না করলে খালি রাখুন">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="alert alert-info mb-3">
                                        Test Mode-এ থাকলে আসল API কল হবে না, ডামি ট্র্যাকিং কোড বসবে।
                                        Live ডেলিভারি চালু করতে হলে ক্লায়েন্টের নিজের Steadfast API Key ও Secret Key এখানে বসাতে হবে, তারপর Mode Live করতে হবে।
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
