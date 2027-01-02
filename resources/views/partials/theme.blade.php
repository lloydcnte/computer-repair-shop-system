<style>
    html { background: #fff; }
    html.dark { filter: invert(1) hue-rotate(180deg); }
    html.dark img, html.dark video { filter: invert(1) hue-rotate(180deg); }
    .theme-toggle {
        position: fixed !important; right: 16px !important; left: auto !important; bottom: 16px !important; width: auto !important; margin: 0 !important; z-index: 100;
        padding: 8px 14px; border: 1px solid #d4d4d4; border-radius: 999px;
        background: #fff; color: #262626; font-size: 13px; font-weight: 600;
        font-family: Arial, sans-serif; cursor: pointer;
    }
</style>
<script>
    (function () {
        try { if (localStorage.getItem('theme') === 'dark') document.documentElement.classList.add('dark'); } catch (e) {}
    })();
    document.addEventListener('DOMContentLoaded', function () {
        var b = document.createElement('button');
        b.type = 'button';
        b.className = 'theme-toggle';
        function label() { b.textContent = document.documentElement.classList.contains('dark') ? 'Light mode' : 'Dark mode'; }
        b.addEventListener('click', function () {
            var d = document.documentElement.classList.toggle('dark');
            try { localStorage.setItem('theme', d ? 'dark' : 'light'); } catch (e) {}
            label();
        });
        label();
        document.body.appendChild(b);
    });

    // First and last names: the first letter of each word is a capital letter as you type
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('input[name="first_name"], input[name="last_name"]').forEach(function (input) {
            function fix() {
                var start = input.selectionStart, end = input.selectionEnd;
                var fixed = input.value.replace(/(^|[\s-])([a-zñ])/g, function (m, a, b) { return a + b.toUpperCase(); });
                if (fixed !== input.value) {
                    input.value = fixed;
                    try { input.setSelectionRange(start, end); } catch (e) {}
                }
            }
            input.addEventListener('input', fix);
            fix();
        });
    });
</script>
