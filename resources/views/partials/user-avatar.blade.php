<span style="display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; width: 34px; height: 34px; border-radius: 50%; overflow: hidden; vertical-align: middle; background: #262626; color: #fff; font-size: 14px; font-weight: 700;">
    @if ($u->avatarUrl())
        <img src="{{ $u->avatarUrl() }}" alt="" style="width: 100%; height: 100%; object-fit: cover; display: block;">
    @else
        {{ strtoupper(mb_substr($u->name, 0, 1)) }}
    @endif
</span>
