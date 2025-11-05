<!-- <div class="tab-pane fade show active" id="list-home" role="tabpanel" aria-labelledby="list-home-list">
<div class="card border">
    <div class="card-body">
        <form action="{{route('admin.generale-setting-update')}}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Site Name</label>
                <input type="text" class="form-control" name="site_name" value="{{@$generalSettings->site_name}}">
            </div>
            <div class="form-group">
                <label>Layout</label>
                <select name="layout" id="" class="form-control">
                    <option {{@$generalSettings->layout == 'LTR' ? 'selected' : ''}} value="LTR">LTR</option>
                    <option {{@$generalSettings->layout == 'RTL' ? 'selected' : ''}} value="RTL">RTL</option>
                </select>
            </div>
            <div class="form-group">
                <label>Contact Email</label>
                <input type="text" class="form-control" name="contact_email" value="{{@$generalSettings->contact_email}}">
            </div>
            <div class="form-group">
                <label>Contact Phone</label>
                <input type="text" class="form-control" name="contact_phone" value="{{@$generalSettings->contact_phone}}">
            </div>
            <div class="form-group">
                <label>Contact Address</label>
                <input type="text" class="form-control" name="contact_address" value="{{@$generalSettings->contact_address}}">
            </div>
            <div class="form-group">
                <label>Google Map Url</label>
                <input type="text" class="form-control" name="map" value="{{@$generalSettings->map}}">
            </div>
            <hr>
            <div class="form-group">
                <label>Default Currecy Name</label>
                <select name="currency_name" id="" class="form-control select2">
                    <option value="">Select</option>
                    @foreach (config('settings.currecy_list') as $currency)
                        <option {{@$generalSettings->currency_name == $currency ? 'selected' : ''}} value="{{$currency}}">{{$currency}}</option>
                    @endforeach

                </select>
            </div>
            <div class="form-group">
                <label>Currency Icon</label>
                <input type="text" class="form-control" name="currency_icon" value="{{@$generalSettings->currency_icon}}">
            </div>
            <div class="form-group">
                <label>Timezone</label>
                <select name="time_zone" id="" class="form-control select2">
                    <option value="">Select</option>
                    @foreach (config('settings.time_zone') as $key => $timeZone)
                        <option {{@$generalSettings->time_zone == $key ? 'selected' : ''}} value="{{$key}}">{{$key}}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
</div>
</div> -->

<div class="tab-pane fade show active" id="list-home" role="tabpanel" aria-labelledby="list-home-list">
<style>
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
        content: "⚙️";
        font-size: 20px;
    }

    .section-divider {
        height: 1px;
        background: linear-gradient(to right, transparent, #e5e7eb, transparent);
        margin: 32px 0;
    }

    @media (max-width: 768px) {
        .form-row {
            grid-template-columns: 1fr;
        }

        .form-body {
            padding: 20px;
        }
    }

    @media (max-width: 576px) {
        .form-body {
            padding: 16px;
        }

        .submit-btn {
            padding: 12px 30px;
            font-size: 14px;
        }
    }
</style>

<div class="form-card">
    <div class="form-body">
        <div class="info-section">
            <div class="info-section-title">General Settings</div>
            <form action="{{ route('admin.generale-setting-update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label-custom" for="site_name">Site Name</label>
                        <input type="text" id="site_name" name="site_name" class="form-control-custom" value="{{ old('site_name', @$generalSettings->site_name) }}" placeholder="Enter site name">
                        @error('site_name')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label-custom" for="layout">Layout</label>
                        <select id="layout" name="layout" class="form-control-custom">
                            <option value="LTR" {{ old('layout', @$generalSettings->layout) == 'LTR' ? 'selected' : '' }}>LTR</option>
                            <option value="RTL" {{ old('layout', @$generalSettings->layout) == 'RTL' ? 'selected' : '' }}>RTL</option>
                        </select>
                        @error('layout')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label-custom" for="contact_email">Contact Email</label>
                        <input type="email" id="contact_email" name="contact_email" class="form-control-custom" value="{{ old('contact_email', @$generalSettings->contact_email) }}" placeholder="Enter contact email">
                        @error('contact_email')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label-custom" for="contact_phone">Contact Phone</label>
                        <input type="text" id="contact_phone" name="contact_phone" class="form-control-custom" value="{{ old('contact_phone', @$generalSettings->contact_phone) }}" placeholder="Enter contact phone">
                        @error('contact_phone')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group full-width">
                        <label class="form-label-custom" for="contact_address">Contact Address</label>
                        <input type="text" id="contact_address" name="contact_address" class="form-control-custom" value="{{ old('contact_address', @$generalSettings->contact_address) }}" placeholder="Enter contact address">
                        @error('contact_address')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group full-width">
                        <label class="form-label-custom" for="map">Google Map URL</label>
                        <input type="url" id="map" name="map" class="form-control-custom" value="{{ old('map', @$generalSettings->map) }}" placeholder="Enter Google Map URL">
                        @error('map')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="section-divider"></div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label-custom" for="currency_name">Default Currency Name</label>
                        <select id="currency_name" name="currency_name" class="form-control-custom select2">
                            <option value="">Select</option>
                            @foreach (config('settings.currecy_list') as $currency)
                        <option {{@$generalSettings->currency_name == $currency ? 'selected' : ''}} value="{{$currency}}">{{$currency}}</option>
                    @endforeach

                           
                        </select>
                        @error('currency_name')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label-custom" for="currency_icon">Currency Icon</label>
                        <input type="text" id="currency_icon" name="currency_icon" class="form-control-custom" value="{{ old('currency_icon', @$generalSettings->currency_icon) }}" placeholder="Enter currency icon">
                        @error('currency_icon')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label-custom" for="time_zone">Timezone</label>
                        <select id="time_zone" name="time_zone" class="form-control-custom select2">
                            <option value="">Select</option>
                            @foreach (config('settings.time_zone') as $key => $timeZone)
                                <option value="{{ $key }}" {{ old('time_zone', @$generalSettings->time_zone) == $key ? 'selected' : '' }}>{{ $key }}</option>
                            @endforeach
                        </select>
                        @error('time_zone')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <button type="submit" class="submit-btn">Update General Settings</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
