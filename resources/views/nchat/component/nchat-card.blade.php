<div class="nchat-card">

    <div class="nchat-aside">
        <div class="nchat-aside-header">
            @include('nchat.component.nchat-filter-user')
        </div>
        <div class="nchat-aside-body">
            @include('nchat.component.nchat-contact-list')
        </div>
        <div class="nchat-inside-footer"></div>
    </div>

    <div class="nchat-body">
        @include('nchat.component.chat-history.chat-history')
    </div>
</div>
