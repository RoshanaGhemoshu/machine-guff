<footer class="bg-white mt-12">

    {{-- Top: Logo + Description --}}
    <div class="max-w-7xl mx-auto px-4 pt-12 pb-8 text-center">
        <div class="flex justify-center mb-4">
            <svg width="280" height="56" viewBox="0 0 280 56" xmlns="http://www.w3.org/2000/svg" style="overflow: visible; display: block;">
                <defs>
                    <linearGradient id="fLogoGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#f97316" />
                        <stop offset="100%" stop-color="#ec4899" />
                    </linearGradient>
                    <mask id="fShadowMask">
                        <rect width="280" height="70" fill="white" />
                        <text x="140" y="42" text-anchor="middle"
                            font-family="Impact, sans-serif" font-size="40"
                            fill="black" stroke="black" stroke-width="2"
                            stroke-linejoin="round" paint-order="stroke">
                            Machine Guff
                        </text>
                    </mask>
                </defs>

                {{-- Shadow --}}
                <text x="140" y="45" text-anchor="middle"
                    font-family="Impact, sans-serif" font-size="40"
                    fill="#FF7A18"
                    stroke="#FF7A18"
                    stroke-width="2"
                    stroke-linejoin="round"
                    paint-order="stroke"
                    mask="url(#fShadowMask)">
                    Machine Guff
                </text>

                {{-- Gradient fill behind white --}}
                <text x="140" y="42" text-anchor="middle"
                    font-family="Impact, sans-serif" font-size="40"
                    fill="url(#fLogoGrad)">
                    Machine Guff
                </text>

                {{-- White fill + thin gradient stroke --}}
                <text x="140" y="42" text-anchor="middle"
                    font-family="Impact, sans-serif" font-size="40"
                    fill="#ffffff"
                    stroke="url(#fLogoGrad)"
                    stroke-width="2"
                    stroke-linejoin="round"
                    paint-order="stroke">
                    Machine Guff
                </text>
            </svg>
        </div>

        <p class="text-[13px] md:text-[14px] text-[#002236] leading-tight max-w-2xl mx-auto">
            Machine Guff is obsessed with how technology lives in Nepal. Through authentic reviews and a relentless focus on
            the local reality, we tell the stories that don't just list specs they define the experience. When you look back in 5, 10,
            even 20 years, Machine Guff will be the voice that decoded the digital shift, mapped the products that actually
            worked for us, and explained how global innovation became our local daily life. Machine Guff: The Real Talk on Tech.
        </p>
    </div>

    {{-- Divider --}}
    <div class="max-w-7xl mx-auto px-4">
        <hr class="border-gray-300" />
    </div>

    {{-- Bottom: Subscribe + Nav links + Socials --}}
    <div class="max-w-7xl mx-auto px-4 py-8 flex flex-col md:flex-row items-start gap-8">

        {{-- Subscribe --}}
        <div class="w-full md:flex-shrink-0 md:w-[260px]">
            <input type="email" placeholder="Enter your email here"
                class="w-full border-b border-gray-400 bg-transparent text-[14px] text-gray-700 placeholder-gray-400 outline-none pb-1 mb-3" />
            <button class="w-full bg-gray-900 text-white text-[15px] font-semibold py-3 rounded-sm hover:bg-gray-700 transition-colors">
                Subscribe
            </button>
        </div>

        {{-- Nav Links --}}
        <div class="w-full md:flex-1 grid grid-cols-2 sm:grid-cols-3 gap-y-3 gap-x-6 md:gap-x-12 md:justify-items-center">
            <div class="flex flex-col gap-3">
                <a href="#" class="text-[14px] text-gray-700 hover:text-orange-500 no-underline">Contact Us</a>
                <a href="#" class="text-[14px] text-gray-700 hover:text-orange-500 no-underline">Advertise</a>
                <a href="#" class="text-[14px] text-gray-700 hover:text-orange-500 no-underline">Site Map</a>
            </div>
            <div class="flex flex-col gap-3">
                <a href="#" class="text-[14px] text-gray-700 hover:text-orange-500 no-underline">About us</a>
                <a href="#" class="text-[14px] text-gray-700 hover:text-orange-500 no-underline">Product Review</a>
                <a href="#" class="text-[14px] text-gray-700 hover:text-orange-500 no-underline">Newsletter</a>
            </div>
            <div class="flex flex-col gap-3 col-span-2 sm:col-span-1">
                <a href="#" class="text-[14px] text-gray-700 hover:text-orange-500 no-underline">Terms of Service</a>
                <a href="#" class="text-[14px] text-gray-700 hover:text-orange-500 no-underline">Privacy Policy</a>
                <a href="#" class="text-[14px] text-gray-700 hover:text-orange-500 no-underline">RSS Terms of Use</a>
            </div>
        </div>

        {{-- Social Icons --}}
        <div class="flex md:flex-shrink-0 items-center gap-4">
            <a href="#" class="text-gray-700 hover:text-orange-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
                </svg>
            </a>
            <a href="#" class="text-gray-700 hover:text-orange-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
                    <circle cx="12" cy="12" r="4" />
                    <circle cx="17.5" cy="6.5" r="0.5" fill="currentColor" />
                </svg>
            </a>
            <a href="#" class="text-gray-700 hover:text-orange-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M22.54 6.42a2.78 2.78 0 0 0-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46A2.78 2.78 0 0 0 1.46 6.42 29 29 0 0 0 1 12a29 29 0 0 0 .46 5.58a2.78 2.78 0 0 0 1.95 1.95C5.12 20 12 20 12 20s6.88 0 8.59-.47a2.78 2.78 0 0 0 1.95-1.95A29 29 0 0 0 23 12a29 29 0 0 0-.46-5.58zM9.75 15.02V8.98L15.5 12l-5.75 3.02z" />
                </svg>
            </a>
            <a href="#" class="text-gray-700 hover:text-orange-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.33-6.34V8.69a8.17 8.17 0 0 0 4.78 1.52V6.75a4.85 4.85 0 0 1-1.01-.06z" />
                </svg>
            </a>
            <a href="#" class="text-gray-700 hover:text-orange-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z" />
                </svg>
            </a>
        </div>

    </div>

    {{-- Giant watermark text --}}
    <div class="overflow-hidden leading-none select-none" style="margin-top: 0; width: 100%;">
        <svg width="100%" viewBox="0 0 1300 200" preserveAspectRatio="xMidYMax meet" xmlns="http://www.w3.org/2000/svg" style="display: block; overflow: hidden;">
            <defs>
                <linearGradient id="wmLogoGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="#f97316" />
                    <stop offset="100%" stop-color="#ec4899" />
                </linearGradient>
                <mask id="wmShadowMask">
                    <rect width="1300" height="250" fill="white" />
                    <text x="650" y="195" text-anchor="middle"
                        font-family="Impact, sans-serif" font-size="200"
                        letter-spacing="8"
                        fill="black" stroke="black" stroke-width="10"
                        stroke-linejoin="round" paint-order="stroke">
                        Machine Guff
                    </text>
                </mask>
                <filter id="shadowBlur" x="-5%" y="-5%" width="110%" height="120%">
                    <feGaussianBlur stdDeviation="4" />
                </filter>
            </defs>

            {{-- Shadow only has blur --}}
            <text x="650" y="203" text-anchor="middle"
                font-family="Impact, sans-serif" font-size="200"
                letter-spacing="8"
                fill="#FF7A18"
                stroke="#FF7A18"
                stroke-width="10"
                stroke-linejoin="round"
                paint-order="stroke"
                mask="url(#wmShadowMask)"
                filter="url(#shadowBlur)">
                Machine Guff
            </text>

            {{-- Gradient fill — NO blur --}}
            <text x="650" y="195" text-anchor="middle"
                font-family="Impact, sans-serif" font-size="200"
                letter-spacing="8"
                fill="url(#wmLogoGrad)">
                Machine Guff
            </text>

            {{-- White fill + stroke — NO blur --}}
            <text x="650" y="195" text-anchor="middle"
                font-family="Impact, sans-serif" font-size="200"
                letter-spacing="8"
                fill="#ffffff"
                stroke="url(#wmLogoGrad)"
                stroke-width="10"
                stroke-linejoin="round"
                paint-order="stroke">
                Machine Guff
            </text>
        </svg>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-4 flex flex-col sm:flex-row items-center justify-between gap-3 text-[12px] text-gray-500">
        <p class="text-left">&copy; {{ date('Y') }} Machine Guff. All rights reserved.</p>
        <p class="text-right">Developed and designed by <a href="https://www.quarkinfotech.com" class="text-gray-500 hover:text-orange-500 underline" target="_blank" rel="noopener">Quark Infotech</a></p>
    </div>

</footer>