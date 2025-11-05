
@extends('admin.layouts.master')

@section('content')
<style>
    .content {
        background: linear-gradient(135deg, #f0f9ff 0%, #dbeafe 100%);
        min-height: 100vh;
        padding: 20px 0;
    }

    .page-header {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 20px rgba(0, 0, 0, 0.08);
        padding: 24px 32px;
        margin-bottom: 24px;
        border-left: 4px solid #2563eb;
    }

    .page-title {
        color: #1e293b;
        font-size: 28px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .page-title::before {
        content: "⚙️";
        font-size: 32px;
    }

    .form-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 4px 25px rgba(0, 0, 0, 0.1);
        border: none;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .form-card:hover {
        box-shadow: 0 8px 35px rgba(0, 0, 0, 0.15);
        transform: translateY(-2px);
    }

    .form-body {
        padding: 32px;
        background: white;
    }

    .list-group {
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
    }

    .list-group-item {
        background: #f9fafb;
        color: #374151;
        font-weight: 500;
        font-size: 14px;
        padding: 16px 24px;
        border: none;
        border-bottom: 1px solid #e5e7eb;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .list-group-item:hover {
        background: #eff6ff;
        color: #2563eb;
    }

    .list-group-item.active {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: white;
        font-weight: 600;
    }

    .list-group-item.active:hover {
        background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
    }

    .list-group-item::before {
        content: "⚙️";
        font-size: 16px;
    }

    .tab-content {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
        padding: 24px;
    }

    .form-group {
        margin-bottom: 24px;
    }

    .form-label-custom {
        font-weight: 600;
        color: #374151;
        margin-bottom: 8px;
        font-size: 14px;
        display: block;
        position: relative;
    }

    .form-label-custom::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: -4px;
        width: 0;
        height: 2px;
        background: #2563eb;
        transition: width 0.3s ease;
    }

    .form-control-custom {
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 14px;
        transition: all 0.3s ease;
        background: #f9fafb;
        width: 100%;
    }

    .form-control-custom:focus {
        outline: none;
        border-color: #2563eb;
        background: white;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        transform: translateY(-1px);
    }

    .form-control-custom:focus + .form-label-custom::after,
    .form-group:focus-within .form-label-custom::after {
        width: 30px;
    }

    select.form-control-custom {
        appearance: none;
        background-image: url("data:image/svg+xml;utf8,<svg fill='black' height='24' viewBox='0 0 24 24' width='24' xmlns='http://www.w3.org/2000/svg'><path d='M7 10l5 5 5-5z'/><path d='M0 0h24v24H0z' fill='none'/></svg>");
        background-repeat: no-repeat;
        background-position: right 12px center;
    }

    .error-message {
        color: #dc2626;
        font-size: 12px;
        margin-top: 4px;
        display: block;
        font-weight: 500;
    }

    .submit-btn {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        border: none;
        color: white;
        padding: 16px 40px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(5, 150, 105, 0.3);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .submit-btn:hover {
        background: linear-gradient(135deg, #047857 0%, #065f46 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 25px rgba(5, 150, 105, 0.4);
    }

    .submit-btn::before {
        content: "💾";
        font-size: 18px;
    }

    .form-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 24px;
        margin-bottom: 24px;
    }

    .full-width {
        grid-column: 1 / -1;
    }

    .info-section {
        background: #eff6ff;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
        border-left: 4px solid #2563eb;
    }

    .info-section-title {
        color: #1d4ed8;
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .info-section-title::before {
        content: "ℹ️";
        font-size: 20px;
    }

    @media (max-width: 768px) {
        .form-row {
            grid-template-columns: 1fr;
        }

        .form-body {
            padding: 20px;
        }

        .page-header {
            padding: 20px;
        }

        .list-group {
            margin-bottom: 20px;
        }

        .tab-content {
            padding: 20px;
        }
    }

    @media (max-width: 576px) {
        .form-body {
            padding: 16px;
        }

        .page-title {
            font-size: 24px;
        }

        .submit-btn {
            padding: 12px 30px;
            font-size: 14px;
        }

        .list-group-item {
            font-size: 13px;
            padding: 12px 20px;
        }
    }
</style>

<!-- Main Content -->
<div class="content">
    <div class="container-xxl">
        <div class="page-header">
            <h4 class="page-title">Settings</h4>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="card form-card">
                    <div class="form-body">
                        <div class="row">
                            <div class="col-lg-3 col-md-4">
                                <div class="list-group" id="list-tab" role="tablist">
                                    <a class="list-group-item list-group-item-action active" id="list-home-list" data-toggle="list" href="#list-home" role="tab">General Setting</a>
                                    <a class="list-group-item list-group-item-action" id="list-profile-list" data-toggle="list" href="#list-profile" role="tab">Email Configuration</a>
                                    <a class="list-group-item list-group-item-action" id="list-messages-list" data-toggle="list" href="#list-messages" role="tab">Logo and Favicon</a>
                                    <a class="list-group-item list-group-item-action" id="list-pusher-list" data-toggle="list" href="#pusher-setting" role="tab">Pusher Setting</a>
                                </div>
                            </div>
                            <div class="col-lg-9 col-md-8">
                                <div class="tab-content" id="nav-tabContent">
                                    @include('admin.setting.general-setting')

                                    <!-- Email Configuration Tab -->
                                    <div class="tab-pane fade" id="list-profile" role="tabpanel" aria-labelledby="list-profile-list">
                                        <div class="info-section">
                                            <div class="info-section-title">Email Configuration</div>
                                            <form action="{{ route('admin.email-setting-update') }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="form-row">
                                                    <div class="form-group">
                                                        <label class="form-label-custom" for="email">Email</label>
                                                        <input type="text" id="email" name="email" class="form-control-custom" value="{{ old('email', $emailSettings->email) }}" placeholder="Enter email address">
                                                        @error('email')
                                                            <span class="error-message">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="form-label-custom" for="host">Mail Host</label>
                                                        <input type="text" id="host" name="host" class="form-control-custom" value="{{ old('host', $emailSettings->host) }}" placeholder="Enter mail host">
                                                        @error('host')
                                                            <span class="error-message">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group">
                                                        <label class="form-label-custom" for="username">SMTP Username</label>
                                                        <input type="text" id="username" name="username" class="form-control-custom" value="{{ old('username', $emailSettings->username) }}" placeholder="Enter SMTP username">
                                                        @error('username')
                                                            <span class="error-message">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="form-label-custom" for="password">SMTP Password</label>
                                                        <input type="text" id="password" name="password" class="form-control-custom" value="{{ old('password', $emailSettings->password) }}" placeholder="Enter SMTP password">
                                                        @error('password')
                                                            <span class="error-message">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group">
                                                        <label class="form-label-custom" for="port">Mail Port</label>
                                                        <input type="text" id="port" name="port" class="form-control-custom" value="{{ old('port', $emailSettings->port) }}" placeholder="Enter mail port">
                                                        @error('port')
                                                            <span class="error-message">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="form-label-custom" for="encryption">Mail Encryption</label>
                                                        <select id="encryption" name="encryption" class="form-control-custom">
                                                            <option value="tls" {{ old('encryption', $emailSettings->encryption) == 'tls' ? 'selected' : '' }}>TLS</option>
                                                            <option value="ssl" {{ old('encryption', $emailSettings->encryption) == 'ssl' ? 'selected' : '' }}>SSL</option>
                                                        </select>
                                                        @error('encryption')
                                                            <span class="error-message">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group">
                                                        <button type="submit" class="submit-btn">Update Email Settings</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>

                                    @include('admin.setting.logo-setting')
                                    @include('admin.setting.pusher-setting')
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
