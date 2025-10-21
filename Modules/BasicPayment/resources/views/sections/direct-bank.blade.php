<div class="tab-pane fade" id="direct_bank_tab" role="tabpanel">
    <form action="{{ route('admin.update-bank-payment') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="">{{ __('Status') }}</label>
            <select name="bank_status" id="bank_status" class="form-control">
                <option {{ $basic_payment->bank_status == 'active' ? 'selected' : '' }} value="active">
                    {{ __('Enable') }}</option>
                <option {{ $basic_payment->bank_status == 'inactive' ? 'selected' : '' }} value="inactive">
                    {{ __('Disable') }}</option>
            </select>
        </div>

        <div class="form-group">
            <label for="">{{ __('Account Information') }}</label>
            <textarea name="bank_information" id="" cols="30" rows="10" class="text-area-5 form-control">{{ $basic_payment->bank_information }}</textarea>
        </div>

        <div class="form-group">
            <label>{{ __('New Image') }}<span
                    class="text-danger">*</span></label>
            <div id="image-preview-bank" class="image-preview">
                <label for="image-upload-bank"
                    id="image-label-bank">{{ __('Image') }}</label>
                <input type="file" name="bank_image" id="image-upload-bank">
            </div>

        </div>

        <button class="btn btn-primary">{{ __('Update') }}</button>
    </form>
</div>
