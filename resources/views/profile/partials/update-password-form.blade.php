<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            به روز رسانی رمز عبور
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            برای حفظ امنیت، مطمئن شوید که از یک رمز عبور طولانی و تصادفی برای حساب کاربری خود استفاده می‌کنید.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <div class="form-group">
            <x-input-label for="update_password_current_password" value="رمز فعلی" />
            <x-text-input id="update_password_current_password" name="current_password" type="password" class="mt-1 block w-full form-control" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2 text-danger" />
        </div>

        <div class="form-group">
            <x-input-label for="update_password_password" value="رمز جدید" />
            <x-text-input id="update_password_password" name="password" type="password" class="mt-1 block w-full form-control" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2 text-danger" />
        </div>

        <div class="form-group">
            <x-input-label for="update_password_password_confirmation" value="تکرار رمز جدید" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full form-control" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2 text-danger" />
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="btn btn-primary">ذخیره</button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600 dark:text-gray-400"
                >ذخیره</p>
            @endif
        </div>
    </form>
</section>
