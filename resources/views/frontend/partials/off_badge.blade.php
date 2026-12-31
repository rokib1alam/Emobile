{{-- Discount থাকলেই বড় গোল % Off badge (ছবির ডানদিকের উপরের কোণে) --}}
@if (!empty($badgeProduct) && $badgeProduct->has_valid_discount)
    <span class="off_round_badge">{{ round(((float) $badgeProduct->selling_price - (float) $badgeProduct->discount_price) / (float) $badgeProduct->selling_price * 100) }}%<small>Off</small></span>
@endif
