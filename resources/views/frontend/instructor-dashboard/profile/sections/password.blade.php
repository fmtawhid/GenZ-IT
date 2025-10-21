<div class="tab-pane fade show {{ session('profile_tab') == 'password' ? 'active' : '' }}" id="itemTwo-tab-pane" role="tabpanel"
    aria-labelledby="itemTwo-tab" tabindex="0">
    <div class="instructor__profile-form-wrap">
        <form action="{{ route('instructor.setting.password.update') }}" method="POST" class="instructor__profile-form">
          @csrf
          @method('PUT')
          <div class="form-grp">
            <label for="currentpassword">{{ __('Current Password') }} <code>*</code></label>
            <div style="position: relative; width: 100%;">
                <input id="currentpassword" type="password" name="current_password" placeholder="{{ __('Current Password') }}" style="padding-right: 40px; width: 100%;">
                <button type="button" id="toggleCurrentPassword" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer;">
                    <i class="fa-regular fa-eye"></i>
                </button>
            </div>
        </div>
        
        <div class="form-grp">
            <label for="newpassword">{{ __('New Password') }} <code>*</code></label>
            <div style="position: relative; width: 100%;">
                <input id="newpassword" type="password" name="password" placeholder="{{ __('New Password') }}" style="padding-right: 40px; width: 100%;">
                <button type="button" id="toggleNewPassword" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer;">
                    <i class="fa-regular fa-eye"></i>
                </button>
            </div>
        </div>
        
        <div class="form-grp">
            <label for="repassword">{{ __('Re-Type New Password') }} <code>*</code></label>
            <div style="position: relative; width: 100%;">
                <input id="repassword" type="password" name="password_confirmation" placeholder="{{ __('Re-Type New Password') }}" style="padding-right: 40px; width: 100%;">
                <button type="button" id="toggleRePassword" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer;">
                    <i class="fa-regular fa-eye"></i>
                </button>
            </div>
        </div>
            <div class="submit-btn mt-25">
                <button type="submit" class="btn">{{ __('Update Password') }}</button>
            </div>
        </form>
    </div>
</div>


<script>
    // Toggle Current Password visibility
    const toggleCurrentPassword = document.querySelector("#toggleCurrentPassword");
    const currentPassword = document.querySelector("#currentpassword");

    toggleCurrentPassword.addEventListener("click", function() {
        const type = currentPassword.getAttribute("type") === "password" ? "text" : "password";
        currentPassword.setAttribute("type", type);
        this.innerHTML = type === "password" ? '<i class="fa-regular fa-eye"></i>' : '<i class="fa-regular fa-eye-slash"></i>';
    });

    // Toggle New Password visibility
    const toggleNewPassword = document.querySelector("#toggleNewPassword");
    const newPassword = document.querySelector("#newpassword");

    toggleNewPassword.addEventListener("click", function() {
        const type = newPassword.getAttribute("type") === "password" ? "text" : "password";
        newPassword.setAttribute("type", type);
        this.innerHTML = type === "password" ? '<i class="fa-regular fa-eye"></i>' : '<i class="fa-regular fa-eye-slash"></i>';
    });

    // Toggle Re-Type New Password visibility
    const toggleRePassword = document.querySelector("#toggleRePassword");
    const rePassword = document.querySelector("#repassword");

    toggleRePassword.addEventListener("click", function() {
        const type = rePassword.getAttribute("type") === "password" ? "text" : "password";
        rePassword.setAttribute("type", type);
        this.innerHTML = type === "password" ? '<i class="fa-regular fa-eye"></i>' : '<i class="fa-regular fa-eye-slash"></i>';
    });
</script>