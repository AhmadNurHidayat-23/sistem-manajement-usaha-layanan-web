{{-- Membership --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="rounded-2xl bg-[#062072] p-8 sm:p-12 text-white shadow-xs scroll-reveal">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-8 space-y-4">
                <span class="text-xs font-semibold uppercase tracking-wider text-[#DCE8FF] bg-white/10 px-3 py-1 rounded-md inline-block m-0">
                    {{ __('public.loyalty.badge') }}
                </span>
                <h3 class="text-2xl sm:text-3xl font-bold text-white tracking-tight m-0">
                    {{ __('public.loyalty.title') }}
                </h3>
                <p class="text-sm text-white/85 leading-relaxed max-w-2xl m-0 font-normal">
                    {{ __('public.loyalty.subtitle') }}
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 text-xs text-white">
                    <div class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-white shrink-0"></span>
                        <span>{{ __('public.loyalty.feature_1') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-white shrink-0"></span>
                        <span>{{ __('public.loyalty.feature_2') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-white shrink-0"></span>
                        <span>{{ __('public.loyalty.feature_3') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-white shrink-0"></span>
                        <span>{{ __('public.loyalty.feature_4') }}</span>
                    </div>
                </div>

                <div class="pt-3">
                    @guest
                        <a href="{{ route('login') }}"
                            class="inline-flex items-center px-5 py-2.5 rounded-lg text-sm font-semibold text-[#062072] bg-white hover:bg-neutral-100 transition-colors no-underline shadow-xs">
                            {{ __('public.loyalty.register_now') }}
                        </a>
                    @else
                        @if (! $userMembership)
                            <form method="POST" action="{{ route('customer.member.register') }}" class="inline-block m-0">
                                @csrf
                                <button type="submit"
                                    class="inline-flex items-center px-5 py-2.5 rounded-lg text-sm font-semibold text-[#062072] bg-white hover:bg-neutral-100 transition-colors cursor-pointer border-0 shadow-xs">
                                    {{ __('public.loyalty.register_now') }}
                                </button>
                            </form>
                        @else
                            <a href="{{ route('customer.member') }}"
                                class="inline-flex items-center px-5 py-2.5 rounded-lg text-sm font-semibold text-[#062072] bg-white hover:bg-neutral-100 transition-colors no-underline shadow-xs">
                                {{ __('public.loyalty.view_my_points') }}
                            </a>
                        @endif
                    @endguest
                </div>
            </div>

            {{-- Kartu Digital --}}
            <div class="lg:col-span-4">
                <div class="rounded-xl border border-white/20 bg-white p-5 shadow-xs space-y-4 text-[#101828]">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-[#667085] uppercase tracking-wider">{{ __('public.loyalty.card_title') }}</span>
                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded bg-[#DCE8FF]/60 text-[#062072]">
                            {{ $userMembership ? __('public.loyalty.active') : __('public.loyalty.preview') }}
                        </span>
                    </div>
                    <div>
                        <span class="text-[10px] text-[#667085] block uppercase tracking-wider">{{ __('public.loyalty.code_label') }}</span>
                        <span class="font-sans text-base font-bold tracking-wide text-[#101828]">
                            {{ $userMembership->member_code ?? 'MBR-PELANGGAN' }}
                        </span>
                    </div>
                    <div class="pt-3 border-t border-[#E4E7EC] flex items-center justify-between text-xs">
                        <div>
                            <span class="text-[10px] text-[#667085] block">{{ __('public.loyalty.customer_name') }}</span>
                            <span class="font-medium text-[#101828]">{{ auth()->user()?->name ?? __('public.loyalty.loyal_customer') }}</span>
                        </div>
                        <div class="text-right">
                            <span class="text-[10px] text-[#667085] block">{{ __('public.loyalty.available_points') }}</span>
                            <span class="font-bold text-[#062072]">{{ number_format($userMembership?->loyaltyPoint?->total_points ?? 10) }} {{ __('public.loyalty.points_suffix') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
