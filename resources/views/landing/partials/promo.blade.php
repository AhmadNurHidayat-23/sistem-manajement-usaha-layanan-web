{{-- Promo --}}
<section id="promo" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 scroll-mt-24">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8 scroll-reveal">
        <div>
            <span class="text-xs font-semibold uppercase tracking-wider text-[#062072] dark:text-[#93C5FD] block mb-2">{{ __('public.promo.badge') }}</span>
            <h2 class="text-2xl sm:text-3xl font-bold text-[#101828] dark:text-white tracking-tight m-0">
                {{ __('public.promo.title') }}
            </h2>
            <p class="text-sm text-[#667085] dark:text-[#94A3B8] mt-1.5 m-0">
                {{ __('public.promo.subtitle') }}
            </p>
        </div>
        <a href="{{ route('customer.promo') }}"
            class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#062072] dark:text-[#93C5FD] hover:text-[#04184F] dark:hover:text-white no-underline shrink-0">
            <span>{{ __('public.promo.view_all') }}</span>
        </a>
    </div>

    @if (isset($promotions) && $promotions->count())
        @php
            $promosMap = __('public.promotions_map');
        @endphp
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 reveal-group">
            @foreach ($promotions as $promo)
                @php
                    $isPercentage = $promo->discount_type->value === 'percentage';
                    $promoName = (is_array($promosMap) && isset($promosMap[$promo->name]))
                        ? $promosMap[$promo->name]
                        : $promo->name;
                    $branchName = $promo->branch ? ($promo->branch->display_name ?? $promo->branch->name) : null;
                @endphp
                <div class="bg-white dark:bg-[#111C35] rounded-xl border border-[#E4E7EC] dark:border-[#1E2D4A] p-6 flex flex-col justify-between h-full hover:border-[#062072]/30 dark:hover:border-[#3B82F6]/40 transition-colors scroll-reveal-item">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="text-xs font-semibold text-[#062072] dark:text-[#93C5FD] bg-[#DCE8FF]/70 dark:bg-[#062072]/40 px-2.5 py-1 rounded">
                                @if ($isPercentage)
                                    {{ __('public.promo.discount', ['value' => number_format($promo->discount_value, 0)]) }}
                                @else
                                    {{ __('public.promo.save', ['value' => number_format($promo->discount_value, 0, ',', '.')]) }}
                                @endif
                            </span>
                            <span class="text-[11px] text-[#667085] dark:text-[#94A3B8]">
                                {{ __('public.promo.until', ['date' => $promo->end_date->format('d M Y')]) }}
                            </span>
                        </div>

                        <h3 class="text-base font-semibold text-[#101828] dark:text-white m-0 mb-1.5 leading-snug">
                            {{ $promoName }}
                        </h3>
                        <p class="text-xs text-[#667085] dark:text-[#94A3B8] line-clamp-2 leading-relaxed m-0 mb-4">
                            {{ $branchName ? __('public.promo.branch_only', ['branch' => $branchName]) : __('public.promo.all_branches') }}
                        </p>
                    </div>

                    <div class="pt-4 border-t border-[#E4E7EC] dark:border-[#1E2D4A] flex items-center justify-between gap-3">
                        <div>
                            <span class="text-[10px] text-[#667085] dark:text-[#94A3B8] uppercase tracking-wider block font-medium">{{ __('public.promo.voucher_code') }}</span>
                            <span class="font-sans text-sm font-bold tracking-wide text-[#062072] dark:text-[#93C5FD]">{{ $promo->code }}</span>
                        </div>
                        <button type="button" onclick="copyPromoCode('{{ $promo->code }}', this)"
                            class="px-3 py-1.5 rounded-lg text-xs font-semibold text-[#062072] dark:text-[#93C5FD] bg-[#DCE8FF]/60 dark:bg-[#062072]/40 hover:bg-[#062072] hover:text-white dark:hover:bg-[#3B82F6] dark:hover:text-white border border-[#062072]/20 dark:border-[#3B82F6]/30 cursor-pointer transition-colors">
                            <span class="btn-text">{{ __('public.promo.copy') }}</span>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="rounded-xl border border-[#E4E7EC] dark:border-[#1E2D4A] bg-white dark:bg-[#111C35] p-8 text-center text-[#667085] dark:text-[#94A3B8]">
            <p class="text-sm m-0">{{ __('public.promo.empty') }}</p>
        </div>
    @endif
</section>
