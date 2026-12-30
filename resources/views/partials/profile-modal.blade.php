@php $me = Auth::user(); @endphp

<style>
    .pm-overlay { display: none; position: fixed; inset: 0; z-index: 300; background: rgba(23, 23, 23, 0.55); align-items: center; justify-content: center; padding: 20px; }
    .pm-overlay.open { display: flex; }
    .pm-box { width: 100%; max-width: 460px; max-height: calc(100vh - 40px); overflow-y: auto; background: #fff; border: 1px solid #e5e5e5; border-radius: 14px; padding: 28px; box-sizing: border-box; }
    .pm-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
    .pm-head h2 { margin: 0; font-size: 20px; color: #171717; }
    .pm-close { border: none; background: none; font-size: 24px; line-height: 1; color: #737373; cursor: pointer; padding: 4px 8px; }
    .pm-photo { display: flex; flex-direction: column; align-items: center; gap: 12px; margin-bottom: 22px; }
    .pm-pic { width: 96px; height: 96px; border-radius: 50%; background: #262626; color: #fff; font-size: 38px; font-weight: 700; display: flex; align-items: center; justify-content: center; overflow: hidden; border: 1px solid #e5e5e5; }
    .pm-pic img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .pm-photo-btn { display: inline-flex; align-items: center; gap: 8px; padding: 8px 14px; border: 1px solid #d4d4d4; border-radius: 8px; background: #fff; color: #262626; font-size: 13px; font-weight: 600; cursor: pointer; }
    .pm-photo-btn:hover { background: #f5f5f5; }
    .pm-field { margin-bottom: 16px; }
    .pm-field label { display: block; margin-bottom: 6px; font-size: 13px; font-weight: 600; color: #404040; }
    .pm-input { position: relative; }
    .pm-input svg { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 18px; height: 18px; color: #737373; pointer-events: none; }
    .pm-input input { width: 100%; box-sizing: border-box; height: 46px; padding: 0 12px 0 40px; border: 1px solid #d4d4d4; border-radius: 8px; font-size: 15px; background: #fff; color: #171717; }
    .pm-input input:focus { outline: none; border-color: #262626; }
    .pm-input.invalid input { border-color: #dc2626; }
    .pm-error { margin: 6px 0 0; font-size: 12px; color: #dc2626; }
    .pm-actions { display: flex; gap: 10px; margin-top: 22px; }
    .pm-actions button { flex: 1; height: 46px; border-radius: 8px; font-size: 15px; font-weight: 600; cursor: pointer; }
    .pm-save { border: none; background: #262626; color: #fff; }
    .pm-save:disabled { opacity: .6; cursor: default; }
    .pm-cancel { border: 1px solid #d4d4d4; background: #fff; color: #404040; }
    .pm-toast { position: fixed; top: 20px; left: 50%; transform: translateX(-50%); z-index: 400; display: none; padding: 12px 20px; background: #262626; color: #fff; border-radius: 10px; font-size: 14px; }
    @media (max-width: 600px) {
        .pm-overlay { align-items: flex-end; padding: 0; }
        .pm-box { max-width: none; border-radius: 16px 16px 0 0; padding: 22px 18px; }
    }
</style>

<div class="pm-overlay" id="pm-overlay">
    <div class="pm-box" role="dialog" aria-modal="true" aria-labelledby="pm-title">
        <div class="pm-head">
            <h2 id="pm-title">My Profile</h2>
            <button type="button" class="pm-close" id="pm-close" aria-label="Close">&times;</button>
        </div>

        <form id="pm-form" novalidate>
            @csrf

            <div class="pm-photo">
                <div class="pm-pic" id="pm-pic">
                    @if ($me->avatarUrl())
                        <img src="{{ $me->avatarUrl() }}" alt="Profile picture">
                    @else
                        {{ strtoupper(mb_substr($me->name, 0, 1)) }}
                    @endif
                </div>
                <label class="pm-photo-btn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                    Change photo
                    <input type="file" name="avatar" id="pm-avatar" accept="image/png,image/jpeg,image/webp" style="display: none;">
                </label>
                <p class="pm-error" data-error="avatar" style="margin: 0;"></p>
            </div>

            <div class="pm-field">
                <label for="pm-name">Full Name</label>
                <div class="pm-input">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    <input type="text" id="pm-name" name="name" maxlength="255" value="{{ $me->name }}" required>
                </div>
                <p class="pm-error" data-error="name"></p>
            </div>

            <div class="pm-field">
                <label for="pm-username">Username</label>
                <div class="pm-input">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M16 8v5a3 3 0 0 0 6 0v-1a10 10 0 1 0-3.92 7.94"/></svg>
                    <input type="text" id="pm-username" name="username" maxlength="30" value="{{ $me->username }}" autocomplete="username" required>
                </div>
                <p class="pm-error" data-error="username"></p>
            </div>

            <div class="pm-field">
                <label for="pm-phone">Contact Number</label>
                <div class="pm-input">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    <input type="text" id="pm-phone" name="phone" inputmode="numeric" maxlength="11" value="{{ $me->phone }}" oninput="this.value=this.value.replace(/[^0-9]/g,'')" required>
                </div>
                <p class="pm-error" data-error="phone"></p>
            </div>

            <div class="pm-actions">
                <button type="button" class="pm-cancel" id="pm-cancel">Cancel</button>
                <button type="submit" class="pm-save" id="pm-save">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<div class="pm-toast" id="pm-toast"></div>

<script>
    (function () {
        var overlay = document.getElementById('pm-overlay');
        var form = document.getElementById('pm-form');
        var pic = document.getElementById('pm-pic');
        var fileInput = document.getElementById('pm-avatar');
        var saveBtn = document.getElementById('pm-save');
        var toast = document.getElementById('pm-toast');
        var url = @json(route('repairman.profile.update'));

        // What is currently saved (used by Cancel)
        var saved = {
            name: @json($me->name),
            username: @json($me->username),
            phone: @json($me->phone ?? ''),
            picHtml: pic.innerHTML
        };

        function clearErrors() {
            form.querySelectorAll('[data-error]').forEach(function (e) { e.textContent = ''; });
            form.querySelectorAll('.pm-input').forEach(function (e) { e.classList.remove('invalid'); });
        }

        function showError(field, message) {
            var el = form.querySelector('[data-error="' + field + '"]');
            if (el) el.textContent = message;
            var input = form.querySelector('[name="' + field + '"]');
            if (input && input.parentNode.classList.contains('pm-input')) input.parentNode.classList.add('invalid');
        }

        function reset() {
            form.name.value = saved.name;
            form.username.value = saved.username;
            form.phone.value = saved.phone;
            fileInput.value = '';
            pic.innerHTML = saved.picHtml;
            clearErrors();
        }

        function open() {
            reset();
            overlay.classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function close() {
            overlay.classList.remove('open');
            document.body.style.overflow = '';
            reset();
        }

        function notify(message) {
            toast.textContent = message;
            toast.style.display = 'block';
            setTimeout(function () { toast.style.display = 'none'; }, 3500);
        }

        document.querySelectorAll('[data-open-profile]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var menu = btn.closest('details');
                if (menu) menu.removeAttribute('open');
                open();
            });
        });

        document.getElementById('pm-close').addEventListener('click', close);
        document.getElementById('pm-cancel').addEventListener('click', close);
        overlay.addEventListener('mousedown', function (e) { if (e.target === overlay) close(); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && overlay.classList.contains('open')) close(); });

        // Preview the chosen picture
        fileInput.addEventListener('change', function () {
            var file = fileInput.files[0];
            var err = form.querySelector('[data-error="avatar"]');
            err.textContent = '';
            if (!file) return;
            if (!/^image\/(png|jpe?g|webp)$/.test(file.type)) { err.textContent = 'Please choose a JPG, PNG or WEBP image.'; fileInput.value = ''; return; }
            if (file.size > 2 * 1024 * 1024) { err.textContent = 'The picture must not be larger than 2 MB.'; fileInput.value = ''; return; }
            var img = document.createElement('img');
            img.alt = 'Profile picture';
            img.src = URL.createObjectURL(file);
            pic.innerHTML = '';
            pic.appendChild(img);
        });

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            clearErrors();

            // Required fields
            var ok = true;
            if (!form.name.value.trim()) { showError('name', 'Full name is required.'); ok = false; }
            if (!form.username.value.trim()) { showError('username', 'Username is required.'); ok = false; }
            if (!/^[0-9]{11}$/.test(form.phone.value)) { showError('phone', 'Contact number must be exactly 11 digits.'); ok = false; }
            if (!ok) return;

            saveBtn.disabled = true;
            saveBtn.textContent = 'Saving...';

            fetch(url, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: new FormData(form)
            }).then(function (res) {
                return res.json().then(function (data) { return { status: res.status, data: data }; });
            }).then(function (r) {
                if (r.status === 422) {
                    Object.keys(r.data.errors || {}).forEach(function (f) { showError(f, r.data.errors[f][0]); });
                    return;
                }
                if (r.status >= 400) { notify('Something went wrong. Please try again.'); return; }

                var u = r.data.user;
                form.username.value = u.username;
                saved = {
                    name: u.name, username: u.username, phone: u.phone,
                    picHtml: u.avatar_url ? '<img src="' + u.avatar_url + '" alt="Profile picture">' : u.initial
                };
                fileInput.value = '';

                // Update the avatar and name in the header menu
                document.querySelectorAll('.user-avatar').forEach(function (a) {
                    a.innerHTML = u.avatar_url ? '<img src="' + u.avatar_url + '" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:50%;display:block;">' : u.initial;
                    a.title = u.name;
                });
                document.querySelectorAll('.user-dropdown-name').forEach(function (n) { n.textContent = u.name; });

                overlay.classList.remove('open');
                document.body.style.overflow = '';
                notify(r.data.message);
            }).catch(function () {
                notify('Could not save. Check your connection and try again.');
            }).finally(function () {
                saveBtn.disabled = false;
                saveBtn.textContent = 'Save Changes';
            });
        });
    })();
</script>
