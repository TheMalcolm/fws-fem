<!-- Modal -->
<dialog id="contact-modal" class="m-auto max-w-full w-3xl rounded-lg bg-white shadow-xl backdrop:bg-black/60 backdrop:backdrop-blur-sm">
    <div class="grid grid-cols-6">
        <div class="mb-6 lg:mb-0 col-span-2 bg-hero-xs bg-cover bg-center hidden lg:block bg-black/40 bg-blend-multiply">
        </div>
        <div class="mb-6 lg:mb-0 col-span-4 p-8">
            <div class="flex items-center justify-between mb-6">
                <h2 id="contact-modal-title" class="text-2xl font-semibold">
                    Kapcsolatfelvétel
                </h2>
        
                <button onclick="this.closest('dialog').close()" class="text-gray-500 hover:text-black cursor-pointer">✕</button>
            </div>
        
            <form id="contactForm" action="{{ route('contact.store') }}" method="POST">
                @csrf
                <div class="flex flex-col gap-6">
                    <div class="flex flex-col gap-1 w-full">
                        <label for="name" class="text-sm font-semibold ibm-plex-mono-regular">Név <sup class="text-red-500">*</sup></label>
                        <input type="text" id="name" name="name" class="border rounded px-3 py-2 w-full" required>
                        <small data-error="name" class="hidden text-xs text-red-500"></small>
                    </div>

                    <div class="flex flex-col gap-1 w-full">
                        <label for="email" class="text-sm font-semibold ibm-plex-mono-regular">E-mail cím <sup class="text-red-500">*</sup></label>
                        <input type="email" id="email" name="email" class="border rounded px-3 py-2 w-full" required>
                        <small data-error="email" class="hidden text-xs text-red-500"></small>
                    </div>

                    <div class="flex flex-col gap-1 w-full">
                        <label for="message" class="text-sm font-semibold ibm-plex-mono-regular">Üzenet <sup class="text-red-500">*</sup></label>
                        <textarea type="text" id="message" name="message" class="border rounded px-3 py-2 w-full" required></textarea>
                        <small data-error="message" class="hidden text-xs text-red-500"></small>
                    </div>
                </div>

                <div id="contactFormStatus" role="status" class="hidden mt-4 text-sm"></div>
            </form>
        
            <div class="flex flex-row-reverse items-center gap-3 mt-8">
                <button type="submit" form="contactForm" id="submitButton" class="bg-black text-white px-4 py-3 ibm-plex-mono-regular text-xs cursor-pointer">
                    Küldés
                </button>

                <small class="text-xs text-gray-500">
                    Az űrlap elküldésével kijelentem, hogy az Adatkezelési tájékoztatót megismertem és elfogadom.
                </small>
            </div>
        </div>
    </div>
</dialog>