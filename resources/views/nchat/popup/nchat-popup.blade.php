<div class="nchat-popup">
    <div class="nchat-popup-content">
        <div class="nchat-popup-list">
            <div class="nchat-popup-init">
                @include('nchat.popup.nchat-popup-init-frame')
            </div>

            {{-- ========= All frame will append here ===============--}}

        </div>
    </div>

    <div class="position-relative pt-2">
        <button type="button" class="nchat-popup-toggler">
            <i class="bi bi-chat-dots"></i>
            <span class="total-unread-message"></span>
        </button>
    </div>
</div>
