@props(['count' => 0])

@php
    $inquiryCount = max(0, (int) $count);
    $formattedInquiryCount = number_format($inquiryCount, 0, ',', '.');
@endphp

<span class="qs-item-interest" aria-label="Ditanyakan {{ $formattedInquiryCount }} kali melalui WhatsApp">
    <i class="fab fa-whatsapp" aria-hidden="true"></i>
    {{ $formattedInquiryCount }}x ditanyakan
</span>
