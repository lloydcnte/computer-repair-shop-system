<div id="row-menu" style="display: none; position: fixed; z-index: 200; min-width: 160px; padding: 6px; background: #fff; border: 1px solid #d4d4d4; border-radius: 8px;"></div>

<script>
    (function () {
        var menu = document.getElementById('row-menu');
        function hide() { menu.style.display = 'none'; menu.innerHTML = ''; }

        document.addEventListener('click', hide);
        document.addEventListener('scroll', hide, true);
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') hide(); });

        document.querySelectorAll('tbody tr').forEach(function (tr) {
            var box = tr.querySelector('.row-actions');
            if (!box) return;
            tr.style.cursor = 'context-menu';

            tr.addEventListener('contextmenu', function (e) {
                e.preventDefault();
                menu.innerHTML = '';

                box.querySelectorAll('a, form').forEach(function (el) {
                    var label = el.textContent.trim();
                    var item = document.createElement('button');
                    item.type = 'button';
                    item.textContent = label;
                    item.style.cssText = 'display:block;width:100%;padding:9px 12px;border:none;background:none;text-align:left;font-size:14px;cursor:pointer;border-radius:5px;color:' + (label === 'Delete' ? '#dc2626' : '#262626');
                    item.onmouseover = function () { item.style.background = '#f5f5f5'; };
                    item.onmouseout = function () { item.style.background = 'none'; };
                    item.addEventListener('click', function (ev) {
                        ev.stopPropagation();
                        hide();
                        if (el.tagName === 'A') { window.location = el.href; }
                        else if (el.requestSubmit) { el.requestSubmit(); } else { el.submit(); }
                    });
                    menu.appendChild(item);
                });

                menu.style.display = 'block';
                menu.style.left = Math.min(e.clientX, window.innerWidth - menu.offsetWidth - 8) + 'px';
                menu.style.top = Math.min(e.clientY, window.innerHeight - menu.offsetHeight - 8) + 'px';
            });
        });
    })();
</script>
