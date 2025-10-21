<div class="tab-pane fade" id="google_tag_tab" role="tabpanel">
    <form action="{{ route('admin.update-google-tagmaneger') }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="">{{ __('Status') }}</label>
            <select name="google_tagmanager_status"  class="form-control">
                <option {{ $setting->google_tagmanager_status == 'active' ? 'selected' : '' }} value="active">
                    {{ __('Enable') }}</option>
                <option {{ $setting->google_tagmanager_status == 'inactive' ? 'selected' : '' }} value="inactive">
                    {{ __('Disable') }}</option>
            </select>
        </div>

        <div class="form-group">
            <label for="">{{ __('Tag manager id') }}</label>
            @if (env('APP_MODE') == 'DEMO')
                <input type="text" class="form-control" name="google_tagmanager_id" value="ANA-34343434-TEST-ID">
            @else
                <input type="text" class="form-control" name="google_tagmanager_id"
                    value="{{ $setting->google_tagmanager_id }}">
            @endif
        </div>

        <button class="btn btn-primary">{{ __('Update') }}</button>
    </form>
</div>
