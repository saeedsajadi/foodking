<section id="wholesale" data-section="wholesale" class="border-y border-line bg-paper-soft">
    <div class="mx-auto grid max-w-[110rem] gap-14 px-5 py-28 sm:px-8 md:py-40 lg:grid-cols-[1fr_1.1fr] lg:gap-24">
        <div>
            <x-reveal :delay="0.15">
                <p class="mb-6 flex items-center gap-3 text-xs font-medium uppercase tracking-[0.3em] text-gold">
                    <span class="h-px w-8 bg-gold/60"></span>
                    {{ $wholesale->eyebrow }}
                </p>
            </x-reveal>
            <x-reveal :delay="0.2">
                <h2 class="font-display text-4xl font-semibold leading-[1.03] text-charcoal md:text-6xl">
                    <x-masked-heading :text="$wholesale->heading" class="block" />
                    <x-masked-heading :text="$wholesale->heading_accent" class="block italic text-gold" :delay="0.06" />
                </h2>
            </x-reveal>
            <x-reveal :delay="0.15">
                <p class="mt-8 max-w-md text-pretty text-base leading-relaxed text-charcoal-soft">{{ $wholesale->body }}</p>
            </x-reveal>

            <div class="mt-12 grid gap-px overflow-hidden rounded-sm border border-line bg-line sm:grid-cols-2">
                @foreach($terms as $term)
                    <div class="bg-paper px-6 py-6">
                        <p class="text-xs uppercase tracking-[0.2em] text-gold">{{ $term->label }}</p>
                        <p class="mt-2 text-sm text-charcoal-soft">{{ $term->value }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="relative rounded-sm border border-line bg-paper p-6 shadow-sm md:p-10">
            @if(session('contact_sent'))
                <div class="flex min-h-[26rem] flex-col items-center justify-center text-center" role="status">
                    <span class="flex h-16 w-16 items-center justify-center rounded-full border border-gold text-gold">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 13l4 4L19 7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <h3 class="mt-6 font-display text-3xl font-semibold text-charcoal">{{ $wholesale->success_title }}</h3>
                    <p class="mt-3 max-w-sm text-pretty text-sm leading-relaxed text-charcoal-soft">{{ $wholesale->success_body }}</p>
                    @if(session('contact_reference'))
                        <p class="mt-3 text-xs uppercase tracking-[0.16em] text-gold">Reference: {{ session('contact_reference') }}</p>
                    @endif
                    <a href="{{ route('home') }}#wholesale" class="mt-8 text-xs font-semibold uppercase tracking-[0.16em] text-gold transition-colors hover:text-charcoal">{{ $wholesale->reset_label }}</a>
                </div>
            @else
                <form method="POST" action="{{ route('contact.store') }}" class="grid gap-4" x-data="{ submitting: false }" @submit="submitting = true">
                    @csrf
                    <input type="hidden" name="website" value="" tabindex="-1" autocomplete="off" aria-hidden="true">
                    <input type="hidden" name="form_started_at" value="{{ Illuminate\Support\Facades\Crypt::encryptString((string) now()->timestamp) }}">
                    @if($selectedProduct ?? null)
                        <input type="hidden" name="product_slug" value="{{ $selectedProduct->slug }}">
                    @endif

                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="block">
                            <span class="mb-2 block text-xs font-medium uppercase tracking-[0.16em] text-charcoal-soft">{{ $wholesale->label('full_name') }}</span>
                            <input required name="full_name" value="{{ old('full_name') }}" autocomplete="name" placeholder="{{ $wholesale->placeholder('full_name') }}" class="w-full rounded-sm border bg-paper px-4 py-3 text-sm text-charcoal placeholder:text-charcoal/35 outline-none transition-colors focus:border-gold @error('full_name') border-red-500 @else border-line @enderror">
                            @error('full_name')<span class="mt-1 block text-xs text-red-600">{{ $message }}</span>@enderror
                        </label>
                        <label class="block">
                            <span class="mb-2 block text-xs font-medium uppercase tracking-[0.16em] text-charcoal-soft">{{ $wholesale->label('company') }}</span>
                            <input required name="company" value="{{ old('company') }}" autocomplete="organization" placeholder="{{ $wholesale->placeholder('company') }}" class="w-full rounded-sm border bg-paper px-4 py-3 text-sm text-charcoal placeholder:text-charcoal/35 outline-none transition-colors focus:border-gold @error('company') border-red-500 @else border-line @enderror">
                            @error('company')<span class="mt-1 block text-xs text-red-600">{{ $message }}</span>@enderror
                        </label>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="block">
                            <span class="mb-2 block text-xs font-medium uppercase tracking-[0.16em] text-charcoal-soft">{{ $wholesale->label('email') }}</span>
                            <input required type="email" name="email" value="{{ old('email') }}" autocomplete="email" placeholder="{{ $wholesale->placeholder('email') }}" class="w-full rounded-sm border bg-paper px-4 py-3 text-sm text-charcoal placeholder:text-charcoal/35 outline-none transition-colors focus:border-gold @error('email') border-red-500 @else border-line @enderror">
                            @error('email')<span class="mt-1 block text-xs text-red-600">{{ $message }}</span>@enderror
                        </label>
                        <label class="block">
                            <span class="mb-2 block text-xs font-medium uppercase tracking-[0.16em] text-charcoal-soft">{{ $wholesale->label('destination_country') }}</span>
                            <input name="destination_country" value="{{ old('destination_country') }}" autocomplete="country-name" placeholder="{{ $wholesale->placeholder('destination_country') }}" class="w-full rounded-sm border border-line bg-paper px-4 py-3 text-sm text-charcoal placeholder:text-charcoal/35 outline-none transition-colors focus:border-gold">
                            @error('destination_country')<span class="mt-1 block text-xs text-red-600">{{ $message }}</span>@enderror
                        </label>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="block">
                            <span class="mb-2 block text-xs font-medium uppercase tracking-[0.16em] text-charcoal-soft">{{ $wholesale->label('product_interest') }}</span>
                            <select required name="product_interest" class="w-full rounded-sm border bg-paper px-4 py-3 text-sm text-charcoal outline-none transition-colors focus:border-gold @error('product_interest') border-red-500 @else border-line @enderror">
                                <option value="" disabled @selected(!old('product_interest', $selectedProduct?->category?->slug))>{{ $wholesale->placeholder('product_interest') }}</option>
                                @foreach($contactCategories as $category)
                                    <option value="{{ $category->slug }}" @selected(old('product_interest', $selectedProduct?->category?->slug) === $category->slug)>{{ $category->name }}</option>
                                @endforeach
                                <option value="mixed" @selected(old('product_interest') === 'mixed')>{{ $wholesale->mixed_option_label }}</option>
                            </select>
                            @error('product_interest')<span class="mt-1 block text-xs text-red-600">{{ $message }}</span>@enderror
                        </label>
                        <label class="block">
                            <span class="mb-2 block text-xs font-medium uppercase tracking-[0.16em] text-charcoal-soft">{{ $wholesale->label('estimated_volume') }}</span>
                            <input name="estimated_volume" value="{{ old('estimated_volume') }}" placeholder="{{ $wholesale->placeholder('estimated_volume') }}" class="w-full rounded-sm border border-line bg-paper px-4 py-3 text-sm text-charcoal placeholder:text-charcoal/35 outline-none transition-colors focus:border-gold">
                            @error('estimated_volume')<span class="mt-1 block text-xs text-red-600">{{ $message }}</span>@enderror
                        </label>
                    </div>

                    <label class="block">
                        <span class="mb-2 block text-xs font-medium uppercase tracking-[0.16em] text-charcoal-soft">{{ $wholesale->label('message') }}</span>
                        <textarea rows="4" name="message" placeholder="{{ $wholesale->placeholder('message') }}" class="w-full resize-none rounded-sm border bg-paper px-4 py-3 text-sm text-charcoal placeholder:text-charcoal/35 outline-none transition-colors focus:border-gold @error('message') border-red-500 @else border-line @enderror">{{ old('message') }}</textarea>
                        @error('message')<span class="mt-1 block text-xs text-red-600">{{ $message }}</span>@enderror
                    </label>

                    @if($errors->any())
                        <p class="text-xs text-red-600" role="alert">Please check the highlighted fields and try again.</p>
                    @endif

                    <button type="submit" :disabled="submitting" class="mt-2 rounded-full bg-gold px-8 py-4 text-sm font-semibold uppercase tracking-[0.16em] text-ink transition-transform duration-300 hover:scale-[1.02] disabled:cursor-wait disabled:opacity-60">
                        {{ $wholesale->submit_label }}
                    </button>
                </form>
            @endif
        </div>
    </div>
</section>
@if($errors->any() || session('contact_sent'))
    @push('scripts')
        <script>window.addEventListener('load', () => document.getElementById('wholesale')?.scrollIntoView({ behavior: 'smooth' }));</script>
    @endpush
@endif
