<div class="tab-pane fade" id="social_login_tab" role="tabpanel">
    <form action="{{ route('admin.update-social-login') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <div class="form-group">
                <label for="">{{ __('Google Status') }}</label>
                <select name="google_login_status" id="tawk_allow" class="form-control">
                    <option {{ $setting->google_login_status == 'active' ? 'selected' : '' }} value="active">
                        {{ __('Enable') }}</option>
                    <option {{ $setting->google_login_status == 'inactive' ? 'selected' : '' }} value="inactive">
                        {{ __('Disable') }}</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="">{{ __('Google Client Id') }}</label>
            @if (env('APP_MODE') == 'DEMO')
                <input type="text" value="GMAIL-ID-34343-DEMO-CLIENT" class="form-control" name="gmail_client_id">
            @else
                <input type="text" value="{{ $setting->gmail_client_id }}" class="form-control"
                    name="gmail_client_id">
            @endif

        </div>

        <div class="form-group">
            <label for="">{{ __('Google Secret Id') }}</label>
            @if (env('APP_MODE') == 'DEMO')
                <input type="text" value="GMAIL-ID-343943-TEST-SECRET" class="form-control" name="gmail_secret_id">
            @else
                <input type="text" value="{{ $setting->gmail_secret_id }}" class="form-control"
                    name="gmail_secret_id">
            @endif

        </div>

        <div class="alert alert-info" role="alert"><b>{{ __('Callback url ') }} : </b> {{ url('/auth/google/callback') }}</div>

        <button class="btn btn-primary">{{ __('Update') }}</button>

    </form>
</div>
